<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    // this uses 1 - Many relationship
    public function blogs(): HasMany //Adding the ":HasMany" is optional but If you include ":HasMany" you have to go to User.php and add it too
    {
        return $this->hasMany(Blog::class);
    }
}
