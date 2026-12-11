@extends('layouts.app')
@section('title', $kategori->exists ? 'Ubah kategori' : 'Tambah kategori')
@section('judul', $kategori->exists ? 'Ubah kategori' : 'Tambah kategori')
@section('isi')
<form method="POST" class="panel p-6 max-w-md space-y-4" action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">
  @csrf @if($kategori->exists) @method('PUT') @endif
  <div><label class="lbl" for="nama">Nama kategori</label><input class="inp" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" placeholder="Modul Ajar" autofocus>@error('nama')<p class="err">{{ $message }}</p>@enderror</div>
  <div class="flex gap-2 pt-2"><button class="btn btn-primary">Simpan</button><a class="btn" href="{{ route('kategori.index') }}">Batal</a></div>
</form>
@endsection
