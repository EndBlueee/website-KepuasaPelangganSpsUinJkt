<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responden extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'kategori_user',
        'program',
        'masukan',
    ];

    public function jawabans()
    {
        return $this->hasMany(Jawaban::class);
    }
}
