<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="app-base" content="{{ asset('') }}">
    <meta name="theme-color" content="#061629">
    <meta name="description" content="KINGDOM CONNECT — a reverent church workspace for membership, stewardship, teaching and pastoral care.">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="KINGDOM CONNECT">
    <title>KINGDOM CONNECT — Church Workspace</title>

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/icon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|cormorant-garamond:500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/kingdom-connect/main.tsx'])
    @endif
</head>
<body class="min-h-screen bg-ivory text-ink antialiased">
    <div id="root"></div>
    <noscript>
        <div style="padding: 3rem; font-family: Georgia, serif; color: #0b1f3a;">
            <h1>KINGDOM CONNECT</h1>
            <p>JavaScript is required to use this workspace. Please enable it to continue.</p>
        </div>
    </noscript>
</body>
</html>
