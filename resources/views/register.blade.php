@extends('layout')
@section('content')
<form method="post" action="{{ route('register') }}" class="max-w-sm mx-auto grid gap-3">
    @csrf
    <h1 class="font-display text-3xl">Create your library</h1>
    @foreach($errors->all() as $error)<p role="alert" class="text-red-700">{{ $error }}</p>@endforeach
    <label>Name
        <input name="name" value="{{ old('name') }}" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <label>Email
        <input name="email" type="email" value="{{ old('email') }}" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <label>Password (at least 8 characters)
        <input name="password" type="password" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <label>Confirm password
        <input name="password_confirmation" type="password" required class="w-full border border-line rounded p-2 bg-card">
    </label>
    <button class="bg-moss text-white rounded p-2">Register</button>
</form>
@endsection