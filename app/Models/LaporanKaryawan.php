<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKaryawan extends Model
{
    use HasFactory;

    protected $table = 'laporan_karyawan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'hari',
        'tanggal',
        'nama',
        'instansi',
        'jam_masuk',
        'jenis_kegiatan',
        'deskripsi_kegiatan',
        'waktu_mulai_kegiatan',
        'waktu_selesai_kegiatan',
        'durasi_waktu',
        'alamat_tujuan',
        'file_path',
        'kelompok_id',
    ];

    protected $casts = [
        'id' => 'string',
        'tanggal' => 'date',
        'kelompok_id' => 'string',
        'durasi_waktu' => 'decimal:6', // 6 desimal agar prediksi Holt-Winters akurat (sesuai data manual, mis. 0.558056)
    ];

    /**
     * Get the kelompok that owns the laporan karyawan.
     */
    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class);
    }
}
