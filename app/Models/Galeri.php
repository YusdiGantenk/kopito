<?php
// app/Models/Galeri.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeris';
    
    protected $fillable = [
        'judul', 'deskripsi', 'foto', 'kategori', 
        'urutan', 'status', 'uploaded_by'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'uploaded_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}
