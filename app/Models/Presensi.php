<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'tanggal',
        'status',
        'status_verifikasi',
        'waktu_masuk',
        'keterangan',
        'metode',
        'dicatat_oleh',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function getStatusLabelAttribute(): string
    {
        return match (strtoupper($this->status)) {
            'HADIR' => 'Hadir',
            'SAKIT' => 'Sakit',
            'IZIN' => 'Izin',
            'ALPA' => 'Alpa / Tanpa Keterangan',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match (strtoupper($this->status)) {
            'HADIR' => 'bg-[#E7F4EA] text-[#0E6026] border border-[#039834]/20',
            'SAKIT' => 'bg-[#FEF9C3] text-[#854D0E] border border-[#EAB308]/20',
            'IZIN' => 'bg-[#E0F2FE] text-[#0369A1] border border-[#0284C7]/20',
            'ALPA' => 'bg-[#FBEAEA] text-[#C81210] border border-[#C81210]/20',
            default => 'bg-[#F3F5F2] text-[#545B52]',
        };
    }

    public function getStatusVerifikasiLabelAttribute(): string
    {
        return match ($this->status_verifikasi) {
            'terverifikasi' => 'Terverifikasi Fisik di Kelas',
            'menunggu' => 'Menunggu Verifikasi Guru',
            'dibatalkan' => 'Dibatalkan Guru (Tidak Ada di Kelas)',
            default => 'Terverifikasi',
        };
    }

    public function getStatusVerifikasiBadgeClassAttribute(): string
    {
        return match ($this->status_verifikasi) {
            'terverifikasi' => 'bg-[#E7F4EA] text-[#0E6026] border border-[#039834]/30',
            'menunggu' => 'bg-[#FEF3C7] text-[#B45309] border border-[#F59E0B]/30',
            'dibatalkan' => 'bg-[#FEE2E2] text-[#B91C1C] border border-[#EF4444]/30',
            default => 'bg-[#F3F5F2] text-[#545B52]',
        };
    }
}
