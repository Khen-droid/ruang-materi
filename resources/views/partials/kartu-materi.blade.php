<article class="folder nb flex flex-col anim" style="--c: {{ $m->mapel->warna }}; --i: {{ $loop->index ?? 0 }}">
  <div class="cover {{ $m->gambar_sampul ? 'cover-foto' : '' }}">
    @if ($m->gambar_sampul)
      <img src="{{ $m->gambar_sampul }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
      <span class="absolute inset-0" style="background:linear-gradient(to top,rgba(0,0,0,.4),transparent 55%)"></span>
    @else
      <span class="cover-ico">@include('partials.ikon-mapel', ['ikon' => $m->mapel->ikon, 'class' => 'w-7 h-7'])</span>
    @endif
    @if ($m->file_tipe)<span class="tag" style="left:.6rem">{{ strtoupper($m->file_tipe) }}</span>@endif
    @if ($m->baru)<span class="tag tag-baru" style="right:.6rem">Baru</span>
    @elseif ($m->populer)<span class="tag tag-pop" style="right:.6rem">Populer</span>@endif
  </div>
  <div class="p-4 flex-1">
    <p class="text-xs font-semibold flex items-center gap-2"><span class="dot"></span>{{ $m->mapel->nama }}@if($m->kelas)<span class="text-ink/50 font-medium">· Kelas {{ $m->kelas }}</span>@endif</p>
    <h3 class="text-lg font-bold leading-snug mt-1.5">{{ $m->judul }}</h3>
    <p class="text-sm text-ink/60 mt-1.5 line-clamp-2">{{ $m->deskripsi ?: 'Belum ada deskripsi.' }}</p>
  </div>
  <div class="px-4 py-3 border-t border-line flex items-center justify-between gap-3 text-sm">
    <span class="text-ink/55 min-w-0 truncate text-xs">{{ $m->kategori->nama }} · {{ $m->guru->name }}</span>
    @if($m->file_path)
      <a class="btn btn-sm btn-primary nb shrink-0" href="{{ route('materi.unduh', $m) }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v12m0 0l-5-5m5 5l5-5M5 20h14"/></svg>Unduh
      </a>
    @else
      <span class="badge shrink-0">Belum ada file</span>
    @endif
  </div>
</article>
