@extends('layouts.app')
@section('title', $mapel->exists ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran')
@section('judul', $mapel->exists ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran')
@section('isi')
<form method="POST" class="panel p-6 max-w-xl space-y-4" action="{{ $mapel->exists ? route('mata-pelajaran.update', $mapel) : route('mata-pelajaran.store') }}">
  @csrf @if($mapel->exists) @method('PUT') @endif
  <div class="grid sm:grid-cols-3 gap-4">
    <div><label class="lbl" for="kode">Kode</label><input class="inp" id="kode" name="kode" value="{{ old('kode', $mapel->kode) }}" placeholder="MTK">@error('kode')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="sm:col-span-2"><label class="lbl" for="nama">Nama</label><input class="inp" id="nama" name="nama" value="{{ old('nama', $mapel->nama) }}" placeholder="Matematika">@error('nama')<p class="err">{{ $message }}</p>@enderror</div>
  </div>
  <div><label class="lbl" for="deskripsi">Deskripsi</label><textarea class="inp" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>@error('deskripsi')<p class="err">{{ $message }}</p>@enderror</div>
  <div>
    <label class="lbl" for="warna">Warna label</label>
    <input type="color" id="warna" name="warna" value="{{ old('warna', $mapel->warna) }}" class="h-11 w-20 rounded-lg border-2 border-line bg-white p-1 cursor-pointer">
    <p class="text-sm text-ink/60 mt-1">Dipakai pada tab map materi.</p>
    @error('warna')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div class="flex gap-2 pt-2"><button class="btn btn-primary">Simpan</button><a class="btn" href="{{ route('mata-pelajaran.index') }}">Batal</a></div>
</form>
@endsection
