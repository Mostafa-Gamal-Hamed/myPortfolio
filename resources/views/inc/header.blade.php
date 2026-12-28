<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ isset($item) ? $item->title : $profile->name }} | {{ $profile->role }}</title>
    <meta name="description"
        content="{{ $item->summary ?? $profile->intro }}">
    <meta name="theme-color" content="#090e19">
    <meta property="og:title" content="{{ isset($item) ? $item->title : $profile->name }} | {{ $profile->role }}">
    <meta property="og:description"
        content="{{ $item->summary ?? $profile->intro }}">
    <link rel="icon" href="{{ asset('assets/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script defer src="{{ asset('assets/js/app.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/portfolio.css') }}">
</head>

<body><a class="skip" href="#main">Skip to content</a>
