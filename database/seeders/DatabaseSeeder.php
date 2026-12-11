<?php
namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Unduhan;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        $akun = [];
        foreach ([
            ['Admin Sekolah', 'admin@sekolah.test', 'admin'],
            ['Ahmad Zaki', 'guru@sekolah.test', 'guru'],
            ['Siti Rahma', 'guru2@sekolah.test', 'guru'],
        ] as [$nama, $email, $role]) {
            $u = new User;
            $u->forceFill(['name' => $nama, 'email' => $email, 'password' => Hash::make('password'), 'role' => $role])->save();
            $akun[] = $u;
        }

        $mapel = collect([
            ['MTK', 'Matematika', '#5B72F2'], ['IND', 'Bahasa Indonesia', '#F2675A'],
            ['IPA', 'Ilmu Pengetahuan Alam', '#35D3B0'], ['PAI', 'Pendidikan Agama Islam', '#3AA8F5'],
            ['ING', 'Bahasa Inggris', '#F5A524'],
        ])->map(fn ($m) => MataPelajaran::create(['kode' => $m[0], 'nama' => $m[1], 'warna' => $m[2],
            'deskripsi' => "Materi pembelajaran {$m[1]}."]));

        $kategori = collect(['Modul Ajar', 'Slide Presentasi', 'Lembar Kerja', 'Bank Soal', 'Video Pembelajaran'])
            ->map(fn ($n) => Kategori::create(['nama' => $n]));

        $contoh = [
            ['Pecahan dan Desimal', 0, 0, 'VII'], ['Teks Eksposisi', 1, 1, 'VIII'], ['Sistem Pencernaan Manusia', 2, 1, 'VIII'],
            ['Fikih Thaharah', 3, 0, 'VII'], ['Simple Present Tense', 4, 2, 'VII'], ['Persamaan Linear', 0, 2, 'IX'],
            ['Latihan Soal UTS IPA', 2, 3, 'IX'], ['Cerpen dan Unsur Intrinsik', 1, 0, 'IX'], ['Asmaul Husna', 3, 1, 'VII'],
        ];
        foreach ($contoh as $i => [$judul, $m, $k, $kelas]) {
            $materi = Materi::create([
                'user_id' => $akun[1 + $i % 2]->id, 'mata_pelajaran_id' => $mapel[$m]->id, 'kategori_id' => $kategori[$k]->id,
                'judul' => $judul, 'kelas' => $kelas,
                'deskripsi' => "Materi {$judul} untuk kelas {$kelas}. Unggah file asli lewat menu Materi untuk mengganti contoh ini.",
                'created_at' => now()->subDays(9 - $i),
            ]);
            // Data contoh statistik unduhan (file asli diunggah lewat aplikasi)
            $n = rand(2, 9);
            for ($j = 0; $j < $n; $j++) {
                Unduhan::create(['materi_id' => $materi->id, 'ip' => '127.0.0.1', 'created_at' => now()->subDays(rand(0, 50))]);
            }
            $materi->update(['jumlah_unduhan' => $n]);
        }
    }
}
