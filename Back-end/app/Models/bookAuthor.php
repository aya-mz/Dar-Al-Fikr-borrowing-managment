<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class bookAuthor extends Model
{
    use HasFactory;
    protected $table='book_author';
    protected $fillable=[
        'book_id', 
        'author_id', 
        'AuNDX', 
        'AuJob'
    ];
    public function book(): BelongsToMany
    {
        return $this->belongsToMany(book::class);
    }
    public function author(): BelongsToMany
    {
        return $this->belongsToMany(author::class);
    }
}
