<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanRespons extends Model
{
    protected $table = 'pengumuman_respons';

    protected $fillable = ['user_id', 'hadir'];

    protected $casts = ['hadir' => 'boolean'];
}
