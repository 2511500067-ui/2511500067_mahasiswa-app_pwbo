<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;
        protected $table = 'mahasiswa';
        protected $fillable = ['jurusan_id', 'nama', 'nim', 'angkatan', 'semester', 'alamat'];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
}
