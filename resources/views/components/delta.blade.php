@props(['value' => null])
@php
  $v = $value;
  $kelas = $v === null ? 'flat' : ($v > 0 ? 'up' : ($v < 0 ? 'down' : 'flat'));
  $ikon = $v === null || $v == 0 ? 'M5 12h14' : ($v > 0 ? 'M3 17l6-6 4 4 8-8M14 7h7v7' : 'M3 7l6 6 4-4 8 8M14 17h7v-7');
@endphp
<span {{ $attributes->merge(['class' => 'd-chip ' . $kelas]) }}>
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
  {{ $v === null ? '-' : (($v > 0 ? '+' : '') . number_format($v, abs($v) < 10 && $v != (int) $v ? 1 : 0, ',', '.') . '%') }}
</span>
