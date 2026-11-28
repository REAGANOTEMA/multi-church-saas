@props(['title' => 'Welcome'])

@component('layouts.auth', ['title' => $title])
    {{ $slot }}
@endcomponent
