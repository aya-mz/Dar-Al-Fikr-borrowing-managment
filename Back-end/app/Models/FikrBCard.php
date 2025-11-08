<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FikrBCard extends Model
{
    use HasFactory;
    protected $table='fikr_b_cards';
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
