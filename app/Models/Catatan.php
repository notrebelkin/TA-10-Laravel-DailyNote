<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    protected $table = 'catatan_2';

    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'kategori'
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d'
    ];
}
