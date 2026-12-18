<?php

namespace App\Http\Controllers;

use App\Auth\SmartCityUser;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\SmartCityAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected SmartCityAuthService $authService,
    ) {}

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $this->resolvedUser($request);

        return view('profile.edit', [
            'user' => $user,
            'userName' => $user instanceof SmartCityUser ? $user->displayName() : ($user->name ?? 'Pengguna'),
            'userRole' => $user instanceof SmartCityUser ? $user->displayRole() : 'Pengguna',
            'isSuperAdmin' => $user instanceof SmartCityUser && $user->isSuperAdmin(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof SmartCityUser) {
            abort(403);
        }

        $validated = $request->validated();
        $attributes = $user->getAttributes();
        $fullName = trim($validated['name']);

        // API expects first_name (Angular profile update), not a generic "name" field.
        $payload = [
            'username' => $attributes['username'] ?? $validated['email'],
            'user_id' => $attributes['user_id'] ?? null,
            'admin' => $attributes['admin'] ?? false,
            'SuAdmin' => $attributes['SuAdmin'] ?? false,
            'first_name' => $fullName,
            // Keep last_name empty so displayName() does not append a stale surname.
            'last_name' => '',
            'mobile_phone' => $attributes['mobile_phone'] ?? $attributes['contact_no'] ?? null,
            'email' => $validated['email'],
            'category' => $attributes['category'] ?? null,
        ];

        $response = $this->authService->updateProfile($payload);

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'email' => $response->json('message') ?? 'Gagal mengemaskini profil.',
            ]);
        }

        $apiData = $response->json('data') ?? [];
        if (! is_array($apiData)) {
            $apiData = [];
        }

        $updated = array_merge($attributes, $apiData, [
            'first_name' => $apiData['first_name'] ?? $fullName,
            'last_name' => array_key_exists('last_name', $apiData) ? (string) $apiData['last_name'] : '',
            'email' => $apiData['email'] ?? $validated['email'],
            'username' => $apiData['username'] ?? ($attributes['username'] ?? $validated['email']),
        ]);

        $request->session()->put('smartcity.user', $updated);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        return Redirect::route('profile.edit')->withErrors([
            'email' => 'Pemadaman akaun tidak disokong melalui portal ini.',
        ]);
    }

    private function resolvedUser(Request $request): mixed
    {
        $user = $request->user();

        if (! $user instanceof SmartCityUser) {
            return $user;
        }

        $details = $this->authService->userDetails($user->email);

        if (! is_array($details)) {
            return $user;
        }

        // Prefer fresh API profile fields, keep session auth/module flags.
        $merged = array_merge($user->getAttributes(), $details);
        $request->session()->put('smartcity.user', $merged);

        return new SmartCityUser($merged, $user->getToken());
    }
}
