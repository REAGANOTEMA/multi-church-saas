@props(['title' => null, 'description' => 'A calm, connected workspace for church administration, giving, discipleship and communication.'])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="app-base" content="{{ asset('') }}">
<meta name="theme-color" content="#061629">
<meta name="description" content="{{ $description }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="{{ config('kingdom.name') }}">
<title>{{ $title ? $title.' - '.config('kingdom.name') : config('kingdom.name') }}</title>

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icons/favicon-16.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('icons/favicon-48.png') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('icons/icon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="msapplication-TileColor" content="#061629">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('kingdom.name') }}">
<meta property="og:title" content="{{ $title ?: config('kingdom.name') }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ asset('og-image.png') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|cormorant-garamond:500,600,700" rel="stylesheet">
