@extends('layouts.app')
@section('title', $materi->judul)
@section('judul', $materi->judul)
@section('sub', $materi->mapel->nama . ' · ' . $materi->kategori->nama . ($materi->kelas ? ' · Kelas ' . $materi->kelas : ''))
@section('aksi')
  <a href="{{ route('materi.index') }}" class="btn">Kembali</a>
  @if(auth()->user()->role === 'admin' || $materi->user_id === auth()->id())<a href="{{ route('materi.edit', $materi) }}" class="btn">Ubah</a>@endif
  @if($materi->file_path)<a href="{{ route('materi.unduh', $materi) }}" class="btn btn-mark">Unduh file</a>@endif
@endsection

@section('isi')
<div class="grid lg:grid-cols-[1fr_300px] gap-5 items-start">
  <div class="panel overflow-hidden">
    @if(! $materi->file_path)
      <div class="p-12 text-center text-ink/60">Materi ini belum punya file. Pilih Ubah untuk mengunggahnya.</div>
    @elseif($materi->jenis_pratinjau === 'pdf')
      <iframe src="{{ asset('storage/' . $materi->file_path) }}" class="w-full h-[75vh]" title="Pratinjau {{ $materi->judul }}"></iframe>
    @elseif($materi->jenis_pratinjau === 'gambar')
      <img src="{{ asset('storage/' . $materi->file_path) }}" alt="{{ $materi->judul }}" class="w-full">
    @elseif($materi->jenis_pratinjau === 'video')
      <video controls class="w-full bg-black"><source src="{{ asset('storage/' . $materi->file_path) }}" type="video/mp4"></video>
    @else
      <div class="p-12 text-center">
        <p class="font-display text-5xl font-bold text-tosca">{{ strtoupper($materi->file_tipe) }}</p>
        <p class="mt-3 text-ink/65 max-w-sm mx-auto">Pratinjau hanya tersedia untuk PDF, gambar, dan video. Unduh file untuk membukanya.</p>
      </div>
    @endif
  </div>

  <aside class="panel p-5 space-y-4" style="--c: {{ $materi->mapel->warna }}">
    <div><p class="text-sm text-ink/60">Deskripsi</p><p class="mt-1 leading-relaxed">{{ $materi->deskripsi ?: 'Belum ada deskripsi.' }}</p></div>
    <dl class="text-sm space-y-2 border-t border-line pt-4">
      <div class="flex justify-between gap-3"><dt class="text-ink/60">Diunggah oleh</dt><dd class="font-semibold text-right">{{ $materi->guru->name }}</dd></div>
      <div class="flex justify-between gap-3"><dt class="text-ink/60">Tanggal</dt><dd class="font-semibold">{{ $materi->created_at->translatedFormat('j F Y') }}</dd></div>
      <div class="flex justify-between gap-3"><dt class="text-ink/60">Nama file</dt><dd class="font-semibold text-right break-all">{{ $materi->file_nama ?: '-' }}</dd></div>
      <div class="flex justify-between gap-3"><dt class="text-ink/60">Ukuran</dt><dd class="font-semibold">{{ $materi->ukuran_teks }}</dd></div>
      <div class="flex justify-between gap-3"><dt class="text-ink/60">Diunduh</dt><dd class="font-semibold">{{ $materi->jumlah_unduhan }} kali</dd></div>
    </dl>
  </aside>
</div>
@endsection
