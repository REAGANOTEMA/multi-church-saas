@props([
    'name' => null,
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'help' => null,
    'required' => false,
    'autocomplete' => null,
    'rows' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'accept' => null,
])

@php
    $hasError = $name ? $errors->has($name) : false;
    $inputValue = old($name, $value);
    $fieldClasses = 'block w-full rounded-[2px] border bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:outline-none focus:ring-2 '
        .($hasError ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-navy/15 focus:border-emerald focus:ring-emerald/15');
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if ($label && $type !== 'checkbox')
        <label for="{{ $name }}" class="block text-xs font-semibold text-navy">
            {{ $label }}@if ($required)<span class="ml-0.5 text-gold" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}"
                  @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                  @if ($required) required @endif
                  @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-feedback" @endif
                  class="{{ $fieldClasses }}">{{ $inputValue }}</textarea>
    @elseif ($type === 'checkbox')
        <label for="{{ $name }}" class="flex items-start gap-3 text-sm text-ink">
            <input id="{{ $name }}" type="checkbox" name="{{ $name }}" value="1"
                   @checked((bool) old($name, $value))
                   @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-feedback" @endif
                   class="mt-0.5 size-4 rounded-[2px] border-navy/25 text-emerald focus:ring-emerald/30">
            <span>{{ $label }}</span>
        </label>
    @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $inputValue }}"
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @if ($min !== null) min="{{ $min }}" @endif
               @if ($max !== null) max="{{ $max }}" @endif
               @if ($step !== null) step="{{ $step }}" @endif
               @if ($accept) accept="{{ $accept }}" @endif
               @if ($required) required @endif
               @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-feedback" @endif
               class="{{ $fieldClasses }}">
    @endif

    @if ($hasError)
        <p id="{{ $name }}-feedback" class="text-xs text-red-700">{{ $errors->first($name) }}</p>
    @elseif ($help)
        <p id="{{ $name }}-feedback" class="text-xs leading-5 text-ink/55">{{ $help }}</p>
    @endif
</div>
