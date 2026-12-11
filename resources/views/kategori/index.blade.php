@extends('layouts.app')
@section('title', 'Kategori')
@section('judul', 'Kategori materi')
@section('sub', 'Jenis materi, misalnya modul ajar atau lembar kerja.')
@section('aksi')@if(auth()->user()->role === 'admin')<a href="{{ route('kategori.create') }}" class="btn btn-primary">Tambah kategori</a>@endif @endsection

@section('isi')
<form method="GET" class="mb-4 max-w-md"><input class="inp" type="search" name="q" value="{{ request('q') }}" placeholder="Cari kategori" oninput="clearTimeout(window.t);window.t=setTimeout(()=>this.form.submit(),450)"></form>
<div class="panel overflow-x-auto">
  <table class="tbl">
    <thead><tr><th>Nama kategori</th><th>Jumlah materi</th>@if(auth()->user()->role==='admin')<th class="text-right">Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($daftar as $k)
      <tr>
        <td class="font-semibold">{{ $k->nama }}</td>
        <td><a class="font-semibold text-tosca hover:underline" href="{{ route('materi.index', ['kategori' => $k->id]) }}">{{ $k->materis_count }} materi</a></td>
        @if(auth()->user()->role==='admin')
        <td class="text-right whitespace-nowrap">
          <a href="{{ route('kategori.edit', $k) }}" class="btn btn-sm">Ubah</a>
          <form class="inline" method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td>
        @endif
      </tr>
    @empty
      <tr><td colspan="3" class="text-center py-10 text-ink/60">Tidak ada kategori yang cocok. Coba kata kunci lain atau tambahkan yang baru.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="mt-5">{{ $daftar->links('vendor.pagination.numbered') }}</div>
@endsection
