<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'bio'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'is_active' => 'boolean']; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function borrowings() { return $this->hasMany(Borrowing::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function readingLists() { return $this->hasMany(ReadingList::class); }
    public function readingProgress() { return $this->hasMany(ReadingProgress::class); }
    public function favouriteBooks() { return $this->belongsToMany(Book::class, 'favourites'); }
    public function notifications() { return $this->hasMany(AppNotification::class); }
}