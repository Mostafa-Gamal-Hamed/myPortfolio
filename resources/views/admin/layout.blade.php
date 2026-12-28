<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portfolio studio</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/portfolio.css') }}">
</head>
<body class="studio">
<header class="wrap bar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="mark">MH</span> Dashboard</a>
    <a href="{{ route('home') }}">View site ↗</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn small secondary">Sign out</button></form>
</header>
<main class="wrap">
@if(session('success')) <p role="status" class="notice">{{ session('success') }}</p> @endif
@if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
@yield('body')
</main>
</body>
</html>