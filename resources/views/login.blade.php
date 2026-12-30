@extends('layout')
@section('content')
<form method="post" action="{{ route('login') }}" class="max-w-sm mx-auto grid gap-3">
    @csrf
    <h1 class="font-display text-3xl">Log in</h1>
    @foreach($errors->all() as $error)<p role="alert" class="text-red-700">{{ $error }}</p>@endforeach
    <label>Email
        <input name="email" type="email" value="{{ old('email') }}" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <label>Password
        <input name="password" type="password" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <button class="bg-moss text-white rounded p-2">Log in</button>
    <a href="{{ route('register') }}">Create an account</a>
</form>
@endsection