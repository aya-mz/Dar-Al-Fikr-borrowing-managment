<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class favorites extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'book_id'
    ];
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
    public function book(): BelongsToMany
    {
        return $this->belongsToMany(book::class);
    }
}
