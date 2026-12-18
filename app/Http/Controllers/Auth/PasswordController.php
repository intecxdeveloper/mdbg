<?php

namespace App\Http\Controllers\Auth;

use App\Auth\SmartCityUser;
use App\Http\Controllers\Controller;
use App\Services\SmartCityAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    public function __construct(
        protected SmartCityAuthService $authService,
    ) {}

    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'string'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = $request->user();

        if (! $user instanceof SmartCityUser) {
            abort(403);
        }

        $response = $this->authService->changePassword([
            'email' => $user->email,
            'current_password' => $validated['current_password'],
            'password' => $validated['password'],
            'password_confirmation' => $validated['password_confirmation'] ?? $validated['password'],
            'user_details' => $user->getAttributes(),
        ]);

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'current_password' => $response->json('message') ?? 'Kata laluan semasa tidak sah.',
            ])->errorBag('updatePassword');
        }

        return back()->with('status', 'password-updated');
    }
}
