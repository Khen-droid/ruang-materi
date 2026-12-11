<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
@php
  // Teks dan gaya animasi hero. Ubah di sini. Gunakan huruf ASCII biasa karena tulisan tangan robot hanya mengenal huruf latin dasar.
  $hero = [
    'brand' => 'ruang materi',
    'palette' => ['accent' => '#5B72F2', 'second' => '#35D3B0', 'onAccent' => '#ffffff'],
    'theme' => 'system', // mengikuti kelas .dark pada <html>
    'themeToggle' => false,
    'links' => [
      ['label' => 'Materi terbaru', 'href' => '#materi'],
      ['label' => 'Statistik', 'href' => '#statistik'],
    ],
    'signIn' => null,
    'signUp' => auth()->check()
        ? ['label' => 'Buka dashboard', 'href' => route('dashboard')]
        : ['label' => 'Masuk sebagai guru', 'href' => route('login')],
    'hero' => [
      'title' => "Guru + siswa,\nsatu ruang materi.",
      'cta' => 'Lihat materi',
      'ctaHref' => '#materi',
      'note' => "Modul, slide, dan lembar kerja dari guru.\nTinggal unduh, kapan saja.",
      'letterhead' => 'RUANG MATERI',
      'address' => 'KELAS DIGITAL',
      'envelopes' => [
        "Siswa Kelas VII\nBab 3: Pecahan\nMatematika",
        "Siswa Kelas VIII\nBab 5: Pencernaan\nIPA",
        "Siswa Kelas IX\nBab 2: Persamaan\nMatematika",
      ],
      'card' => 'hello', // papan tulis bertuliskan "halo"
      'hand' => 'casual',
      'ink' => 'blue',
      'letters' => [
        ['greeting' => 'Halo anak-anak,', 'body' => 'Modul Pecahan dan Desimal sudah siap diunduh. Baca dulu sebelum kelas minggu depan ya.', 'sign' => 'Bu Siti'],
        ['greeting' => 'Selamat pagi kelas VIII,', 'body' => 'Slide sistem pencernaan dan lembar kerjanya sudah diunggah. Kerjakan latihannya, lalu kita bahas bersama.', 'sign' => 'Pak Budi'],
        ['greeting' => 'Untuk siswa kelas IX,', 'body' => 'Latihan persamaan linear lengkap dengan kunci jawaban sudah ada. Semangat belajarnya!', 'sign' => 'Bu Siti'],
      ],
    ],
    // Bagian lain milik komponen asli tidak dipakai
    'composer' => null, 'steps' => null, 'cards' => null, 'integrations' => null, 'pricing' => null,
    'quotes' => null, 'faq' => null, 'samples' => null, 'footer' => null,
  ];
@endphp

{{-- Hero animasi: lengan robot menulis catatan guru. Isi di dalam div ini tampil selagi skrip dimuat atau jika JavaScript mati. --}}
<div id="hero-penulis" data-props='@json($hero)'>
  <header class="max-w-6xl mx-auto px-5 py-5 flex items-center justify-between">
    <span class="text-xl font-bold tracking-tight">Ruang Materi</span>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">{{ auth()->check() ? 'Buka dashboard' : 'Masuk sebagai guru' }}</a>
  </header>
  <div class="max-w-6xl mx-auto px-5 py-16">
    <h1 class="font-extrabold tracking-tight text-5xl sm:text-6xl leading-[1.05]">Guru + siswa, satu ruang materi.</h1>
    <p class="mt-5 text-lg text-ink/70">Modul, slide, dan lembar kerja dari guru. Tinggal unduh, kapan saja.</p>
    <a href="#materi" class="btn btn-primary mt-8 py-3 px-5">Lihat materi</a>
  </div>
</div>

<section id="statistik" class="bg-white border-y border-line">
  <dl class="max-w-6xl mx-auto px-5 py-8 grid grid-cols-2 sm:grid-cols-4 gap-6">
    @foreach (['materi'=>'Materi','mapel'=>'Mata pelajaran','guru'=>'Pengajar','unduhan'=>'Kali diunduh'] as $k => $l)
      <div><dd data-hitung="{{ $jumlah[$k] }}" class="text-3xl font-bold leading-none text-tosca">{{ $jumlah[$k] }}</dd><dt class="text-sm text-ink/60 mt-1">{{ $l }}</dt></div>
    @endforeach
  </dl>
</section>

@if (! $sedangCari && $terpopuler->isNotEmpty())
<section id="populer" class="max-w-6xl mx-auto px-5 pt-14">
  <h2 class="text-2xl font-bold tracking-tight">Paling banyak diunduh</h2>
  <p class="text-ink/60 text-sm mt-1">Pilihan teman-teman kamu minggu ini.</p>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
    @foreach ($terpopuler as $i => $m)
      @php $tag = $m->file_path ? 'a' : 'div'; @endphp
      <{{ $tag }} @if($m->file_path) href="{{ route('materi.unduh', $m) }}" @endif class="panel nb p-4 flex items-center gap-3 anim {{ $m->file_path ? 'hover:-translate-y-1' : '' }}" style="--c: {{ $m->mapel->warna }}; --i: {{ $i }}">
        <span class="text-3xl font-extrabold tabular-nums text-tosca/35 w-7 text-center">{{ $i + 1 }}</span>
        <span class="grid place-items-center w-11 h-11 rounded-xl text-white shrink-0" style="background: var(--c)">@include('partials.ikon-mapel', ['ikon' => $m->mapel->ikon, 'class' => 'w-5 h-5'])</span>
        <span class="min-w-0"><span class="block font-semibold truncate">{{ $m->judul }}</span><span class="block text-xs text-ink/55 truncate">{{ $m->mapel->nama }} · {{ $m->jumlah_unduhan }}x diunduh</span></span>
      </{{ $tag }}>
    @endforeach
  </div>
</section>
@endif

<section id="materi" class="max-w-6xl mx-auto px-5 py-14">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h2 class="text-2xl font-bold tracking-tight flex flex-wrap items-center gap-3">{{ $sedangCari ? 'Hasil pencarian' : 'Semua materi' }} <span class="stiker">Gratis diunduh!</span></h2>
      <p class="text-ink/60 text-sm mt-1">{{ $daftar->total() }} materi{{ $sedangCari ? ' ditemukan' : ' tersedia' }}. Klik unduh untuk menyimpan filenya.</p>
    </div>
  </div>

  <form method="GET" action="{{ route('home') }}#materi" class="mt-5 flex flex-col sm:flex-row gap-3">
    @if(request('mapel'))<input type="hidden" name="mapel" value="{{ request('mapel') }}">@endif
    <div class="relative flex-1">
      <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-ink/40" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
      <input class="inp nb !pl-10" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi materi" aria-label="Cari materi"
             oninput="clearTimeout(window.t);window.t=setTimeout(()=>this.form.submit(),600)" @if(request('q')) autofocus onfocus="this.setSelectionRange(this.value.length,this.value.length)" @endif>
    </div>
    <select class="inp nb sm:!w-56" name="kategori" aria-label="Kategori" onchange="this.form.submit()">
      <option value="">Semua kategori</option>
      @foreach ($kategoriList as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach
    </select>
    <button class="btn btn-primary nb">Cari</button>
  </form>

  <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="Filter mata pelajaran">
    @php $dasar = array_filter(['q' => request('q'), 'kategori' => request('kategori')]); @endphp
    <a href="{{ route('home', $dasar) }}#materi" class="chip nb {{ request('mapel') ? '' : 'aktif' }}">Semua</a>
    @foreach ($mapelList as $mp)
      <a href="{{ route('home', $dasar + ['mapel' => $mp->id]) }}#materi" class="chip nb {{ request('mapel') == $mp->id ? 'aktif' : '' }}" @if(request('mapel') == $mp->id) aria-current="true" @endif>
        <span class="dot" style="--c: {{ $mp->warna }}"></span>{{ $mp->nama }}<span class="opacity-60 font-medium">{{ $mp->materis_count }}</span>
      </a>
    @endforeach
  </div>

  @if ($daftar->isEmpty())
    <div class="mt-10 panel py-14 px-6 text-center">
      <svg class="mx-auto text-tosca" width="72" height="72" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18a4 4 0 014-4h12l5 5h27a4 4 0 014 4v26a4 4 0 01-4 4H10a4 4 0 01-4-4V18z" opacity=".35"/><circle cx="30" cy="34" r="8"/><path d="M36 40l8 8"/></svg>
      <p class="mt-4 font-bold text-lg">Tidak ada materi yang cocok</p>
      <p class="text-ink/60 text-sm mt-1">Coba kata kunci lain, atau tampilkan semua materi.</p>
      <a href="{{ route('home') }}#materi" class="btn nb mt-5">Reset pencarian</a>
    </div>
  @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-9 mt-9">
      @foreach ($daftar as $m) @include('partials.kartu-materi') @endforeach
    </div>
    <div class="mt-10">{{ $daftar->links('vendor.pagination.numbered') }}</div>
  @endif
</section>

<footer class="max-w-6xl mx-auto px-5 py-10 text-sm text-ink/60 flex flex-wrap justify-between gap-3 border-t border-line">
  <span>Ruang Materi · Sistem Informasi Pengelolaan Materi Pembelajaran</span>
  <span>Dibangun dengan Laravel, PHP, dan MySQL</span>
</footer>

<div class="fixed bottom-4 right-4 z-50">@include('partials.tema-toggle', ['class' => 'shadow-lg !w-10 !h-10'])</div>

<script src="{{ asset('js/hero-penulis.js') }}" defer></script>
</body>
</html>
