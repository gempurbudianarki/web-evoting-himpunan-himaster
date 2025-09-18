<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'kandidat';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'jabatan_id',
        'nama_kandidat',
        'foto',
        'visi_misi',
    ];
}