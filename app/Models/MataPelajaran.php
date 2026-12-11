<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $fillable = ['kode', 'nama', 'deskripsi', 'warna'];

    public function materis(): HasMany { return $this->hasMany(Materi::class); }

    /** Ikon sampul ditebak dari kode/nama mapel. Kunci ikon ada di partials/ikon-mapel.blade.php */
    public function getIkonAttribute(): string
    {
        $t = strtolower($this->kode . ' ' . $this->nama);
        $cocok = fn (string $pola) => preg_match("/{$pola}/", $t) === 1;

        return match (true) {
            $cocok('matematika|mtk|hitung') => 'hitung',
            $cocok('agama|pai|islam|akidah|fikih|quran|hadis') => 'bulan',
            $cocok('inggris|arab|jepang|mandarin|asing') => 'bahasa',
            $cocok('indonesia|ind\\b|sastra|bahasa') => 'buku',
            $cocok('ipa|fisika|kimia|biologi|sains|alam') => 'atom',
            $cocok('ips|sosial|geografi|sejarah|ekonomi|pkn|kewarganegaraan') => 'dunia',
            default => 'folder',
        };
    }
}
