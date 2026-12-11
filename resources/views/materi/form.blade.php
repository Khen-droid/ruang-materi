@extends('layouts.app')
@section('title', $materi->exists ? 'Ubah materi' : 'Tambah materi')
@section('judul', $materi->exists ? 'Ubah materi' : 'Tambah materi')
@section('isi')
<form method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-[1.3fr_1fr] gap-5 items-start"
      action="{{ $materi->exists ? route('materi.update', $materi) : route('materi.store') }}"
      x-data="{ nama:'', ukuran:'', gambar:null,
        pilih(e){ const f=e.target.files[0]; if(!f){this.nama='';this.gambar=null;return}
          this.nama=f.name; this.ukuran=f.size>1048576?(f.size/1048576).toFixed(1)+' MB':Math.max(1,Math.round(f.size/1024))+' KB';
          this.gambar=f.type.startsWith('image/')?URL.createObjectURL(f):null } }">
  @csrf @if($materi->exists) @method('PUT') @endif

  <div class="panel p-6 space-y-4">
    <div><label class="lbl" for="judul">Judul materi</label><input class="inp" id="judul" name="judul" value="{{ old('judul', $materi->judul) }}" placeholder="Pecahan dan Desimal">@error('judul')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="lbl" for="mata_pelajaran_id">Mata pelajaran</label>
        <select class="inp" id="mata_pelajaran_id" name="mata_pelajaran_id"><option value="">Pilih</option>@foreach($mapelList as $m)<option value="{{ $m->id }}" @selected(old('mata_pelajaran_id', $materi->mata_pelajaran_id)==$m->id)>{{ $m->nama }}</option>@endforeach</select>
        @error('mata_pelajaran_id')<p class="err">{{ $message }}</p>@enderror</div>
      <div><label class="lbl" for="kategori_id">Kategori</label>
        <select class="inp" id="kategori_id" name="kategori_id"><option value="">Pilih</option>@foreach($kategoriList as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $materi->kategori_id)==$k->id)>{{ $k->nama }}</option>@endforeach</select>
        @error('kategori_id')<p class="err">{{ $message }}</p>@enderror</div>
    </div>
    <div class="max-w-[10rem]"><label class="lbl" for="kelas">Kelas</label><input class="inp" id="kelas" name="kelas" value="{{ old('kelas', $materi->kelas) }}" placeholder="VII">@error('kelas')<p class="err">{{ $message }}</p>@enderror</div>
    <div><label class="lbl" for="deskripsi">Deskripsi</label><textarea class="inp" id="deskripsi" name="deskripsi" rows="5" placeholder="Apa yang dibahas di materi ini?">{{ old('deskripsi', $materi->deskripsi) }}</textarea>@error('deskripsi')<p class="err">{{ $message }}</p>@enderror</div>
  </div>

  <div class="panel p-6">
    <label class="lbl" for="file">File materi</label>
    <label for="file" class="block border-2 border-dashed border-tosca/50 rounded-xl p-6 text-center cursor-pointer hover:bg-tosca-soft">
      <template x-if="gambar"><img :src="gambar" alt="" class="max-h-40 mx-auto mb-3 rounded-lg border border-line"></template>
      <p class="font-semibold" x-text="nama || 'Pilih file dari perangkat'"></p>
      <p class="text-sm text-ink/60 mt-1" x-text="nama ? ukuran : 'PDF, Word, PowerPoint, Excel, gambar, MP4, ZIP. Maks. 20 MB.'"></p>
    </label>
    <input class="sr-only" id="file" type="file" name="file" @change="pilih($event)">
    @error('file')<p class="err" role="alert">{{ $message }}</p>@enderror
    @if($materi->exists && $materi->file_path)
      <p class="text-sm mt-3 text-ink/70">File saat ini: <b>{{ $materi->file_nama }}</b> ({{ $materi->ukuran_teks }}). Pilih file baru hanya jika ingin menggantinya.</p>
    @endif
    <div class="mt-6" x-data="{ pratinjau: null, lihat(e){ const f = e.target.files[0]; this.pratinjau = f ? URL.createObjectURL(f) : null } }">
      <label class="lbl" for="sampul">Gambar sampul <span class="text-ink/50 font-normal">(opsional)</span></label>
      <div class="flex items-center gap-3">
        <div class="w-24 h-16 rounded-lg overflow-hidden border border-line bg-paper grid place-items-center shrink-0">
          <template x-if="pratinjau"><img :src="pratinjau" alt="" class="w-full h-full object-cover"></template>
          <template x-if="!pratinjau">
            @if($materi->sampul_path)<img src="{{ asset('storage/' . $materi->sampul_path) }}" alt="" class="w-full h-full object-cover">@else<span class="text-xs text-ink/40">Belum ada</span>@endif
          </template>
        </div>
        <input class="inp !py-1.5 text-sm" id="sampul" type="file" name="sampul" accept="image/png,image/jpeg,image/webp" @change="lihat($event)">
      </div>
      <p class="text-xs text-ink/55 mt-1.5">JPG, PNG, atau WEBP, maks. 2 MB. Tampil di kartu materi. Kosongkan untuk memakai ikon mata pelajaran.</p>
      @error('sampul')<p class="err" role="alert">{{ $message }}</p>@enderror
      @if($materi->sampul_path)<label class="flex items-center gap-2 text-sm mt-2"><input type="checkbox" name="hapus_sampul" value="1" class="w-4 h-4 accent-[#5B72F2]"> Hapus sampul saat ini</label>@endif
    </div>
    <div class="flex gap-2 mt-6"><button class="btn btn-primary">{{ $materi->exists ? 'Simpan perubahan' : 'Unggah materi' }}</button><a class="btn" href="{{ $materi->exists ? route('materi.show', $materi) : route('materi.index') }}">Batal</a></div>
  </div>
</form>
@endsection
