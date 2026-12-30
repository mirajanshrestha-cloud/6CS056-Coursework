<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('member');
            $t->boolean('is_active')->default(true);
            $t->string('profile_image')->nullable();
            $t->text('bio')->nullable();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->text('description')->nullable(); $t->timestamps();
        });
        Schema::create('publishers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->text('address')->nullable(); $t->string('website')->nullable(); $t->timestamps();
        });
        Schema::create('authors', function (Blueprint $t) {
            $t->id(); $t->string('name')->index(); $t->text('biography')->nullable();
            $t->string('profile_image')->nullable(); $t->string('nationality')->nullable(); $t->timestamps();
        });
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title')->index();
            $t->string('isbn', 20)->nullable()->unique();
            $t->text('description')->nullable();
            $t->string('cover_image')->nullable();
            $t->unsignedSmallInteger('publication_year')->nullable();
            $t->foreignId('publisher_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('total_copies')->default(1);
            $t->unsignedInteger('available_copies')->default(1);
            $t->string('language')->default('English');
            $t->unsignedInteger('page_count')->nullable();
            $t->timestamps();
        });
        Schema::create('author_book', function (Blueprint $t) {
            $t->id();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->foreignId('author_id')->constrained()->cascadeOnDelete();
            $t->unique(['book_id', 'author_id']);
        });
        Schema::create('reading_lists', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->text('description')->nullable();
            $t->enum('visibility', ['private', 'public'])->default('private'); $t->timestamps();
        });
        Schema::create('reading_list_books', function (Blueprint $t) {
            $t->id();
            $t->foreignId('reading_list_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->timestamp('added_at')->useCurrent();
            $t->unique(['reading_list_id', 'book_id']);
        });
        Schema::create('favourites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->timestamp('created_at')->useCurrent();
            $t->unique(['user_id', 'book_id']);
        });
        Schema::create('borrowings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('book_id')->constrained()->restrictOnDelete();
            $t->timestamp('borrowed_at')->nullable();
            $t->date('due_date')->nullable();
            $t->timestamp('returned_at')->nullable();
            $t->enum('status', ['pending','approved','rejected','borrowed','returned','overdue'])->default('pending');
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
        Schema::create('reading_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('current_page')->default(0);
            $t->unsignedInteger('total_pages');
            $t->decimal('progress_percentage', 5, 2)->default(0);
            $t->enum('reading_status', ['want_to_read','reading','completed','paused','abandoned'])->default('want_to_read');
            $t->timestamp('started_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'book_id']);
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('review_text')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'book_id']);
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title'); $t->text('message'); $t->string('type', 40);
            $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notifications','reviews','reading_progress','borrowings','favourites','reading_list_books','reading_lists','author_book','books','authors','publishers','categories'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','is_active','profile_image','bio']));
    }
};