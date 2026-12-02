<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = [
        'nomor_kamar',
        'harga',
        'fasilitas',
        'status',
    ];
    
    public function fotos()
{
    return $this->hasMany(KamarFoto::class)
        ->orderByDesc('is_sampul')
        ->orderBy('id');
}
}