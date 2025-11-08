<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class book extends Model
{
    use HasFactory;
    protected $table='books';
    protected $fillable=[
        'BookNameA',
        'Summary',
        'Note',
        'IsSeries',
        'SeriesID',
        'BookLang',
        'BookPic',
    ];
    public function series():BelongsTo
    {
        return $this->belongsTo(series::class,null,'SeriesID');
    }
    public function borrowBook(): HasOne
    {
        return $this->hasOne(borrowBook::class);
    }
    public function authors(): HasMany
    {
        return $this->hasMany(bookAuthor::class);
    }
    public function categorys():HasMany
    {
        return $this->hasMany(bookCategory::class);
    }
    public function comments():HasMany
    {
        return $this->hasMany(comments::class)->orderByDesc('id');
    }
    public function favorites():HasMany
    {
        return $this->hasMany(favorites::class);
    }
    public function borrowingHistory():HasMany
    {
        return $this->hasMany(borrowingHistory::class);
    }
}
