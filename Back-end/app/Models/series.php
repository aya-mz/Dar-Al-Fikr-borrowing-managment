<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class series extends Model
{
    use HasFactory;
    protected $table='series';
    protected $fillable=[
        'name'
    ];
    public function books(): HasMany
    {
        return $this->hasMany(book::class,'SeriesID');
    }
}
