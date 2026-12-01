<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-brand-head title="Church Workspace" description="{{ config('kingdom.name') }} - a reverent church workspace for membership, stewardship, teaching and pastoral care." />
    <script>
        window.KINGDOM_CONFIG = {{ \Illuminate\Support\Js::from([
            'name' => config('kingdom.name'),
            'tagline' => config('kingdom.tagline'),
            'developer' => config('kingdom.developer'),
            'developerUrl' => config('kingdom.developer_url'),
            'developerPhone' => config('kingdom.developer_phone'),
            'scriptureReference' => config('kingdom.scriptures.colossians.0'),
            'scriptureText' => config('kingdom.scriptures.colossians.1'),
            'bibleTranslation' => config('kingdom.bible_translation'),
        ]) }};
    </script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/kingdom-connect/main.tsx'])
    @endif
</head>
<body class="min-h-dvh bg-ivory text-ink antialiased">
    <div id="root"></div>
    <noscript>
        <div class="p-12 font-display text-navy">
            <h1 class="text-3xl">{{ config('kingdom.name') }}</h1>
            <p class="mt-4 font-sans text-sm">JavaScript is required to use this workspace. Please enable it to continue.</p>
        </div>
    </noscript>
</body>
</html>
