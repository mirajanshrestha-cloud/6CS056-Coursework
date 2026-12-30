<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ReadRoom</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink">
<nav class="max-w-6xl mx-auto flex gap-5 p-5 border-b border-line">
    <a href="{{ route('books.index') }}" class="text-2xl font-serif mr-auto">ReadRoom</a>
    @auth
        <form method="post" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
    @else
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
<main class="max-w-6xl mx-auto p-5">@yield('content')</main>
</body>
</html>