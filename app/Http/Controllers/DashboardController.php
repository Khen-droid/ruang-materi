<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Unduhan;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hariIni = now()->startOfDay();

        // 180 hari unduhan harian: dasar grafik area (pilihan 7/14/30/60/90 hari + pembanding periode sebelumnya)
        $mulai = $hariIni->copy()->subDays(179);
        $perHari = Unduhan::where('created_at', '>=', $mulai)->get()->groupBy(fn ($u) => $u->created_at->format('Y-m-d'));
        $seriUnduhan = collect(range(0, 179))->map(function ($i) use ($mulai, $perHari) {
            $t = $mulai->copy()->addDays($i)->format('Y-m-d');
            return ['t' => $t, 'n' => $perHari->get($t, collect())->count()];
        })->values();

        // Materi baru 7 hari terakhir
        $awalMinggu = $hariIni->copy()->subDays(6);
        $materiHari = Materi::where('created_at', '>=', $awalMinggu)->get()->groupBy(fn ($m) => $m->created_at->format('Y-m-d'));
        $seriMateri = collect(range(0, 6))->map(function ($i) use ($awalMinggu, $materiHari) {
            $t = $awalMinggu->copy()->addDays($i)->format('Y-m-d');
            return ['t' => $t, 'n' => $materiHari->get($t, collect())->count()];
        })->values();

        // Donut kategori: 4 terbanyak + "Lainnya"
        $kat = Kategori::withCount('materis')->get()->where('materis_count', '>', 0)->sortByDesc('materis_count')->values();
        $donut = $kat->take(4)->map(fn ($k) => ['nama' => $k->nama, 'n' => $k->materis_count])->values();
        if ($kat->count() > 4) $donut->push(['nama' => 'Lainnya', 'n' => $kat->slice(4)->sum('materis_count')]);

        $minggu = $awalMinggu;
        $lalu = $hariIni->copy()->subDays(13);

        return view('dashboard', [
            'total' => [
                'materi' => Materi::count(),
                'unduhan' => Unduhan::count(),
                'mapel' => MataPelajaran::count(),
                'guru' => User::count(),
            ],
            'delta' => [
                'materi' => $this->delta(Materi::where('created_at', '>=', $minggu)->count(),
                    Materi::whereBetween('created_at', [$lalu, $minggu])->count()),
                'unduhan' => $this->delta(Unduhan::where('created_at', '>=', $minggu)->count(),
                    Unduhan::whereBetween('created_at', [$lalu, $minggu])->count()),
            ],
            'milikSaya' => Materi::where('user_id', auth()->id())->count(),
            'seriUnduhan' => $seriUnduhan,
            'seriMateri' => $seriMateri,
            'materiMinggu' => $seriMateri->sum('n'),
            'donut' => $donut,
            'populer' => Materi::with('mapel')->where('jumlah_unduhan', '>', 0)->orderByDesc('jumlah_unduhan')->take(5)->get(),
            'terbaru' => Materi::with(['mapel', 'guru'])->latest()->take(5)->get(),
        ]);
    }

    /** Perubahan persen minggu ini dibanding minggu lalu (null jika tidak ada pembanding). */
    private function delta(int $sekarang, int $lalu): ?int
    {
        if ($lalu === 0) return $sekarang > 0 ? 100 : null;
        return (int) round(($sekarang - $lalu) / $lalu * 100);
    }
}
