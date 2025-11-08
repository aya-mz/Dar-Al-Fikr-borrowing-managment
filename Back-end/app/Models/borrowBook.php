<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class borrowBook extends Model
{
    use HasFactory;
    protected $fillable=[
        'book_id',
        'total_quantity',
        'borrow_quantity'
    ];
    public function book() : BelongsTo {
        return $this->belongsTo(book::class);
    }
}
