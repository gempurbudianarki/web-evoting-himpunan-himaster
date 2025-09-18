<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jabatan extends Model
{
    use HasFactory;
    protected $table = 'jabatan';
    protected $fillable = ['pemilihan_id', 'nama_jabatan'];

    /**
     * Mendefinisikan relasi bahwa Jabatan ini 'milik' satu Pemilihan.
     */
    public function pemilihan(): BelongsTo
    {
        return $this->belongsTo(Pemilihan::class);
    }
}