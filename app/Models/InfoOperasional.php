<?php
// app/Models/InfoOperasional.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoOperasional extends Model
{
    protected $table = 'info_operasionals';
    
    protected $fillable = [
        'jenis_info', 'judul', 'konten', 'icon', 'urutan', 'status'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis_info', $jenis);
    }
}
