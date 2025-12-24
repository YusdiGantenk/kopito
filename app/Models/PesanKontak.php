<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanKontak extends Model
{
    use HasFactory;

    protected $table = 'pesan_kontaks';

    protected $fillable = [
        'nama',
        'email',
        'no_telepon',
        'subjek',
        'pesan',
        'status',
        'dibaca_pada'
    ];

    protected $casts = [
        'dibaca_pada' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the status label
     */
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'baru' => 'Baru',
            'dibaca' => 'Dibaca',
            'dibalas' => 'Dibalas',
            'selesai' => 'Selesai'
        ];

        return $statuses[$this->status] ?? $this->status;
    }
}