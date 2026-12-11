@extends('layouts.app')
@section('title', 'Materi')
@section('judul', 'Materi pembelajaran')
@section('sub', 'Cari, filter, dan kelola semua materi.')
@section('aksi')<a href="{{ route('materi.create') }}" class="btn btn-primary">Tambah materi</a>@endsection

@section('isi')
<form method="GET" class="panel p-4 mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_.7fr_auto] items-end">
  <div><label class="lbl" for="q">Cari</label><input class="inp" id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Judul atau deskripsi" oninput="clearTimeout(window.t);window.t=setTimeout(()=>this.form.submit(),450)" @if(request('q')) autofocus onfocus="this.setSelectionRange(this.value.length,this.value.length)" @endif></div>
  <div><label class="lbl" for="mapel">Mata pelajaran</label>
    <select class="inp" id="mapel" name="mapel" onchange="this.form.submit()"><option value="">Semua</option>@foreach($mapelList as $m)<option value="{{ $m->id }}" @selected(request('mapel')==$m->id)>{{ $m->nama }}</option>@endforeach</select></div>
  <div><label class="lbl" for="kategori">Kategori</label>
    <select class="inp" id="kategori" name="kategori" onchange="this.form.submit()"><option value="">Semua</option>@foreach($kategoriList as $k)<option value="{{ $k->id }}" @selected(request('kategori')==$k->id)>{{ $k->nama }}</option>@endforeach</select></div>
  <div><label class="lbl" for="kelas">Kelas</label>
    <select class="inp" id="kelas" name="kelas" onchange="this.form.submit()"><option value="">Semua</option>@foreach($kelasList as $k)<option @selected(request('kelas')==$k)>{{ $k }}</option>@endforeach</select></div>
  <div class="flex items-center gap-3">
    <label class="flex items-center gap-2 text-sm font-medium whitespace-nowrap"><input type="checkbox" name="saya" value="1" class="w-4 h-4 accent-[#5B72F2]" @checked(request('saya')) onchange="this.form.submit()"> Milik saya</label>
    @if(request()->hasAny(['q','mapel','kategori','kelas','saya']))<a href="{{ route('materi.index') }}" class="text-sm font-semibold text-tosca hover:underline whitespace-nowrap">Reset</a>@endif
  </div>
</form>

<div class="panel overflow-x-auto">
  <p class="px-5 pt-5 pb-3"><span class="font-bold text-lg">{{ $daftar->total() }}</span> <span class="text-ink/55 text-sm">total materi</span></p>
  <table class="tbl">
    <thead><tr><th>#</th><th>Judul</th><th>Mata pelajaran</th><th>Kategori</th><th>Kelas</th><th>Guru</th><th>File</th><th class="text-right">Aksi</th></tr></thead>
    <tbody>
    @forelse ($daftar as $m)
      @php $milik = auth()->user()->role === 'admin' || $m->user_id === auth()->id(); @endphp
      <tr>
        <td class="text-[#35D3B0] font-semibold">{{ $daftar->firstItem() + $loop->index }}</td>
        <td class="font-medium max-w-xs"><a class="text-tosca hover:underline" href="{{ route('materi.show', $m) }}">{{ $m->judul }}</a></td>
        <td><span class="flex items-center gap-2" style="--c: {{ $m->mapel->warna }}"><span class="dot"></span>{{ $m->mapel->nama }}</span></td>
        <td>{{ $m->kategori->nama }}</td>
        <td>{{ $m->kelas ?: '-' }}</td>
        <td>{{ $m->guru->name }}</td>
        <td>@if($m->file_path)<span class="badge">{{ strtoupper($m->file_tipe) }} · {{ $m->ukuran_teks }}</span>@else<span class="text-ink/45">Tidak ada</span>@endif</td>
        <td class="text-right whitespace-nowrap">
          <a href="{{ route('materi.show', $m) }}" class="btn btn-sm">Buka</a>
          @if($milik)
            <a href="{{ route('materi.edit', $m) }}" class="btn btn-sm">Ubah</a>
            <form class="inline" method="POST" action="{{ route('materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi {{ addslashes($m->judul) }} beserta filenya?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center py-12 text-ink/60">Belum ada materi yang cocok. Ubah filter atau <a class="text-tosca font-semibold underline" href="{{ route('materi.create') }}">tambah materi baru</a>.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<p class="text-sm text-ink/60 mt-3">Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }} dari {{ $daftar->total() }} materi</p>
<div class="mt-3">{{ $daftar->links('vendor.pagination.numbered') }}</div>
@endsection
