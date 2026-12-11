<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Kategori::withCount('materis')
            ->when($request->q, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->orderBy('nama')->paginate(8)->withQueryString();

        return view('kategori.index', compact('daftar'));
    }

    public function create() { return view('kategori.form', ['kategori' => new Kategori]); }

    public function store(Request $request)
    {
        Kategori::create($this->aturan($request));
        return redirect()->route('kategori.index')->with('ok', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori) { return view('kategori.form', compact('kategori')); }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->aturan($request, $kategori->id));
        return redirect()->route('kategori.index')->with('ok', 'Perubahan kategori disimpan.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->materis()->exists()) {
            return back()->with('gagal', "Kategori “{$kategori->nama}” masih dipakai materi. Ubah kategori materinya dulu.");
        }
        $kategori->delete();
        return back()->with('ok', 'Kategori dihapus.');
    }

    private function aturan(Request $r, $id = null): array
    {
        return $r->validate([
            'nama' => ['required', 'max:80', Rule::unique('kategoris', 'nama')->ignore($id)],
        ], [
            'nama.required' => 'Isi nama kategori.',
            'nama.unique' => 'Kategori ini sudah ada.',
        ]);
    }
}
