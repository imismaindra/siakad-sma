<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanLampiran extends Model
{
    protected $table = 'pengumuman_lampirans';

    protected $fillable = ['nama', 'path', 'ukuran'];

    protected $casts = ['ukuran' => 'integer'];
}
