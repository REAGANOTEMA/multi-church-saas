@props(['title' => null])

@component('layouts.public', ['title' => $title])
    {{ $slot }}
@endcomponent
