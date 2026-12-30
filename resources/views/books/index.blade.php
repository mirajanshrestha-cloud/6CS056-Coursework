@extends('layout')
@section('content')
<h1 class="text-4xl font-serif my-6">Your next chapter starts here.</h1>
<form id="search" action="{{ route('books.index') }}" class="flex flex-wrap gap-3 mb-6">
    <input name="q" value="{{ request('q') }}" placeholder="Title, author, ISBN or category" aria-label="Search" class="grow border border-line rounded p-2">
    <select name="category" aria-label="Category" class="border border-line rounded p-2">
        <option value="">All categories</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <label class="p-2"><input type="checkbox" name="available" value="1" @checked(request('available'))> Available now</label>
    <button class="bg-moss text-white rounded px-4">Search</button>
</form>
<p id="status" role="status"></p>
<div id="results">@include('books.cards')</div>
@endsection