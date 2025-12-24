<?php
// app/Models/LogAktivitas.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    
    protected $fillable = [
        'admin_id', 'aktivitas', 'modul', 'aksi', 'id_data',
        'data_lama', 'data_baru', 'ip_address', 'user_agent'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public static function log($aktivitas, $modul = null, $aksi = null, $idData = null, $dataLama = null, $dataBaru = null)
    {
        return static::create([
            'admin_id' => auth('admin')->id(),
            'aktivitas' => $aktivitas,
            'modul' => $modul,
            'aksi' => $aksi,
            'id_data' => $idData,
            'data_lama' => is_array($dataLama) ? json_encode($dataLama) : $dataLama,
            'data_baru' => is_array($dataBaru) ? json_encode($dataBaru) : $dataBaru,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}