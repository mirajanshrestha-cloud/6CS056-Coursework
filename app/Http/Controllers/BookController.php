<?php
namespace App\Http\Controllers;
use App\Models\{Book, Category};
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate(['q' => 'nullable|string|max:100', 'category' => 'nullable|integer', 'available' => 'nullable|boolean']);
        $books = Book::with(['authors', 'category'])
            ->when($f['q'] ?? null, fn ($query, $q) => $query->where(fn ($w) => $w
                ->where('title', 'like', "%$q%")->orWhere('isbn', 'like', "%$q%")
                ->orWhereHas('authors', fn ($a) => $a->where('name', 'like', "%$q%"))
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%$q%"))))
            ->when($f['category'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->when($f['available'] ?? null, fn ($query) => $query->where('available_copies', '>', 0))
            ->latest('id')->paginate(12)->withQueryString();
        $favs = $r->user()?->favouriteBooks()->pluck('books.id')->all() ?? [];

        if ($r->ajax()) {
            return response()->json(['html' => view('books.cards', compact('books', 'favs'))->render()]);
        }
        $categories = Category::orderBy('name')->get();
        return view('books.index', compact('books', 'favs', 'categories'));
    }

    public function favourite(Request $r, Book $book)
    {
        $result = $r->user()->favouriteBooks()->toggle($book->id);
        return response()->json(['favourite' => count($result['attached']) > 0]);
    }
}