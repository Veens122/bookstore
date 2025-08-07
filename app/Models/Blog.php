<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'category_id', 'title', 'content', 'image', 'status'];

    // Define the relationship
    // relationship with category
    public function category()
    {
        return $this->belongsTo(category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); //adding the user id when using the first methood is optional
    }
}
