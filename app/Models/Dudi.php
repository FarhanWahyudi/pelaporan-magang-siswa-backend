<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dudi extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'telepon',
        'email',
        'penanggung_jawab',
    ];

    public function magangs(): HasMany
    {
        return $this->hasMany(Magang::class);
    }
}
