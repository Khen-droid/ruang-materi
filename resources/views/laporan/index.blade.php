@extends('layouts.app')
@section('title', 'Laporan PDF')
@section('judul', 'Laporan daftar materi')
@section('sub', 'Pilih filter, lalu unduh laporan dalam format PDF.')

@section('isi')
<form method="GET" class="panel p-6 max-w-2xl">
  <div class="grid sm:grid-cols-3 gap-4">
    <div><label class="lbl" for="mapel">Mata pelajaran</label>
      <select class="inp" id="mapel" name="mapel" onchange="this.form.submit()"><option value="">Semua</option>@foreach($mapelList as $m)<option value="{{ $m->id }}" @selected(($filter['mapel'] ?? '')==$m->id)>{{ $m->nama }}</option>@endforeach</select></div>
    <div><label class="lbl" for="kategori">Kategori</label>
      <select class="inp" id="kategori" name="kategori" onchange="this.form.submit()"><option value="">Semua</option>@foreach($kategoriList as $k)<option value="{{ $k->id }}" @selected(($filter['kategori'] ?? '')==$k->id)>{{ $k->nama }}</option>@endforeach</select></div>
    <div><label class="lbl" for="kelas">Kelas</label>
      <select class="inp" id="kelas" name="kelas" onchange="this.form.submit()"><option value="">Semua</option>@foreach($kelasList as $k)<option @selected(($filter['kelas'] ?? '')==$k)>{{ $k }}</option>@endforeach</select></div>
  </div>
  <p class="mt-5 text-lg"><span class="font-display text-3xl font-bold">{{ $jumlah }}</span> materi akan masuk laporan.</p>
  <div class="mt-5 flex gap-2">
    <a class="btn btn-primary @if(!$jumlah) pointer-events-none opacity-50 @endif" href="{{ route('laporan.pdf', $filter) }}">Unduh laporan PDF</a>
    <a class="btn" href="{{ route('laporan.index') }}">Reset filter</a>
  </div>
</form>
@endsection
