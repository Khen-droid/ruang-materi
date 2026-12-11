<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="min-h-screen"
      x-data="{ buka:false, kecil: (() => { try { return JSON.parse(localStorage.getItem('sbKecil') || 'false') } catch (e) { return false } })(),
                tips: (() => { try { return localStorage.getItem('tipsTutup') !== '1' } catch (e) { return true } })(), akun:false,
                lipat(){ if (window.innerWidth >= 1024) { this.kecil = !this.kecil; try { localStorage.setItem('sbKecil', JSON.stringify(this.kecil)) } catch (e) {} } else { this.buka = !this.buka } },
                tutupTips(){ this.tips = false; try { localStorage.setItem('tipsTutup', '1') } catch (e) {} } }">

@php
  $u = auth()->user();
  $admin = $u->role === 'admin';
  $ikon = [
    'dash' => 'M3 12l9-9 9 9M5 10v10h14V10',
    'materi' => 'M4 5a2 2 0 012-2h5l2 2h5a2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5z',
    'mapel' => 'M4 19.5A2.5 2.5 0 016.5 17H20V3H6.5A2.5 2.5 0 004 5.5v14zM20 17v4H6.5',
    'kat' => 'M7 7h.01M3 11l8.6 8.6a2 2 0 002.8 0l5.2-5.2a2 2 0 000-2.8L11 3H4a1 1 0 00-1 1v7z',
    'lap' => 'M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5zM14 3v5h5M9 13h6M9 17h6',
  ];
  $grup = [
    'Menu' => [['dashboard', 'Dashboard', 'dash', 'dashboard'], ['materi.index', 'Materi', 'materi', 'materi.*']],
    'Data master' => [['mata-pelajaran.index', 'Mata pelajaran', 'mapel', 'mata-pelajaran.*'], ['kategori.index', 'Kategori', 'kat', 'kategori.*']],
    'Laporan' => [['laporan.index', 'Laporan PDF', 'lap', 'laporan.*']],
  ];
@endphp

<div class="lg:flex lg:gap-3 lg:p-3 min-h-screen">

  {{-- Sidebar mengambang, bisa dilipat jadi ikon --}}
  <aside class="fixed inset-y-0 left-0 z-40 w-64 p-3 transition-all duration-200 lg:sticky lg:top-3 lg:inset-auto lg:z-10 lg:h-[calc(100vh-1.5rem)] lg:p-0 lg:shrink-0 lg:translate-x-0"
         :class="[buka ? 'translate-x-0' : '-translate-x-full', kecil ? 'lg:w-[4.4rem]' : 'lg:w-64']">
    <div class="panel h-full flex flex-col p-2 overflow-hidden">
      <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 h-14 px-2 shrink-0">
        <span class="grid place-items-center w-8 h-8 rounded-lg bg-tosca text-white shrink-0">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        </span>
        <span class="font-semibold tracking-tight whitespace-nowrap" x-show="!kecil || buka" x-cloak>Ruang Materi</span>
      </a>

      <div class="px-1 pb-2 flex items-center gap-2 shrink-0">
        <a href="{{ route('materi.create') }}" class="btn btn-primary btn-sm flex-1 !py-2" title="Tambah materi">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
          <span x-show="!kecil || buka" x-cloak class="whitespace-nowrap">Tambah materi</span>
        </a>
        <a href="{{ route('materi.index') }}" class="btn btn-icon shrink-0" x-show="!kecil || buka" x-cloak aria-label="Cari materi" title="Cari materi">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        </a>
      </div>

      <nav class="flex-1 overflow-y-auto overflow-x-hidden px-1">
        @foreach ($grup as $judulGrup => $item)
          <p class="px-2.5 pt-4 pb-1.5 text-[.7rem] font-medium text-ink/45 whitespace-nowrap" x-show="!kecil || buka" x-cloak>{{ $judulGrup }}</p>
          <div class="space-y-0.5">
            @foreach ($item as [$rute, $label, $ik, $pola])
              <a href="{{ route($rute) }}" @click="buka=false" title="{{ $label }}" class="sbtn {{ request()->routeIs($pola) ? 'aktif' : '' }}" @if(request()->routeIs($pola)) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ikon[$ik] }}"/></svg>
                <span class="whitespace-nowrap" x-show="!kecil || buka" x-cloak>{{ $label }}</span>
              </a>
            @endforeach
          </div>
        @endforeach
      </nav>

      <div class="shrink-0 px-1 pt-2">
        {{-- Kartu info yang bisa ditutup, seperti "latest change" di desain --}}
        <div x-show="tips && (!kecil || buka)" x-cloak class="group relative rounded-lg border border-line px-3.5 pt-3 pb-2.5 mb-2 bg-paper/60">
          <span class="font-mono text-[10px] text-ink/50">TIPS</span>
          <p class="text-xs font-medium mt-0.5">Bagikan tautan beranda</p>
          <p class="text-[11px] text-ink/55 mt-0.5">Siswa bisa mengunduh tanpa login.</p>
          <a href="{{ route('home') }}" class="text-xs font-medium text-tosca hover:underline mt-1 inline-block">Buka beranda</a>
          <button type="button" @click="tutupTips()" class="absolute top-1.5 right-1.5 w-6 h-6 grid place-items-center rounded-full text-ink/50 opacity-0 group-hover:opacity-100 focus:opacity-100 hover:bg-line transition-opacity" aria-label="Tutup tips">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
          </button>
        </div>
        <a href="{{ route('home') }}" class="sbtn !text-ink/55" title="Beranda publik">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
          <span class="whitespace-nowrap" x-show="!kecil || buka" x-cloak>Beranda publik</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="pb-1">@csrf
          <button class="sbtn !text-ink/55" title="Keluar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            <span class="whitespace-nowrap" x-show="!kecil || buka" x-cloak>Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </aside>
  <div x-show="buka" x-cloak @click="buka=false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

  <div class="flex-1 min-w-0 px-4 sm:px-6 lg:px-3 py-4 lg:py-2">
    {{-- Header: pelipat sidebar + breadcrumb, tema, akun --}}
    <header class="flex items-center justify-between gap-2 mb-5 lg:px-1">
      <div class="flex items-center gap-3 min-w-0">
        <button type="button" @click="lipat()" class="btn btn-icon" aria-label="Lipat atau buka sidebar">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/></svg>
        </button>
        <span class="w-px h-4 bg-line"></span>
        <nav aria-label="Posisi halaman" class="flex items-center gap-2 text-sm min-w-0">
          <span class="text-ink/50 hidden sm:inline">Ruang Materi</span><span class="text-ink/30 hidden sm:inline">/</span>
          <span class="font-medium truncate">@yield('judul')</span>
        </nav>
      </div>
      <div class="flex items-center gap-3">
        @include('partials.tema-toggle')
        <span class="w-px h-4 bg-line"></span>
        <div class="relative" @click.outside="akun=false" @keydown.escape="akun=false">
          <button type="button" @click="akun=!akun" class="grid place-items-center w-8 h-8 rounded-full bg-tosca text-white text-sm font-bold" aria-label="Menu akun" :aria-expanded="akun">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</button>
          <div x-show="akun" x-cloak x-transition.opacity class="absolute right-0 mt-2 w-60 panel p-1.5 z-50 shadow-xl">
            <div class="flex items-center gap-2.5 px-2.5 py-2">
              <span class="grid place-items-center w-8 h-8 rounded-full bg-tosca text-white text-sm font-bold shrink-0">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
              <div class="min-w-0 leading-tight"><p class="text-sm font-medium truncate">{{ $u->name }}</p><p class="text-xs text-ink/55 truncate">{{ $u->email }}</p></div>
            </div>
            <p class="px-2.5 pb-1"><span class="badge">{{ $admin ? 'Admin' : 'Guru' }}</span></p>
            <div class="h-px bg-line my-1"></div>
            <a href="{{ route('home') }}" class="sbtn">Beranda publik</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="sbtn">Keluar</button></form>
          </div>
        </div>
      </div>
    </header>

    <main class="anim lg:px-1 max-w-[1250px]">
      <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
        <div>
          <h1 class="text-xl sm:text-2xl font-semibold tracking-tight">@yield('judul')</h1>
          @hasSection('sub')<p class="text-ink/55 text-sm mt-0.5">@yield('sub')</p>@endif
        </div>
        <div class="flex gap-2">@yield('aksi')</div>
      </div>

      @if (session('ok'))<div class="flash ok" role="status">{{ session('ok') }}</div>@endif
      @if (session('gagal'))<div class="flash gagal" role="alert">{{ session('gagal') }}</div>@endif

      @yield('isi')
    </main>
  </div>
</div>
</body>
</html>
