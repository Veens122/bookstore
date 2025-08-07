<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'authors',
        'isbn',
        'category_id',
        'price',
        'cover_image',
        'publication_year',
        'publisher',
        'edition',
        'pages',
        'status',
        'description',
        'quantity'
    ];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'book_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(BookOrder::class);
    }
}
