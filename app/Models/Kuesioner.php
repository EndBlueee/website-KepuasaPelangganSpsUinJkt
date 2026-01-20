<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kuesioner extends Model
{
    use HasFactory;
    protected $fillable = [
        'pertanyaan',
        'kategori',
        'target_user',
    ];

    public function jawabans()
    {
        return $this->hasMany(Jawaban::class);
    }
}
