<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="min-h-screen grid lg:grid-cols-2 bg-aura">
  <div class="fixed top-4 right-4 z-50">@include('partials.tema-toggle')</div>
  <section class="hidden lg:flex flex-col justify-between bg-tosca text-white p-12 relative overflow-hidden">
    <a href="{{ route('home') }}" class="font-display text-xl font-bold">Ruang Materi</a>
    <div class="relative z-10">
      <h2 class="font-display text-5xl font-extrabold leading-[1.05] tracking-tight max-w-md">Satu tempat untuk semua materi kelasmu.</h2>
      <p class="mt-5 text-white/80 max-w-sm text-lg">Unggah modul, slide, dan lembar kerja. Siswa tinggal mengunduhnya.</p>
    </div>
    <div class="absolute -right-10 bottom-10 w-72 opacity-90" aria-hidden="true">
      <div class="folder" style="--c:#35D3B0;--r:6deg;transform:rotate(var(--r));animation:melayang 6s ease-in-out infinite"><div class="p-5 text-ink"><p class="font-bold">Modul Ajar</p><p class="text-sm text-ink/60">Matematika · VII</p></div></div>
      <div class="folder -mt-2 ml-8" style="--c:#fff;--r:-4deg;transform:rotate(var(--r));animation:melayang 6s ease-in-out infinite;animation-delay:-3s"><div class="p-5 text-ink"><p class="font-bold">Slide Presentasi</p><p class="text-sm text-ink/60">IPA · VIII</p></div></div>
    </div>
    <p class="text-sm text-white/60 relative z-10">Bahasa Pemrograman III · FTIK / PTIK</p>
  </section>

  <section class="flex items-center justify-center p-6 sm:p-12">
    <form method="POST" action="{{ route('login.proses') }}" class="w-full max-w-sm anim" novalidate>
      @csrf
      <h1 class="font-display text-4xl font-bold tracking-tight">Masuk</h1>
      <p class="text-ink/65 mt-1 mb-8">Gunakan akun guru atau admin.</p>

      <div class="mb-4">
        <label class="lbl" for="email">Email</label>
        <input class="inp" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required>
        @error('email')<p class="err" role="alert">{{ $message }}</p>@enderror
      </div>
      <div class="mb-4" x-data="{ lihat:false }">
        <label class="lbl" for="password">Kata sandi</label>
        <div class="relative">
          <input class="inp pr-20" id="password" name="password" :type="lihat ? 'text' : 'password'" autocomplete="current-password" required>
          <button type="button" @click="lihat=!lihat" class="absolute right-2 top-1/2 -translate-y-1/2 text-sm font-semibold text-tosca px-2" x-text="lihat ? 'Sembunyikan' : 'Lihat'">Lihat</button>
        </div>
        @error('password')<p class="err" role="alert">{{ $message }}</p>@enderror
      </div>
      <label class="flex items-center gap-2 text-sm mb-6"><input type="checkbox" name="ingat" class="w-4 h-4 accent-[#5B72F2]"> Ingat saya di perangkat ini</label>
      <button class="btn btn-primary w-full py-3">Masuk</button>

      <p class="mt-8 text-sm text-ink/60 p-3 rounded-lg bg-tosca-soft">Akun contoh: <b>admin@sekolah.test</b> atau <b>guru@sekolah.test</b>, kata sandi <b>password</b>.</p>
      <a href="{{ route('home') }}" class="inline-block mt-6 text-sm font-semibold text-tosca hover:underline">Kembali ke beranda</a>
    </form>
  </section>
</body>
</html>
