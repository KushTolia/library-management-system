<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes

class Book extends Model
{
    use HasFactory, SoftDeletes; // Use SoftDeletes

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'author_id',
        'genre_id',
        'publication_year',
        'cover_image_path',
        'total_copies',
        'available_copies',
    ];

    /**
     * Get the author that wrote the book.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Get the genre of the book.
     */
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }
    /**
     * Get the borrowing records for the book.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}