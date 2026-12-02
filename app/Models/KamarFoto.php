<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KamarFoto extends Model
{
    protected $table = 'kamar_foto';

    protected $fillable = ['kamar_id', 'path', 'is_sampul'];

    protected $casts = ['is_sampul' => 'boolean'];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}