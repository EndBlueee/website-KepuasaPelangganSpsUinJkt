<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jawaban extends Model
{
    use HasFactory;
    protected $fillable = [
        'responden_id',
        'kuesioner_id',
        'jawaban',
        'skor',
    ];

    public function responden()
    {
        return $this->belongsTo(Responden::class);
    }

    public function kuesioner()
    {
        return $this->belongsTo(kuesioner::class);
    }
}
