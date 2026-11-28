@props(['title' => 'Workspace'])

@component('layouts.app', ['title' => $title])
    {{ $slot }}
@endcomponent
