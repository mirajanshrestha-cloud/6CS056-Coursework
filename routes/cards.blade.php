<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
@forelse($books as $book)
    <article class="border border-line rounded-lg p-4">
        <h2 class="text-xl font-serif">{{ $book->title }}</h2>
        <p>{{ $book->authors->pluck('name')->join(', ') }}</p>
        <p>{{ $book->category->name }}, {{ $book->available_copies ? 'available' : 'all copies out' }}</p>
        @auth
            <button data-fav="{{ route('books.favourite', $book) }}" class="text-clay mt-2">{{ in_array($book->id, $favs) ? 'Remove favourite' : 'Add favourite' }}</button>
        @endauth
    </article>
@empty
    <p>No books match. Try a shorter search.</p>
@endforelse
</div>
{{ $books->links() }}