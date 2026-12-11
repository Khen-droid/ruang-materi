<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Laporan Materi</title>
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:10.5px;color:#10242B}
  h1{font-size:18px;margin:0 0 2px}
  .sub{color:#4b5f66;margin-bottom:12px}
  .bar{border-bottom:3px solid #5B72F2;padding-bottom:8px;margin-bottom:12px}
  table{width:100%;border-collapse:collapse}
  th{background:#5B72F2;color:#fff;text-align:left;padding:6px 7px;font-size:10px}
  td{padding:5px 7px;border-bottom:1px solid #d3e0dc;vertical-align:top}
  tr:nth-child(even) td{background:#f5f8f7}
  .foot{margin-top:14px;color:#4b5f66}
</style></head>
<body>
  <div class="bar">
    <h1>Laporan Daftar Materi Pembelajaran</h1>
    <div class="sub">
      Mata pelajaran: {{ $mapel ?? 'Semua' }} &nbsp;|&nbsp; Kategori: {{ $kategori ?? 'Semua' }} &nbsp;|&nbsp; Kelas: {{ $kelas ?? 'Semua' }}
    </div>
  </div>
  <table>
    <thead><tr><th width="4%">No</th><th>Judul materi</th><th>Mata pelajaran</th><th>Kategori</th><th width="6%">Kelas</th><th>Guru</th><th width="7%">Tipe</th><th width="8%">Diunduh</th><th width="11%">Tanggal</th></tr></thead>
    <tbody>
    @forelse ($daftar as $i => $m)
      <tr>
        <td>{{ $i + 1 }}</td><td>{{ $m->judul }}</td><td>{{ $m->mapel->nama }}</td><td>{{ $m->kategori->nama }}</td>
        <td>{{ $m->kelas ?: '-' }}</td><td>{{ $m->guru->name }}</td><td>{{ strtoupper($m->file_tipe ?? '-') }}</td>
        <td>{{ $m->jumlah_unduhan }}x</td><td>{{ $m->created_at->format('d/m/Y') }}</td>
      </tr>
    @empty
      <tr><td colspan="9" style="text-align:center;padding:20px">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
  <div class="foot">Total {{ $daftar->count() }} materi · Dicetak oleh {{ $pencetak }} pada {{ now()->translatedFormat('j F Y, H:i') }}</div>
</body></html>
