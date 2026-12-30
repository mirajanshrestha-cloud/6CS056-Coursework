<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $guarded = ['id'];
    public function category() { return $this->belongsTo(Category::class); }
    public function publisher() { return $this->belongsTo(Publisher::class); }
    public function authors() { return $this->belongsToMany(Author::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function borrowings() { return $this->hasMany(Borrowing::class); }
    public function readingLists() { return $this->belongsToMany(ReadingList::class, 'reading_list_books'); }
}