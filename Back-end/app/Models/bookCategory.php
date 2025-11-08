<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class bookCategory extends Model
{
    use HasFactory;
    protected $table='book_category';
    protected $fillable=[
        'book_id',
        'category_id', 
        'MainCat', 
        'SubCat', 
        'CatName'
    ];
    public function book():BelongsToMany
    {
        return $this->belongsToMany(book::class);
    }
    public function category(): BelongsToMany
    {
        return $this->belongsToMany(category::class);
    }
}
