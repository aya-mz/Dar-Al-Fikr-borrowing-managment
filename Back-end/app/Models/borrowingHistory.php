<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class borrowingHistory extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'card_id',
        'book_id',
        'borrowing_date',
        'returned',
        'return_date'
    ];
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
    public function book(): BelongsToMany
    {
        return $this->belongsToMany(book::class);
    }
    public function card(): BelongsToMany
    {
        return $this->belongsToMany(card::class);
    }
}
