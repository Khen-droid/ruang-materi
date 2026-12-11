<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Unduhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    private const TIPE = 'pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,webp,mp4,zip';

    public function index(Request $request)
    {
        $daftar = Materi::with(['mapel', 'kategori', 'guru'])
            ->filter($request->only('q', 'mapel', 'kategori', 'kelas'))
            ->when($request->boolean('saya'), fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()->paginate(8)->withQueryString();

        return view('materi.index', [
            'daftar' => $daftar,
            'mapelList' => MataPelajaran::orderBy('nama')->get(),
            'kategoriList' => Kategori::orderBy('nama')->get(),
            'kelasList' => Materi::whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
        ]);
    }

    public function create()
    {
        return view('materi.form', ['materi' => new Materi] + $this->pilihan());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), $this->pesan());
        $data['user_id'] = auth()->id();
        $materi = Materi::create($data + $this->simpanFile($request) + $this->simpanSampul($request));

        return redirect()->route('materi.show', $materi)->with('ok', 'Materi diunggah dan siap dibuka.');
    }

    public function show(Materi $materi)
    {
        $materi->load(['mapel', 'kategori', 'guru']);
        return view('materi.show', compact('materi'));
    }

    public function edit(Materi $materi)
    {
        $this->izinkan($materi);
        return view('materi.form', compact('materi') + $this->pilihan());
    }

    public function update(Request $request, Materi $materi)
    {
        $this->izinkan($materi);
        $data = $request->validate($this->aturan(false), $this->pesan());

        $file = [];
        if ($request->hasFile('file')) {
            $this->hapusFile($materi);
            $file = $this->simpanFile($request);
        }
        $sampul = [];
        if ($request->hasFile('sampul')) {
            $this->hapusSampul($materi);
            $sampul = $this->simpanSampul($request);
        } elseif ($request->boolean('hapus_sampul')) {
            $this->hapusSampul($materi);
            $sampul = ['sampul_path' => null];
        }
        $materi->update($data + $file + $sampul);

        return redirect()->route('materi.show', $materi)->with('ok', 'Perubahan materi disimpan.');
    }

    public function destroy(Materi $materi)
    {
        $this->izinkan($materi);
        $this->hapusFile($materi);
        $this->hapusSampul($materi);
        $materi->delete();

        return redirect()->route('materi.index')->with('ok', 'Materi dihapus.');
    }

    /** Publik: siapa pun bisa mengunduh; setiap unduhan dicatat untuk statistik dashboard. */
    public function unduh(Request $request, Materi $materi)
    {
        abort_unless($materi->file_path && Storage::disk('public')->exists($materi->file_path), 404, 'File materi tidak ditemukan.');

        $materi->increment('jumlah_unduhan');
        Unduhan::create(['materi_id' => $materi->id, 'ip' => $request->ip()]);

        return Storage::disk('public')->download($materi->file_path, $materi->file_nama);
    }

    // ---------- helper ----------
    private function izinkan(Materi $m): void
    {
        abort_unless(auth()->user()->role === 'admin' || $m->user_id === auth()->id(), 403, 'Anda hanya bisa mengubah materi milik Anda sendiri.');
    }

    private function pilihan(): array
    {
        return ['mapelList' => MataPelajaran::orderBy('nama')->get(), 'kategoriList' => Kategori::orderBy('nama')->get()];
    }

    private function aturan(bool $wajibFile): array
    {
        return [
            'judul' => ['required', 'max:150'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajarans,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kelas' => ['nullable', 'max:20'],
            'deskripsi' => ['nullable', 'max:2000'],
            'file' => [$wajibFile ? 'required' : 'nullable', 'file', 'mimes:' . self::TIPE, 'max:20480'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function pesan(): array
    {
        return [
            'judul.required' => 'Isi judul materi.',
            'mata_pelajaran_id.required' => 'Pilih mata pelajaran.',
            'kategori_id.required' => 'Pilih kategori.',
            'file.required' => 'Pilih file materi yang akan diunggah.',
            'file.mimes' => 'Tipe file belum didukung. Gunakan ' . strtoupper(str_replace(',', ', ', self::TIPE)) . '.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
            'sampul.image' => 'Sampul harus berupa gambar (JPG, PNG, atau WEBP).',
            'sampul.mimes' => 'Sampul harus berupa JPG, PNG, atau WEBP.',
            'sampul.max' => 'Ukuran sampul maksimal 2 MB.',
            'file.uploaded' => 'Unggahan gagal. Ukuran file mungkin melebihi batas server (upload_max_filesize).',
        ];
    }

    private function simpanFile(Request $request): array
    {
        if (! $request->hasFile('file')) return [];
        $f = $request->file('file');

        return [
            'file_path' => $f->store('materi', 'public'),
            'file_nama' => $f->getClientOriginalName(),
            'file_tipe' => strtolower($f->getClientOriginalExtension()),
            'file_ukuran' => $f->getSize(),
        ];
    }

    private function simpanSampul(Request $request): array
    {
        return $request->hasFile('sampul') ? ['sampul_path' => $request->file('sampul')->store('sampul', 'public')] : [];
    }

    private function hapusSampul(Materi $m): void
    {
        if ($m->sampul_path) Storage::disk('public')->delete($m->sampul_path);
    }

    private function hapusFile(Materi $m): void
    {
        if ($m->file_path) Storage::disk('public')->delete($m->file_path);
    }
}
