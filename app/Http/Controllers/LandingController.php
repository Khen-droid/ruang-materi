<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Unduhan;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only('q', 'mapel', 'kategori');

        return view('landing', [
            // Katalog publik: cari + filter + pagination
            'daftar' => Materi::with(['mapel', 'kategori', 'guru'])->filter($filter)->latest()
                ->paginate(9)->withQueryString()->fragment('materi'),
            'terpopuler' => Materi::with(['mapel', 'kategori', 'guru'])->where('jumlah_unduhan', '>', 0)
                ->orderByDesc('jumlah_unduhan')->take(4)->get(),
            'mapelList' => MataPelajaran::withCount('materis')->orderBy('nama')->get(),
            'kategoriList' => Kategori::orderBy('nama')->get(),
            'sedangCari' => collect($filter)->filter()->isNotEmpty(),
            'jumlah' => [
                'materi' => Materi::count(),
                'mapel' => MataPelajaran::count(),
                'guru' => User::count(),
                'unduhan' => Unduhan::count(),
            ],
        ]);
    }
}
