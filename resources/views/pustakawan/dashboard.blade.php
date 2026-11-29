<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
<title>batabutu – Dashboard Pustakawan</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>
<body>
<style>
  /* Design tokens: palette and type taken from the Figma screens */
  :root {
    --sidebar: #d8ce85;
    --ink: #3f4a5e;
    --navy: #252a4e;
    --line: #ebe2a4;
    --white: #ffffff;
    --dot: #2b2f7a;
    --band: #5563d6;
    --edge: #3d8bff;
    --cone: #f5b25a;
    --sea: #8fd3c4;
    --font: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
  }

  html, body { background: var(--white); color: var(--ink); }
  body { margin: 0; font-family: var(--font); font-size: 14px; color-scheme: light; }
  *, *::before, *::after { box-sizing: border-box; }
  img, svg { max-width: 100%; }

  .app {
    display: grid;
    grid-template-columns: 1fr;
    min-height: 100vh;
  }

  /* ---------- Sidebar ---------- */
  .sidebar {
    background: var(--sidebar);
    display: flex;
    flex-direction: column;
    padding-left: max(0px, env(safe-area-inset-left, 0px));
  }
  .band {
    height: 43px;
    background-color: var(--band);
    background-image: radial-gradient(circle, var(--dot) 1.6px, transparent 2px);
    background-size: 9px 9px;
    border-right: 3px solid var(--edge);
    border-bottom: 3px solid var(--edge);
    width: 245px;
    max-width: 100%;
  }
  .side-inner {
    padding: 24px 36px 24px;
    display: flex;
    flex-direction: column;
    align-items: stretch;
  }
  .brand {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    margin: 28px 0 0;
    letter-spacing: 0.2px;
  }
  .username {
    text-align: center;
    font-size: 14px;
    font-weight: 500;
    margin-top: 6px;
  }
  .logo-dog { display: block; margin: 26px auto 0; width: 40px; height: 38px; }
  .nav { margin-top: 18px; display: flex; flex-direction: column; }
  .nav a {
    display: flex;
    align-items: center;
    gap: 16px;
    height: 46px;
    padding-left: 0;
    color: var(--white);
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px solid rgba(255,255,255,0.85);
  }
  .nav a:first-child { border-top: 0; }
  .nav a:first-child { border-top: 0; }
  .nav a:nth-child(2) { border-top: 0; }
  .nav a svg { width: 22px; height: 22px; fill: var(--white); flex: none; }
  .nav a:focus-visible { outline: 2px solid var(--white); outline-offset: 2px; }

  /* ---------- Main ---------- */
  .main {
    padding-block: 36px 60px;
    padding-left: max(16px, env(safe-area-inset-left, 0px));
    padding-right: max(16px, env(safe-area-inset-right, 0px));
    min-width: 0;
  }
  .greeting {
    text-align: left;
    font-size: 22px;
    font-weight: 700;
    margin: 4px 0 28px;
    text-wrap: balance;
  }

  .section-head {
    display: flex;
    align-items: center;
    gap: 22px;
    margin: 28px 0 20px;
  }
  .section-head svg { flex: none; }
  .section-title {
    font-size: 21px;
    font-weight: 700;
    margin: 0;
  }

  .stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 36px 24px;
    margin-bottom: 40px;
  }
  .stat { display: flex; flex-direction: column; align-items: center; min-width: 0; }
  .visual {
    width: 100%;
    max-width: 230px;
    aspect-ratio: 230 / 260;
    position: relative;
  }
  .num { margin-top: 18px; font-size: 13px; font-weight: 700; text-align: center; }
  .lbl { margin-top: 4px; font-size: 13px; font-weight: 500; text-align: center; }

  /* ---------- Book covers (placeholders; ganti dengan gambar sampul asli) ---------- */
  .stack { position: absolute; inset: 0; }
  .cover {
    position: absolute;
    border-radius: 2px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.28);
    overflow: hidden;
    background: #efe9d6;
  }
  .cover.back { left: 0; top: 0; width: 76%; height: 92%; }
  .cover.front { left: 34%; top: 11%; width: 64%; height: 89%; }
  .cover .oval {
    position: absolute;
    left: 50%; top: 22%;
    transform: translateX(-50%);
    width: 80%; height: 16%;
    border: 2px solid #b08a3b;
    border-radius: 50%;
    background: #f7e7a6;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    font-family: Georgia, serif;
    font-size: clamp(6px, 1.6vw, 9px);
    line-height: 1.2;
    color: #3a2f1e;
    text-align: center;
  }
  .cover .oval b { font-size: clamp(7px, 1.8vw, 10px); letter-spacing: 0.3px; }
  .cover.austen { background: linear-gradient(180deg, #d9c48e 0%, #b9a06a 45%, #7c6a44 100%); }
  .cover.austen .scene {
    position: absolute; left: 6%; right: 6%; bottom: 6%; height: 62%;
    background: linear-gradient(180deg, #d8c9a4, #6e5b3c);
    opacity: 0.85;
  }
  .cover.poets { background: linear-gradient(180deg, #d6a22a 0%, #b5402d 40%, #7a1f18 100%); }
  .cover.poets .top {
    position: absolute; left: 0; right: 0; top: 0; height: 12%;
    background: #f1c63b;
    font-size: 7px; text-align: center; line-height: 1.7;
    color: var(--navy); font-weight: 700; letter-spacing: 1px;
  }
  .cover.poets .title {
    position: absolute; left: 8%; top: 20%;
    font-size: clamp(18px, 4.5vw, 30px); font-weight: 700; color: #f1c63b; line-height: 0.85;
  }
  .cover.persuasion { background: linear-gradient(180deg, #e7b8a0 0%, #b8715b 55%, #6d3b2e 100%); }
  .cover.trolls { background: linear-gradient(180deg, #f7f2d8 0%, #e5f0c7 100%); }
  .cover.trolls .title {
    position: absolute; left: 10%; top: 12%;
    font-size: clamp(18px, 4.5vw, 26px); font-weight: 700; color: #f2c12e;
    line-height: 0.9; text-shadow: 1px 1px 0 #5d7d2a;
  }

  /* ---------- Member cluster ---------- */
  .members { position: relative; width: 100%; max-width: 200px; aspect-ratio: 1 / 1; }
  .avatar {
    position: absolute;
    border-radius: 50%;
    border: 1.5px solid var(--white);
    box-shadow: 0 0 0 0.5px rgba(0,0,0,0.12);
  }
  .a1 { background: radial-gradient(circle at 50% 35%, #d9c3b0 0 30%, #5a4a40 31%, #3b3a46 100%); }
  .a2 { background: radial-gradient(circle at 50% 40%, #ecd9c4 0 28%, #6d4f54 29%, #2e2a3a 100%); }
  .a3 { background: radial-gradient(circle at 50% 35%, #d7c9b8 0 25%, #4c4a52 26%, #2b2d33 100%); }
  .a4 { background: radial-gradient(circle at 50% 35%, #f1d9c8 0 26%, #8d4a48 27%, #2a2f3f 100%); }
  .a5 { background: radial-gradient(circle at 50% 40%, #e7d2c5 0 24%, #7a6a6a 25%, #373438 100%); }

  /* ---------- Activity ---------- */
  .activity {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 18px 24px;
    margin-top: 8px;
  }
  .activity ul { list-style: none; margin: 0; padding: 0; }
  .activity li {
    position: relative;
    padding-left: 14px;
    font-size: 13.5px;
    line-height: 1.75;
    overflow-wrap: anywhere;
  }
  .activity li::before {
    content: "";
    position: absolute; left: 0; top: 0.95em;
    width: 4px; height: 4px; border-radius: 50%;
    background: var(--ink);
  }
  .activity li b { font-weight: 700; }
  .see-all {
    display: block;
    text-align: right;
    margin-top: 14px;
    font-size: 13px;
    font-weight: 700;
    color: var(--ink);
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  /* ---------- Desktop ---------- */
  @media (min-width: 900px) {
    .app { grid-template-columns: 241px 1fr; }
    .sidebar { position: sticky; top: 0; height: 100vh; }
    .band { width: 241px; }
    .main { padding-block: 40px 60px; padding-inline: 60px; }
    .greeting { text-align: center; font-size: 22px; margin: 36px 0 36px; }
    .stats { grid-template-columns: repeat(3, 1fr); gap: 40px 24px; }
    .visual { max-width: 240px; }
    .activity { margin-left: 40px; margin-right: 0; padding: 20px 26px; }
    .activity-wrap { margin-left: 0; }
    .see-all { margin-right: 0; }
    .side-inner { padding-inline: 36px; }
  }

  /* ---------- Phone: sidebar becomes a top bar ---------- */
  @media (max-width: 899px) {
    .side-inner { padding: 14px 16px 0; }
    .brand, .username, .logo-dog { display: none; }
    .sidebar .band { display: none; }
    .nav { flex-direction: row; overflow-x: auto; margin-top: 0; gap: 4px; }
    .nav a {
      flex: none;
      height: auto;
      padding: 10px 12px;
      border-bottom: 0;
      font-size: 12px;
      white-space: nowrap;
    }
    .nav a svg { display: none; }
    .sidebar { background: var(--sidebar); padding-bottom: 6px; position: relative; }
    .sidebar .band { display: block; width: 100%; height: 14px; border-right: 0; border-bottom: 3px solid var(--edge); }
    .main { padding-block: 22px 40px; }
    .greeting { font-size: 20px; margin-top: 0; }
    .section-head { gap: 14px; }
    .section-title { font-size: 19px; }
    .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 14px; }
    .stat .visual { max-width: 170px; }
    .stat:last-child:nth-child(odd) { grid-column: 1 / -1; }
    .num { font-size: 13px; }
    .lbl { font-size: 12px; }
    .activity li { white-space: normal; }
  }
  @media (max-width: 420px) {
    .stats { grid-template-columns: 1fr; }
    .stat .visual { max-width: 200px; }
  }

  a:focus-visible, .see-all:focus-visible {
    outline: 2px solid var(--navy);
    outline-offset: 3px;
  }
  @media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
        .cover img, .avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .band { background: url("images/Pita.png") left center / auto 100% no-repeat #5563d6 !important; }
        .logo-dog { object-fit: contain; }

        /* Sampul: tanpa kotak bayangan; bayangan halus mengikuti gambar */
        .cover { box-shadow: none !important; background: transparent !important; border-radius: 0 !important; }
        .cover img { filter: drop-shadow(0 3px 5px rgba(0,0,0,0.22)); }

        /* Menu: efek hover/tekan + status aktif */
        html { scroll-behavior: smooth; }
        .nav a { border-radius: 10px; transition: background-color .18s ease, transform .18s ease; cursor: pointer; }
        .nav a:hover { background: rgba(255,255,255,0.22); transform: translateX(4px); }
        .nav a:active { background: rgba(255,255,255,0.35); transform: scale(0.98); }
        .nav a.is-active { background: rgba(255,255,255,0.32); }
        .nav a.is-active::after { content: ""; margin-left: auto; width: 6px; height: 6px; border-radius: 50%; background: #fff; }
        @media (max-width: 899px) {
            .nav a:hover { transform: none; }
            .nav a.is-active::after { display: none; }
        }

        /* Pita: penuh, tanpa border biru */
        .band { border: 0 !important; width: 100% !important; max-width: none !important; }

        /* Hover menu: baris penuh disorot, tanpa geser dan tanpa titik */
        .nav a { border-radius: 0 !important; }
        .nav a:hover { background: rgba(255,255,255,0.25) !important; transform: none !important; }
        .nav a:active { background: rgba(255,255,255,0.35) !important; transform: none !important; }
        .nav a.is-active::after { display: none !important; }
        @media (min-width: 900px) {
            .nav a { margin: 0 -36px; padding: 0 36px; }
        }
        /* Sampul utuh: tampilkan seluruh gambar tanpa dipotong */
        .cover img { object-fit: contain !important; }
        .avatar { background: #d8ce85; }

        /* Adaptif: satu halaman, layout menyesuaikan lebar layar */
        @media (max-width: 899px) {
            .sidebar { position: sticky; top: 0; z-index: 5; height: auto; }
            .brand { display: block !important; text-align: left; font-size: 22px; margin: 12px 0 0; }
            .username, .logo-dog { display: none !important; }
            .side-inner { padding: 10px 16px 0; }
            .nav { margin: 10px -16px 0; padding: 0 16px; overflow-x: auto; scrollbar-width: none; }
            .nav::-webkit-scrollbar { display: none; }
            .nav a { height: auto; padding: 10px 12px; border-bottom: 2px solid transparent; font-size: 12px; background: none !important; transform: none !important; margin: 0; }
            .nav a.is-active { border-bottom-color: #fff; }
            .main { padding: 20px 16px 48px; }
            .greeting { text-align: left; font-size: 20px; margin: 4px 0 18px; }
            .stats { grid-template-columns: 1fr !important; gap: 28px !important; }
            .stat .visual { max-width: 170px; }
            section { scroll-margin-top: 120px; }
        }
        @media (max-width: 899px) and (min-width: 0px) {
            .activity { padding: 14px 16px; }
        }
</style>

<div class="app">

  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <div class="band" aria-hidden="true"></div>
    <div class="side-inner">
      <div class="brand">batabutu</div>
      <div class="username">{{ Auth::user()->name }}</div>

      <img class="logo-dog" src="{{ asset('images/dog.png') }}" alt="" width="40" height="38">

      <nav class="nav" aria-label="Menu utama">
        <a href="#pengaturan">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17l8-8 2 2-8 8zM14 4a4 4 0 0 0-4 5l-6 6 2 2 6-6a4 4 0 0 0 5-4l-2 2-2-2z"/></svg>
          Pengaturan
        </a>
        <a href="#dashboard" aria-current="page">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5c3-1 6-1 10 1v14c-4-2-7-2-10-1zM22 5c-3-1-6-1-10 1v14c4-2 7-2 10-1z"/></svg>
          Dashboard
        </a>
        <a href="#pinjam">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
          Pinjam Buku
        </a>
        <a href="#aktivitas">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="10" r="3" fill="none" stroke="#fff" stroke-width="2"/>
            <path d="M6 20c0-4 3-6 6-6s6 2 6 6" fill="none" stroke="#fff" stroke-width="2"/>
            <circle cx="12" cy="10" r="8" fill="none" stroke="#fff" stroke-width="1.5" stroke-dasharray="2 3"/>
          </svg>
          Aktivitas Terbaru
        </a>
      </nav>
    </div>
  </aside>

  <!-- ===== Main ===== -->
  <main class="main">
    <h1 class="greeting">Halo, {{ Auth::user()->name }}! Periksa buku?</h1>

    <!-- Dashboard -->
    <section id="dashboard" aria-labelledby="h-dashboard">
      <div class="section-head">
        <img src="{{ asset('images/dog.png') }}" alt="" width="62" height="58" class="shrink-0">
        <h2 class="section-title" id="h-dashboard">Dashboard</h2>
      </div>

      <div class="stats">
        <div class="stat">
          <div class="visual">
            <div class="stack">
            <div class="cover back"><img src="{{ $sampul[0] ?? asset('images/book-1.png') }}" alt="Trois petites lumières"></div>
            <div class="cover front"><img src="{{ $sampul[1] ?? asset('images/book-3.png') }}" alt="Sense and Sensibility"></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['buku']) }}</div>
          <div class="lbl">Buku</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="members">
              <div class="avatar a1" style="left:10%;  top:0%;    width:28%; height:28%;"><img src="{{ asset('images/avatar-books.png') }}" alt=""></div>
              <div class="avatar a2" style="left:38.5%;top:14.5%; width:59%; height:59%;"><img src="{{ asset('images/avatar-default.png') }}" alt=""></div>
              <div class="avatar a3" style="left:0%;   top:33%;   width:20%; height:20%;"><img src="{{ asset('images/avatar-cat.png') }}" alt=""></div>
              <div class="avatar a4" style="left:2.5%; top:57.5%; width:43%; height:43%;"><img src="{{ asset('images/avatar-kitchen.png') }}" alt=""></div>
              <div class="avatar a5" style="left:53.5%;top:80.5%; width:20%; height:20%;"><img src="{{ asset('images/avatar-hijab.png') }}" alt=""></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['anggota']) }}</div>
          <div class="lbl">Anggota</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="stack">
            <div class="cover back"><img src="{{ $sampul[2] ?? asset('images/book-7.png') }}" alt="Dead Poets Society"></div>
            <div class="cover front"><img src="{{ $sampul[3] ?? asset('images/book-5.png') }}" alt="Persuasion"></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['dipinjam']) }}</div>
          <div class="lbl">Buku dipinjam</div>
        </div>
      </div>
    </section>

    <!-- Pinjam Buku -->
    <section id="pinjam" aria-labelledby="h-pinjam">
      <div class="section-head">
        <img src="{{ asset('images/doodle-pinjam.png') }}" alt="" width="56" height="84" class="shrink-0">
        <h2 class="section-title" id="h-pinjam">Pinjam Buku</h2>
      </div>

      <div class="stats">
        <div class="stat">
          <div class="visual">
            <div class="stack">
            <div class="cover back"><img src="{{ $sampul[4] ?? asset('images/book-2.png') }}" alt="Wimpy Kid: Dog Days"></div>
            <div class="cover front"><img src="{{ $sampul[5] ?? asset('images/book-4.png') }}" alt="Beautiful Boy"></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['peminjaman_baru']) }}</div>
          <div class="lbl">Peminjaman baru</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="stack">
            <div class="cover back"><img src="{{ $sampul[6] ?? asset('images/book-6.png') }}" alt="Animal Farm"></div>
            <div class="cover front"><img src="{{ $sampul[7] ?? asset('images/book-8.png') }}" alt="Marie Antoinette"></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['antrean']) }}</div>
          <div class="lbl">Anggota berada di antrean</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="stack">
            <div class="cover back"><img src="{{ $sampul[8] ?? asset('images/book-9.png') }}" alt="North and South"></div>
            <div class="cover front"><img src="{{ $sampul[9] ?? asset('images/book-3.png') }}" alt="Sense and Sensibility"></div>
            </div>
          </div>
          <div class="num">{{ number_format($stats['dikembalikan']) }}</div>
          <div class="lbl">Buku dikembalikan</div>
        </div>
      </div>
    </section>

    <!-- Aktivitas -->
    <section id="aktivitas" aria-labelledby="h-aktivitas">
      <div class="section-head">
        <img src="{{ asset('images/cone.png') }}" alt="" width="36" height="106" class="shrink-0">
        <h2 class="section-title" id="h-aktivitas">Aktivitas terbaru</h2>
      </div>

      <div class="activity-wrap">
        <div class="activity">
          <ul>
            <li><b>Emma (emmareg@gmail.com)</b> bergabung.</li>
            <li><b>Howard (howard_not_coward@gmail.com)</b> mengembalikan “Beautiful Boy - David Sheff”</li>
            <li><b>Fred (fredericspider@gmail.com)</b> mengajukan peminjaman “Spider-Man Brand New Day - Zeb We...</li>
            <li><b>Admin007 (gloomygreg@gmail.com)</b> menerima pengajuan peminjaman <b>Tatiana (yves_baby@g...</b></li>
            <li><b>Admin007 (gloomygreg@gmail.com)</b> menerima pengajuan peminjaman <b>Tatiana (yves_baby@g...</b></li>
          </ul>
        </div>
        <a class="see-all" href="#aktivitas">Lihat semua</a>
      </div>
    </section>
  </main>
</div>
<script>
(function () {
  var links = Array.prototype.slice.call(document.querySelectorAll('.nav a[href^="#"]'));
  function setActive(link) {
    links.forEach(function (a) {
      a.classList.remove('is-active');
      a.removeAttribute('aria-current');
    });
    link.classList.add('is-active');
    link.setAttribute('aria-current', 'page');
  }
  links.forEach(function (a) {
    a.addEventListener('click', function (e) {
      var target = document.querySelector(a.getAttribute('href'));
      if (!target) { e.preventDefault(); return; }
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      setActive(a);
    });
  });
  if (links.length) setActive(links[0]);
})();
</script>
</body>
</html>
