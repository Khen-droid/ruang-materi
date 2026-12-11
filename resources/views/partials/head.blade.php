<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Ruang Materi') · Ruang Materi</title>
<script>
// Pasang tema sebelum halaman digambar agar tidak berkedip. Pilihan tersimpan; default mengikuti sistem.
(function () { try { var t = localStorage.getItem('tema'); var d = t ? t === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches; document.documentElement.classList.toggle('dark', d); } catch (e) {} })();
window.ubahTema = function () {
  var d = !document.documentElement.classList.contains('dark');
  document.documentElement.classList.toggle('dark', d);
  try { localStorage.setItem('tema', d ? 'dark' : 'light'); } catch (e) {}
  window.dispatchEvent(new CustomEvent('tema', { detail: d ? 'dark' : 'light' }));
};
// Tekan "d" untuk ganti tema (diabaikan saat mengetik)
document.addEventListener('keydown', function (e) {
  if (e.defaultPrevented || e.repeat || e.metaKey || e.ctrlKey || e.altKey || e.key.toLowerCase() !== 'd') return;
  var t = e.target; if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
  window.ubahTema();
});
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { darkMode: 'class', theme: { extend: {
  colors: {
    ink: 'rgb(var(--ink) / <alpha-value>)', paper: 'rgb(var(--bg) / <alpha-value>)', line: 'rgb(var(--line) / <alpha-value>)',
    card: 'rgb(var(--card) / <alpha-value>)', mark: '#8FA2FF',
    tosca: { DEFAULT: 'rgb(var(--brand) / <alpha-value>)', dark: 'rgb(var(--brand-hover) / <alpha-value>)', soft: 'rgb(var(--brand-soft) / <alpha-value>)' }
  },
  borderColor: { DEFAULT: 'rgb(var(--line))' },
  fontFamily: { display: ['"Plus Jakarta Sans"', 'sans-serif'], sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] }
} } }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
  :root{
    --bg:243 245 250; --card:255 255 255; --ink:31 36 51; --line:228 232 241; --line2:238 241 247;
    --thead:247 248 252; --hover:250 251 254; --btn-border:221 226 238;
    --brand:91 114 242; --brand-hover:69 88 214; --brand-soft:238 241 255; --btn:91 114 242;
    --nb:20 24 40; --ok:20 149 107; --ok-bg:230 248 241; --bad:217 72 59; --bad-bg:253 236 234;
    color-scheme:light;
  }
  html.dark{
    --bg:14 16 24; --card:23 26 36; --ink:236 238 245; --line:44 49 66; --line2:35 39 53;
    --thead:28 32 44; --hover:28 32 45; --btn-border:56 62 84;
    --brand:124 143 255; --brand-hover:158 173 255; --brand-soft:38 45 88; --btn:84 104 232;
    --nb:165 173 205; --ok:52 211 153; --ok-bg:18 52 42; --bad:251 113 133; --bad-bg:62 26 34;
    color-scheme:dark;
  }
  [x-cloak]{display:none!important}
  html{-webkit-text-size-adjust:100%}
  body{font-family:"Plus Jakarta Sans",system-ui,sans-serif;color:rgb(var(--ink));background:rgb(var(--bg));transition:background-color .25s,color .25s}
  html.dark .bg-white{background-color:rgb(var(--card))}
  .bg-aura{background:radial-gradient(520px 260px at 8% -4%,rgba(53,211,176,.22),transparent 70%),radial-gradient(520px 260px at 60% -8%,rgba(245,165,36,.18),transparent 70%),radial-gradient(520px 300px at 100% 0%,rgba(91,114,242,.22),transparent 70%),rgb(var(--bg))}
  html.dark .bg-aura{background:radial-gradient(520px 260px at 8% -4%,rgba(53,211,176,.10),transparent 70%),radial-gradient(520px 260px at 100% 0%,rgba(91,114,242,.20),transparent 70%),rgb(var(--bg))}
  :focus-visible{outline:3px solid rgb(var(--brand) / .5);outline-offset:2px;border-radius:8px}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.55rem 1rem;border-radius:8px;font-weight:600;font-size:.875rem;border:1px solid rgb(var(--btn-border));background:rgb(var(--card));color:rgb(var(--ink));cursor:pointer;transition:background .12s,transform .12s,box-shadow .12s;text-decoration:none;line-height:1.2}
  .btn:hover{background:rgb(var(--hover));box-shadow:0 2px 8px rgba(0,0,0,.08)}.btn:active{transform:translateY(1px)}
  .btn-primary,.btn-mark{background:rgb(var(--btn));border-color:rgb(var(--btn));color:#fff}
  .btn-primary:hover,.btn-mark:hover{background:rgb(var(--brand-hover));border-color:rgb(var(--brand-hover));color:#fff}
  html.dark .btn-primary:hover,html.dark .btn-mark:hover{color:#10131f}
  .btn-danger{border-color:rgb(var(--bad)/.4);color:rgb(var(--bad))}.btn-danger:hover{background:rgb(var(--bad-bg))}
  .btn-sm{padding:.35rem .7rem;font-size:.8rem}
  .btn-icon{padding:.45rem;width:2.1rem;height:2.1rem}
  .inp{width:100%;border:1px solid rgb(var(--btn-border));background:rgb(var(--card));border-radius:8px;padding:.6rem .8rem;font-size:.9rem;color:rgb(var(--ink))}
  .inp::placeholder{color:rgb(var(--ink)/.4)}
  .inp:focus{border-color:rgb(var(--brand));outline:3px solid rgb(var(--brand)/.2)}
  label.lbl{display:block;font-weight:600;font-size:.84rem;margin-bottom:.35rem}
  .err{color:rgb(var(--bad));font-size:.82rem;margin-top:.3rem}
  .badge{display:inline-flex;align-items:center;gap:.35rem;padding:.15rem .55rem;border-radius:6px;font-size:.75rem;font-weight:600;background:rgb(var(--brand-soft));color:rgb(var(--brand))}
  .d-chip{display:inline-flex;align-items:center;gap:.25rem;font-size:.75rem;font-weight:500;font-variant-numeric:tabular-nums;color:rgb(var(--ink)/.55)}
  .d-chip svg{width:.8rem;height:.8rem;flex:none}
  .d-chip.up{color:rgb(var(--ok))}.d-chip.down{color:rgb(var(--bad))}
  .dot{width:.6rem;height:.6rem;border-radius:99px;background:var(--c,rgb(var(--brand)));display:inline-block;flex:none}
  .panel{background:rgb(var(--card));border-radius:12px;box-shadow:0 0 0 1px rgb(var(--ink)/.09);transition:background-color .25s}
  .flash{padding:.75rem 1rem;border-radius:8px;font-size:.875rem;font-weight:500;margin-bottom:1.25rem}
  .flash.ok{background:rgb(var(--ok-bg));color:rgb(var(--ok))}.flash.gagal{background:rgb(var(--bad-bg));color:rgb(var(--bad))}
  /* Kartu map: tab berwarna sesuai mata pelajaran */
  .folder{position:relative;background:rgb(var(--card));border:1px solid rgb(var(--line));border-radius:0 12px 12px 12px;margin-top:16px;box-shadow:0 1px 3px rgba(20,30,80,.06)}
  .folder::before{content:"";position:absolute;top:-15px;left:-1px;width:44%;max-width:9rem;height:16px;background:var(--c,rgb(var(--brand)));border-radius:8px 8px 0 0}
  /* Sampul kartu materi */
  .cover{position:relative;height:6.75rem;display:grid;place-items:center;overflow:hidden;border-radius:0 11px 0 0;color:#fff;
    background:radial-gradient(circle at 88% 12%,rgba(255,255,255,.25),transparent 45%),linear-gradient(135deg,var(--c,#5B72F2),color-mix(in srgb,var(--c,#5B72F2),#000 32%))}
  .cover::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.2) 1.2px,transparent 1.5px);background-size:14px 14px;-webkit-mask-image:linear-gradient(135deg,#000,transparent 70%);mask-image:linear-gradient(135deg,#000,transparent 70%);pointer-events:none}
  .cover-foto::after{display:none}
  .cover-ico{position:relative;z-index:1;display:grid;place-items:center;width:3.4rem;height:3.4rem;border-radius:14px;background:rgba(255,255,255,.2);box-shadow:inset 0 0 0 1px rgba(255,255,255,.32);transition:transform .25s ease}
  .folder:hover .cover-ico{transform:scale(1.1) rotate(-4deg)}
  .cover .tag{position:absolute;z-index:2;top:.55rem;font-size:.66rem;font-weight:700;letter-spacing:.02em;padding:.14rem .5rem;border-radius:6px;background:rgba(0,0,0,.3);color:#fff}
  .tag-baru{background:#35D3B0!important;color:#06382d!important}.tag-pop{background:#F5A524!important;color:#3d2600!important}
  .chip{display:inline-flex;align-items:center;gap:.4rem;padding:.4rem .85rem;border-radius:999px;border:1px solid rgb(var(--btn-border));background:rgb(var(--card));font-size:.84rem;font-weight:600;text-decoration:none;color:rgb(var(--ink));transition:background .15s,border-color .15s}
  .chip:hover{background:rgb(var(--brand-soft))}
  .chip.aktif{background:rgb(var(--btn));border-color:rgb(var(--btn));color:#fff}
  .tbl{width:100%;border-collapse:collapse;font-size:.875rem}
  .tbl th{text-align:left;font-weight:600;font-size:.78rem;color:rgb(var(--ink)/.6);padding:.75rem 1rem;background:rgb(var(--thead));border-bottom:1px solid rgb(var(--line));white-space:nowrap}
  .tbl td{padding:.8rem 1rem;border-bottom:1px solid rgb(var(--line2));vertical-align:middle;transition:background .15s}
  .tbl tbody tr:hover td{background:rgb(var(--hover))}
  .tbl tr:last-child td{border-bottom:0}
  .item{display:flex;align-items:center;gap:.75rem;padding:.55rem .5rem;border-radius:8px;transition:background .15s;text-decoration:none;color:inherit}
  .item:hover{background:rgb(var(--hover))}
  .item .ico{display:grid;place-items:center;width:2rem;height:2rem;border-radius:8px;background:rgb(var(--brand-soft));color:rgb(var(--brand));flex:none}
  .sbtn{display:flex;align-items:center;gap:.7rem;padding:.5rem .65rem;border-radius:8px;font-size:.875rem;font-weight:500;color:rgb(var(--ink)/.72);text-decoration:none;width:100%;transition:background .15s,color .15s;text-align:left;cursor:pointer;background:none;border:0}
  .sbtn:hover{background:rgb(var(--hover));color:rgb(var(--ink))}
  .sbtn.aktif{background:rgb(var(--brand-soft));color:rgb(var(--brand));font-weight:600}
  .sbtn svg{width:1.1rem;height:1.1rem;flex:none}
  /* ---- Animasi ---- */
  @keyframes naik{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
  @keyframes muncul{from{opacity:0}to{opacity:1}}
  @keyframes tumbuh{from{transform:scaleY(0)}to{transform:scaleY(1)}}
  @keyframes melayang{0%,100%{transform:translateX(var(--x,0px)) rotate(var(--r,0deg)) translateY(0)}50%{transform:translateX(var(--x,0px)) rotate(var(--r,0deg)) translateY(-9px)}}
  .anim{animation:naik .55s cubic-bezier(.2,.7,.2,1) backwards;animation-delay:calc(var(--i,0)*70ms)}
  .fade{animation:muncul .8s ease backwards;animation-delay:calc(var(--i,0)*120ms)}
  .tumbuh{transform-origin:bottom;animation:tumbuh .7s cubic-bezier(.2,.7,.2,1) backwards;animation-delay:calc(var(--i,0)*60ms + 250ms)}
  .folder,.panel{transition:transform .2s ease,box-shadow .2s ease,background-color .25s}
  .folder.anim:hover{transform:translateY(-4px);box-shadow:0 16px 30px -14px rgba(31,45,120,.32)}
  /* ---- Sentuhan neobrutalism (katalog siswa): garis tebal, bayangan keras, stiker miring ---- */
  .folder.nb{border:2px solid rgb(var(--nb));box-shadow:4px 4px 0 rgb(var(--nb));transition:transform .15s ease,box-shadow .15s ease}
  .folder.nb::before{top:-17px;left:-2px;height:18px;border:2px solid rgb(var(--nb));border-bottom:0}
  .folder.nb:hover,.folder.nb.anim:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 rgb(var(--nb))}
  .folder.nb .cover{border-bottom:2px solid rgb(var(--nb));border-radius:0 10px 0 0}
  .folder.nb .tag{background:#fff;color:#10131f;border:2px solid rgb(var(--nb));box-shadow:2px 2px 0 rgb(var(--nb));transform:rotate(-3deg);font-weight:800;top:.6rem}
  .folder.nb .tag-baru,.folder.nb .tag-pop{transform:rotate(4deg)}
  .btn.nb{border:2px solid rgb(var(--nb));box-shadow:3px 3px 0 rgb(var(--nb));font-weight:700;transition:transform .1s,box-shadow .1s}
  .btn.nb:hover{transform:translate(-1px,-1px);box-shadow:4px 4px 0 rgb(var(--nb))}
  .btn.nb:active{transform:translate(3px,3px);box-shadow:0 0 0 rgb(var(--nb))}
  .chip.nb{border:2px solid rgb(var(--nb));font-weight:700;box-shadow:2px 2px 0 rgb(var(--nb));transition:transform .1s,box-shadow .1s,background .15s}
  .chip.nb:hover{transform:translate(-1px,-1px);box-shadow:3px 3px 0 rgb(var(--nb))}
  .chip.nb:active{transform:translate(2px,2px);box-shadow:0 0 0 rgb(var(--nb))}
  .inp.nb{border:2px solid rgb(var(--nb));box-shadow:3px 3px 0 rgb(var(--nb))}
  .panel.nb{box-shadow:0 0 0 2px rgb(var(--nb)),4px 4px 0 2px rgb(var(--nb))}
  .stiker{display:inline-block;padding:.15rem .6rem;border:2px solid rgb(var(--nb));background:#FFD84D;color:#10131f;font-weight:800;font-size:.72rem;letter-spacing:.02em;border-radius:6px;transform:rotate(-3deg);box-shadow:2px 2px 0 rgb(var(--nb));white-space:nowrap}
  @media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
</style>
<script>
// Angka menghitung naik (elemen dengan data-hitung)
document.addEventListener('DOMContentLoaded', () => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.querySelectorAll('[data-hitung]').forEach(el => {
    const akhir = parseInt(el.dataset.hitung, 10) || 0, t0 = performance.now(), dur = 900;
    const f = n => n.toLocaleString('id-ID');
    el.textContent = f(0);
    const tick = t => { const k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 3);
      el.textContent = f(Math.round(akhir * e)); if (k < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  });
});
</script>
