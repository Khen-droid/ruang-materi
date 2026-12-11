<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materi extends Model
{
    protected $fillable = [
        'user_id', 'mata_pelajaran_id', 'kategori_id', 'judul', 'deskripsi', 'kelas',
        'file_path', 'file_nama', 'file_tipe', 'file_ukuran', 'sampul_path', 'jumlah_unduhan',
    ];

    public function guru(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function mapel(): BelongsTo { return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id'); }
    public function kategori(): BelongsTo { return $this->belongsTo(Kategori::class); }
    public function unduhans(): HasMany { return $this->hasMany(Unduhan::class); }

    /** Pencarian + filter dipakai di halaman materi, beranda, dan laporan PDF. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, fn ($x, $v) => $x->where(fn ($y) => $y
                ->where('judul', 'like', "%{$v}%")->orWhere('deskripsi', 'like', "%{$v}%")))
            ->when($f['mapel'] ?? null, fn ($x, $v) => $x->where('mata_pelajaran_id', $v))
            ->when($f['kategori'] ?? null, fn ($x, $v) => $x->where('kategori_id', $v))
            ->when($f['kelas'] ?? null, fn ($x, $v) => $x->where('kelas', $v));
    }

    public function getUkuranTeksAttribute(): string
    {
        $b = $this->file_ukuran;
        if ($b <= 0) return '-';
        return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : max(1, round($b / 1024)) . ' KB';
    }

    /** Label di kartu: baru = 7 hari terakhir, populer = diunduh minimal 5 kali */
    public function getBaruAttribute(): bool { return $this->created_at && $this->created_at->gt(now()->subDays(7)); }
    public function getPopulerAttribute(): bool { return $this->jumlah_unduhan >= 5; }

    /** Gambar kartu: sampul khusus > file gambar itu sendiri > null (kartu memakai ikon mapel) */
    public function getGambarSampulAttribute(): ?string
    {
        if ($this->sampul_path) return asset('storage/' . $this->sampul_path);
        if ($this->file_path && $this->jenis_pratinjau === 'gambar') return asset('storage/' . $this->file_path);
        return null;
    }

    public function getJenisPratinjauAttribute(): string
    {
        return match (true) {
            in_array($this->file_tipe, ['jpg', 'jpeg', 'png', 'webp']) => 'gambar',
            $this->file_tipe === 'pdf' => 'pdf',
            $this->file_tipe === 'mp4' => 'video',
            default => 'none',
        };
    }
}
