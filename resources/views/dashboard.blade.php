@extends('layouts.app')
@section('title', 'Dashboard')
@section('judul', 'Dashboard')
@section('sub', 'Halo, ' . explode(' ', auth()->user()->name)[0] . '. Ringkasan materi dan unduhan Anda.')
@section('aksi')<a href="{{ route('laporan.index') }}" class="btn">Laporan PDF</a><a href="{{ route('materi.create') }}" class="btn btn-primary">Tambah materi</a>@endsection

@section('isi')
@php
  $admin = auth()->user()->role === 'admin';
  $stat = [
    ['Total materi', $total['materi'], $delta['materi'], 'dibanding 7 hari sebelumnya', true],
    ['Total unduhan', $total['unduhan'], $delta['unduhan'], 'dibanding 7 hari sebelumnya', true],
    ['Mata pelajaran', $total['mapel'], false, 'terdaftar di sistem', false],
    ['Pengajar', $total['guru'], false, 'akun admin dan guru', false],
  ];
  $palet = ['#5B72F2', '#3AA8F5', '#35D3B0', '#F5A524', '#F2675A'];
  $aksi = [
    ['Tambah materi', 'Unggah file baru.', route('materi.create'), 'M12 5v14M5 12h14'],
    [$admin ? 'Kelola mata pelajaran' : 'Lihat mata pelajaran', $admin ? 'Tambah, ubah, hapus.' : 'Daftar mapel tersedia.', route('mata-pelajaran.index'), 'M4 19.5A2.5 2.5 0 016.5 17H20V3H6.5A2.5 2.5 0 004 5.5v14zM20 17v4H6.5'],
    ['Buat laporan PDF', 'Unduh daftar materi.', route('laporan.index'), 'M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5zM14 3v5h5M9 13h6M9 17h6'],
    ['Lihat beranda', 'Tampilan untuk siswa.', route('home'), 'M3 12l9-9 9 9M5 10v10h14V10'],
  ];
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

  {{-- Kartu statistik --}}
  @foreach ($stat as $i => [$label, $angka, $d, $hint, $punyaDelta])
    <div class="panel p-4 flex flex-col gap-3 anim" style="--i:{{ $i }}">
      <p class="text-xs text-ink/55">{{ $label }}</p>
      <p data-hitung="{{ $angka }}" class="text-2xl font-semibold tabular-nums tracking-tight">{{ number_format($angka, 0, ',', '.') }}</p>
      <p class="flex items-center gap-1.5 text-xs text-ink/55">
        @if ($punyaDelta)<x-delta :value="$d" />@endif
        <span>{{ $hint }}</span>
      </p>
    </div>
  @endforeach

  {{-- Unduhan: grafik area dengan pilihan periode --}}
  <section class="panel md:col-span-2 lg:col-span-4 flex flex-col anim" style="--i:4" x-data="{ hari: 60 }" x-init="$watch('hari', v => window.setPeriode && window.setPeriode(v))">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between p-4 pb-0">
      <h2 class="font-medium">Unduhan</h2>
      <select x-model.number="hari" class="inp !w-auto !py-1.5 !text-[.8rem] min-w-36" aria-label="Rentang waktu unduhan">
        @foreach ([7, 14, 30, 60, 90] as $h)<option value="{{ $h }}">{{ $h }} hari terakhir</option>@endforeach
      </select>
    </div>
    <div class="p-4"><div class="h-60"><canvas id="cUnduhan" role="img" aria-label="Grafik unduhan per hari"></canvas></div></div>
    <div class="flex items-center justify-between gap-2 border-t border-line px-4 py-2.5 text-xs text-ink/55">
      <p class="flex items-center gap-1.5"><span id="dUnduhan" class="d-chip">-</span><span>dibanding <span x-text="hari"></span> hari sebelumnya.</span></p>
      <a href="{{ route('laporan.index') }}" class="btn btn-sm !border-transparent !bg-transparent !shadow-none !text-ink/55 hover:!bg-paper">Lihat laporan ›</a>
    </div>
  </section>

  {{-- Materi baru 7 hari --}}
  <section class="panel md:col-span-2 flex flex-col anim" style="--i:5">
    <div class="flex items-start justify-between p-4 pb-0">
      <div><h2 class="font-medium">Materi baru</h2><p class="text-xs text-ink/55">7 hari terakhir</p></div>
      <div class="text-right"><p class="font-medium">{{ $materiMinggu }}</p><p class="text-xs text-ink/55">materi ditambahkan</p></div>
    </div>
    <div class="p-4 mt-auto"><div class="h-56"><canvas id="cMateri" role="img" aria-label="Grafik materi baru per hari"></canvas></div></div>
    <div class="border-t border-line px-4 py-2.5 text-xs text-ink/55 flex items-center gap-1.5">
      <x-delta :value="$delta['materi']" /><span>dibanding 7 hari sebelumnya.</span>
    </div>
  </section>

  {{-- Donut kategori --}}
  <section class="panel flex flex-col anim" style="--i:6">
    <div class="p-4 pb-0"><h2 class="font-medium">Materi per kategori</h2><p class="text-xs text-ink/55">Semua materi.</p></div>
    <div class="p-4 my-auto">
      @if ($donut->isEmpty())<p class="text-sm text-ink/55 py-10 text-center">Belum ada materi.</p>
      @else
        <div class="h-52"><canvas id="cKategori" role="img" aria-label="Donut materi per kategori"></canvas></div>
        <ul class="flex flex-wrap gap-x-3 gap-y-1.5 pt-3 text-xs">
          @foreach ($donut as $i => $k)<li class="flex items-center gap-1.5"><span class="dot" style="--c:{{ $palet[$i] }}"></span>{{ $k['nama'] }}</li>@endforeach
        </ul>
      @endif
    </div>
  </section>

  {{-- Aksi cepat --}}
  <section class="panel flex flex-col anim" style="--i:7">
    <div class="p-4 pb-1"><h2 class="font-medium">Aksi cepat</h2><p class="text-xs text-ink/55">Pintasan ke halaman penting.</p></div>
    <div class="p-2">
      @foreach ($aksi as [$t, $desk, $href, $ik])
        <a href="{{ $href }}" class="item">
          <span class="ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ik }}"/></svg></span>
          <span class="min-w-0 flex-1"><span class="block text-sm font-medium truncate">{{ $t }}</span><span class="block text-xs text-ink/55 truncate">{{ $desk }}</span></span>
          <svg class="text-ink/40 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
        </a>
      @endforeach
    </div>
  </section>

  {{-- Daftar --}}
  <section class="panel md:col-span-1 lg:col-span-2 flex flex-col anim" style="--i:8">
    <div class="flex items-center justify-between p-4 pb-1"><h2 class="font-medium">Baru ditambahkan</h2><a href="{{ route('materi.index') }}" class="text-xs font-medium text-tosca hover:underline">Lihat semua ›</a></div>
    <div class="p-2">
      @forelse ($terbaru as $m)
        <a href="{{ route('materi.show', $m) }}" class="item" style="--c:{{ $m->mapel->warna }}">
          <span class="dot"></span>
          <span class="min-w-0 flex-1"><span class="block text-sm font-medium truncate">{{ $m->judul }}</span><span class="block text-xs text-ink/55 truncate">{{ $m->mapel->nama }} · {{ $m->guru->name }}</span></span>
          <span class="text-xs text-ink/50 whitespace-nowrap">{{ $m->created_at->diffForHumans() }}</span>
        </a>
      @empty<p class="text-sm text-ink/55 p-4">Belum ada materi.</p>@endforelse
    </div>
  </section>

  <section class="panel md:col-span-1 lg:col-span-2 flex flex-col anim" style="--i:9">
    <div class="p-4 pb-1"><h2 class="font-medium">Paling banyak diunduh</h2></div>
    <div class="p-2">
      @forelse ($populer as $m)
        <a href="{{ route('materi.show', $m) }}" class="item" style="--c:{{ $m->mapel->warna }}">
          <span class="dot"></span>
          <span class="min-w-0 flex-1"><span class="block text-sm font-medium truncate">{{ $m->judul }}</span><span class="block text-xs text-ink/55 truncate">{{ $m->mapel->nama }}</span></span>
          <span class="badge">{{ $m->jumlah_unduhan }}x</span>
        </a>
      @empty<p class="text-sm text-ink/55 p-4">Belum ada unduhan. Bagikan tautan beranda ke siswa.</p>@endforelse
    </div>
  </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(() => {
  const SERI = @json($seriUnduhan), MATERI = @json($seriMateri), DONUT = @json($donut), PALET = @json($palet);
  let hari = 60, charts = [];
  const v = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim().replace(/\s+/g, ',');
  const rgb = (n, a = 1) => `rgba(${v(n)},${a})`;
  const tgl = (t, o) => new Date(t + 'T00:00:00').toLocaleDateString('id-ID', o);
  const jumlah = a => a.reduce((s, x) => s + x.n, 0);

  function dasar() {
    Chart.defaults.font.family = '"Plus Jakarta Sans", sans-serif';
    Chart.defaults.color = rgb('--ink', .55);
    Chart.defaults.animation.duration = 900;
    Chart.defaults.animation.easing = 'easeOutQuart';
    Chart.defaults.plugins.tooltip.backgroundColor = rgb('--card');
    Chart.defaults.plugins.tooltip.titleColor = rgb('--ink');
    Chart.defaults.plugins.tooltip.bodyColor = rgb('--ink');
    Chart.defaults.plugins.tooltip.borderColor = rgb('--ink', .15);
    Chart.defaults.plugins.tooltip.borderWidth = 1;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    Chart.defaults.plugins.tooltip.boxPadding = 4;
  }

  const gradien = () => ctx => {
    const { chart } = ctx, a = chart.chartArea; if (!a) return 'transparent';
    const g = chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
    g.addColorStop(0, rgb('--brand', .30)); g.addColorStop(1, rgb('--brand', 0)); return g;
  };
  const sumbuX = (batas) => ({ grid: { color: rgb('--ink', .1), borderDash: [3, 3], drawTicks: false }, border: { display: false }, ticks: { maxTicksLimit: batas, maxRotation: 0, padding: 8 } });
  const sumbuY = { display: false, beginAtZero: true };
  const jarak = { padding: { top: 8, bottom: 6, left: 4, right: 4 } };

  function perbarui() {
    const akhir = SERI.slice(-hari), awal = SERI.slice(-hari * 2, -hari);
    const a = jumlah(akhir), b = jumlah(awal), el = document.getElementById('dUnduhan');
    let teks = '-', kelas = 'flat', ikon = 'M5 12h14';
    if (b > 0) { const p = Math.round((a - b) / b * 100); kelas = p > 0 ? 'up' : p < 0 ? 'down' : 'flat'; teks = (p > 0 ? '+' : '') + p + '%'; ikon = p > 0 ? 'M3 17l6-6 4 4 8-8M14 7h7v7' : p < 0 ? 'M3 7l6 6 4-4 8 8M14 17h7v-7' : ikon; }
    else if (a > 0) { kelas = 'up'; teks = '+100%'; ikon = 'M3 17l6-6 4 4 8-8M14 7h7v7'; }
    el.className = 'd-chip ' + kelas;
    el.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="' + ikon + '"/></svg>' + teks;
  }

  function bangun() {
    charts.forEach(c => c.destroy()); charts = []; dasar();
    const akhir = SERI.slice(-hari);
    charts.push(window.cU = new Chart(document.getElementById('cUnduhan'), {
      type: 'line',
      data: { labels: akhir.map(x => x.t), datasets: [{ label: 'Unduhan', data: akhir.map(x => x.n), borderColor: rgb('--brand'), backgroundColor: gradien(), fill: true, cubicInterpolationMode: 'monotone', clip: false, borderWidth: 2, pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: rgb('--brand') }] },
      options: { maintainAspectRatio: false, layout: jarak, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false }, tooltip: { callbacks: { title: i => tgl(i[0].label, { day: 'numeric', month: 'long', year: 'numeric' }) } } },
        scales: { x: { ...sumbuX(hari <= 14 ? 14 : 8), ticks: { maxTicksLimit: hari <= 14 ? 14 : 8, maxRotation: 0, padding: 8, callback(val) { return tgl(this.getLabelForValue(val), { day: 'numeric', month: 'short' }); } } }, y: sumbuY } }
    }));
    charts.push(new Chart(document.getElementById('cMateri'), {
      type: 'line',
      data: { labels: MATERI.map(x => x.t), datasets: [{ label: 'Materi baru', data: MATERI.map(x => x.n), borderColor: rgb('--brand'), borderWidth: 2.5, cubicInterpolationMode: 'monotone', clip: false, pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: rgb('--brand') }] },
      options: { maintainAspectRatio: false, layout: jarak, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false }, tooltip: { callbacks: { title: i => tgl(i[0].label, { weekday: 'long', day: 'numeric', month: 'long' }) } } },
        scales: { x: { ...sumbuX(7), ticks: { padding: 8, callback(val) { return tgl(this.getLabelForValue(val), { weekday: 'short' }); } } }, y: { ...sumbuY, suggestedMax: 3 } } }
    }));
    const dn = document.getElementById('cKategori');
    if (dn) charts.push(new Chart(dn, {
      type: 'doughnut',
      data: { labels: DONUT.map(x => x.nama), datasets: [{ data: DONUT.map(x => x.n), backgroundColor: PALET, borderColor: rgb('--card'), borderWidth: 4, borderRadius: 4 }] },
      options: { maintainAspectRatio: false, cutout: '48%', plugins: { legend: { display: false } } },
      plugins: [{ id: 'persen', afterDatasetsDraw(c) {
        const ds = c.data.datasets[0], tot = ds.data.reduce((s, x) => s + x, 0), ctx = c.ctx;
        c.getDatasetMeta(0).data.forEach((arc, i) => { if (!tot || ds.data[i] / tot < .06) return;
          const p = arc.tooltipPosition(); ctx.save(); ctx.fillStyle = '#fff'; ctx.font = '600 12px "Plus Jakarta Sans"'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
          ctx.fillText(Math.round(ds.data[i] / tot * 100) + '%', p.x, p.y); ctx.restore(); }); } }]
    }));
    perbarui();
  }

  window.setPeriode = h => { hari = h; bangun(); };
  window.addEventListener('tema', bangun); // warna grafik ikut tema
  bangun();
})();
</script>
@endsection
