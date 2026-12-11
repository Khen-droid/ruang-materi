@if ($paginator->hasPages())
<nav class="flex flex-wrap items-center justify-end gap-1 text-sm font-medium" role="navigation" aria-label="Halaman">
  @if ($paginator->onFirstPage())
    <span class="px-3 py-1.5 rounded-lg border border-line bg-white text-ink/35">‹ Sebelumnya</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded-lg border border-line bg-white hover:bg-tosca-soft">‹ Sebelumnya</a>
  @endif

  @foreach ($elements as $element)
    @if (is_string($element))
      <span class="px-2 text-ink/40">{{ $element }}</span>
    @endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span aria-current="page" class="w-8 h-8 grid place-items-center rounded-full bg-tosca text-white font-semibold">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="w-8 h-8 grid place-items-center rounded-full hover:bg-tosca-soft" aria-label="Halaman {{ $page }}">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach

  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded-lg border border-line bg-white hover:bg-tosca-soft">Berikutnya ›</a>
  @else
    <span class="px-3 py-1.5 rounded-lg border border-line bg-white text-ink/35">Berikutnya ›</span>
  @endif
</nav>
@endif
