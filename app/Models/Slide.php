<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'tipe', 'file_path', 'durasi_detik', 'urutan', 'is_active'])]
class Slide extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'durasi_detik' => 'integer',
            'urutan' => 'integer',
        ];
    }
}
