<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JamOperasional extends Model
{
    protected $table = 'jam_operasionals';

    protected $fillable = [
        'hari',
        'jam_buka',
        'jam_tutup',
        'status',
        'keterangan'
    ];

    public function scopeOpen($query)
    {
        return $query->where('status', 'buka');
    }
}
