@props([
    'name' => null,
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Select an option',
    'help' => null,
    'required' => false,
])

@php
    $hasError = $name ? $errors->has($name) : false;
    $selectedValue = old($name, $value);
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-xs font-semibold text-navy">
            {{ $label }}@if ($required)<span class="ml-0.5 text-gold" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select id="{{ $name }}" name="{{ $name }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-feedback" @endif
            class="block w-full rounded-[2px] border bg-white px-3.5 py-2.5 text-sm text-ink transition-colors focus:outline-none focus:ring-2 {{ $hasError ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-navy/15 focus:border-emerald focus:ring-emerald/15' }}">
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selectedValue === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

    @if ($hasError)
        <p id="{{ $name }}-feedback" class="text-xs text-red-700">{{ $errors->first($name) }}</p>
    @elseif ($help)
        <p id="{{ $name }}-feedback" class="text-xs leading-5 text-ink/55">{{ $help }}</p>
    @endif
</div>
