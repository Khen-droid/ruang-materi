<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MataPelajaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only('mapel', 'kategori', 'kelas');
        return view('laporan.index', [
            'filter' => $filter,
            'jumlah' => Materi::filter($filter)->count(),
            'mapelList' => MataPelajaran::orderBy('nama')->get(),
            'kategoriList' => Kategori::orderBy('nama')->get(),
            'kelasList' => Materi::whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
        ]);
    }

    public function pdf(Request $request)
    {
        $filter = $request->only('mapel', 'kategori', 'kelas');
        $data = [
            'daftar' => Materi::with(['mapel', 'kategori', 'guru'])->filter($filter)
                ->orderBy('mata_pelajaran_id')->orderBy('judul')->get(),
            'mapel' => $filter['mapel'] ?? null ? MataPelajaran::find($filter['mapel'])?->nama : null,
            'kategori' => $filter['kategori'] ?? null ? Kategori::find($filter['kategori'])?->nama : null,
            'kelas' => $filter['kelas'] ?? null,
            'pencetak' => auth()->user()->name,
        ];

        return Pdf::loadView('laporan.materi', $data)->setPaper('a4', 'landscape')
            ->download('laporan-materi-' . now()->format('Ymd-His') . '.pdf');
    }
}
