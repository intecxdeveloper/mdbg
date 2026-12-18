@props(['value'])

<label {{ $attributes->merge(['class' => 'text-label block text-gray-700']) }}>
    {{ $value ?? $slot }}
</label>
