@extends('layouts.app')
@section('title', 'Mata pelajaran')
@section('judul', 'Mata pelajaran')
@section('sub', 'Setiap materi dikelompokkan ke satu mata pelajaran.')
@section('aksi')@if(auth()->user()->role === 'admin')<a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">Tambah mata pelajaran</a>@endif @endsection

@section('isi')
<form method="GET" class="mb-4 max-w-md"><input class="inp" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode mata pelajaran" oninput="clearTimeout(window.t);window.t=setTimeout(()=>this.form.submit(),450)"></form>
<div class="panel overflow-x-auto">
  <table class="tbl">
    <thead><tr><th>Kode</th><th>Nama</th><th>Deskripsi</th><th>Materi</th>@if(auth()->user()->role==='admin')<th class="text-right">Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($daftar as $m)
      <tr>
        <td><span class="badge" style="background:{{ $m->warna }}22"><span class="dot" style="--c:{{ $m->warna }}"></span>{{ $m->kode }}</span></td>
        <td class="font-semibold">{{ $m->nama }}</td>
        <td class="text-ink/65 max-w-xs truncate">{{ $m->deskripsi ?: '-' }}</td>
        <td><a class="font-semibold text-tosca hover:underline" href="{{ route('materi.index', ['mapel' => $m->id]) }}">{{ $m->materis_count }} materi</a></td>
        @if(auth()->user()->role==='admin')
        <td class="text-right whitespace-nowrap">
          <a href="{{ route('mata-pelajaran.edit', $m) }}" class="btn btn-sm">Ubah</a>
          <form class="inline" method="POST" action="{{ route('mata-pelajaran.destroy', $m) }}" onsubmit="return confirm('Hapus {{ addslashes($m->nama) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td>
        @endif
      </tr>
    @empty
      <tr><td colspan="5" class="text-center py-10 text-ink/60">Tidak ada mata pelajaran yang cocok. Coba kata kunci lain atau tambahkan yang baru.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="mt-5">{{ $daftar->links('vendor.pagination.numbered') }}</div>
@endsection
