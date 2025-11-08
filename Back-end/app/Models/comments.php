<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class comments extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'book_id',
        'comment',
        'comment_time'
    ];
    public function user():BelongsToMany
    {
        return $this->belongsToMany(user::class);
    }
    public function book(): BelongsToMany
    {
        return $this->belongsToMany(book::class);
    }
}
