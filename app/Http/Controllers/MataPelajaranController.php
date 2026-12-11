<?php
namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $daftar = MataPelajaran::withCount('materis')
            ->when($request->q, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%")->orWhere('kode', 'like', "%{$v}%"))
            ->orderBy('nama')->paginate(8)->withQueryString();

        return view('mapel.index', compact('daftar'));
    }

    public function create() { return view('mapel.form', ['mapel' => new MataPelajaran(['warna' => '#5B72F2'])]); }

    public function store(Request $request)
    {
        MataPelajaran::create($this->aturan($request));
        return redirect()->route('mata-pelajaran.index')->with('ok', 'Mata pelajaran ditambahkan.');
    }

    public function edit(MataPelajaran $mapel) { return view('mapel.form', compact('mapel')); }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $mapel->update($this->aturan($request, $mapel->id));
        return redirect()->route('mata-pelajaran.index')->with('ok', 'Perubahan mata pelajaran disimpan.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        if ($mapel->materis()->exists()) {
            return back()->with('gagal', "“{$mapel->nama}” masih punya materi. Pindahkan atau hapus materinya dulu.");
        }
        $mapel->delete();
        return back()->with('ok', 'Mata pelajaran dihapus.');
    }

    private function aturan(Request $r, $id = null): array
    {
        return $r->validate([
            'kode' => ['required', 'max:15', Rule::unique('mata_pelajarans', 'kode')->ignore($id)],
            'nama' => ['required', 'max:100'],
            'deskripsi' => ['nullable', 'max:500'],
            'warna' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'kode.required' => 'Isi kode mata pelajaran.',
            'kode.unique' => 'Kode ini sudah dipakai mata pelajaran lain.',
            'nama.required' => 'Isi nama mata pelajaran.',
            'warna.regex' => 'Pilih warna label.',
        ]);
    }
}
