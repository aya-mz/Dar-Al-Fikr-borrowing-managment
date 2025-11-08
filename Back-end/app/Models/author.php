<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class author extends Model
{
    use HasFactory;
    protected $table='authors';
    protected $fillable=[
        'Title',
        'AuthorNameA',
        'N_Alecso', 
        'Descrip', 
        'Birth', 
        'Gender', 
        'Nationality', 
        'Note', 
    ];
    public function books(): HasMany
    {
        return $this->hasMany(bookAuthor::class);
    }
}
