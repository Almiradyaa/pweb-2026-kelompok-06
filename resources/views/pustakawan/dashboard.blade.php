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
<style>
  :root {
    --sidebar: #d8ce85;
    --ink: #3f4a5e;
    --navy: #252a4e;
    --line: #ebe2a4;
    --white: #ffffff;
    --dot: #2b2f7a;
    --band: #5563d6;
    --font: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
  }

  html, body { background: var(--white); color: var(--ink); }
  body { margin: 0; font-family: var(--font); font-size: 14px; color-scheme: light; }
  *, *::before, *::after { box-sizing: border-box; }
  img, svg { max-width: 100%; }
  html { scroll-behavior: smooth; }

  .app { display: grid; grid-template-columns: 1fr; min-height: 100vh; }

  /* ---------- Sidebar ---------- */
  .sidebar {
    background: var(--sidebar);
    display: flex;
    flex-direction: column;
  }
  .band {
    display: block;
    width: 100%;
    height: 43px;
    border: 0;
    background: url("{{ asset('images/Pita.png') }}") left center / auto 100% no-repeat var(--band);
  }
  .side-inner { padding: 24px 36px; display: flex; flex-direction: column; }
  .brand { text-align: center; font-size: 28px; font-weight: 700; margin: 28px 0 0; }
  .username { text-align: center; font-size: 14px; font-weight: 500; margin-top: 6px; }
  .logo-dog { display: block; margin: 26px auto 0; width: 40px; height: 38px; }

  .nav { margin-top: 18px; display: flex; flex-direction: column; }
  .nav a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 0.45rem;
    color: #FFFFFF;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 0.5rem;
    transition: color 0.15s ease, background-color 0.15s ease;
  }
  .nav a:last-child { border-bottom: none; }
  .nav a svg { width: 1.15rem; height: 1.15rem; flex-shrink: 0; fill: currentColor; }
  .nav a:hover, .nav a:focus-visible {
    color: #FFFFFF;
    background-color: rgba(255, 255, 255, 0.28);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }
  .nav a:active, .nav a.is-active {
    color: #2563EB;
    background-color: rgba(255, 255, 255, 0.34);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }
  .nav a:focus-visible { outline: 2px solid var(--white); outline-offset: 2px; }

  .logout { margin-top: auto; padding-top: 24px; }
  .logout button {
    background: none; border: 0; padding: 0; cursor: pointer;
    font: inherit; font-size: 14px; font-weight: 600; color: var(--navy);
    text-decoration: underline; text-underline-offset: 4px;
  }

  /* ---------- Main ---------- */
  .main {
    min-width: 0;
    padding-block: 36px 60px;
    padding-left: max(24px, env(safe-area-inset-left, 0px));
    padding-right: max(24px, env(safe-area-inset-right, 0px));
  }
  .greeting { text-align: left; font-size: 22px; font-weight: 700; margin: 4px 0 28px; text-wrap: balance; }

  .section-head { display: flex; align-items: center; gap: 22px; margin: 28px 0 20px; }
  .section-head img { flex: none; }
  .section-title { font-size: 21px; font-weight: 700; margin: 0; }

  .stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 36px 24px;
    margin-bottom: 40px;
  }
  .stat { display: flex; flex-direction: column; align-items: center; min-width: 0; }
  .visual { width: 100%; max-width: 230px; aspect-ratio: 230 / 260; position: relative; }
  .num { margin-top: 18px; font-size: 13px; font-weight: 700; text-align: center; }
  .lbl { margin-top: 4px; font-size: 13px; font-weight: 500; text-align: center; }

  /* Sampul: gambar utuh tanpa kotak, dengan bayangan halus */
  .cover { position: absolute; background: transparent; }
  .cover img { width: 100%; height: 100%; object-fit: contain; display: block; filter: drop-shadow(0 3px 5px rgba(0,0,0,0.22)); }
  .cover.back { left: 0; top: 0; width: 76%; height: 92%; }
  .cover.front { left: 34%; top: 11%; width: 64%; height: 89%; }

  /* Anggota */
  .members { position: relative; width: 100%; max-width: 200px; aspect-ratio: 1 / 1; }
  .avatar { position: absolute; border-radius: 50%; border: 1.5px solid var(--white); box-shadow: 0 0 0 0.5px rgba(0,0,0,0.12); background: var(--sidebar); overflow: hidden; }
  .avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }

  /* Aktivitas */
  .activity-wrap { border: 1px solid var(--line); border-radius: 12px; padding: 20px 24px; }
  .activity { list-style: none; margin: 0; padding: 0; font-size: 13.5px; line-height: 1.9; }
  .activity li { position: relative; padding-left: 18px; overflow-wrap: anywhere; }
  .activity li::before {
    content: ""; position: absolute; left: 0; top: 0.62em;
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--c);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 22%, transparent);
  }
  .activity li b { color: #364152; font-weight: 600; }
  .see-all { display: block; text-align: right; margin-top: 14px; font-size: 13px; font-weight: 700; color: var(--ink); text-decoration: underline; text-underline-offset: 4px; }

  /* ---------- Layout adaptif ---------- */
  @media (min-width: 900px) {
    .app { grid-template-columns: 241px 1fr; }
    .sidebar { position: sticky; top: 0; height: 100vh; }
    .main { padding-left: 60px; padding-right: 60px; padding-top: 40px; }
    .stat .visual { max-width: 230px; }
  }
  @media (max-width: 899px) {
    .sidebar { position: sticky; top: 0; z-index: 5; }
    .side-inner { padding: 10px 24px 0; }
    .brand { display: block; text-align: left; font-size: 22px; margin: 12px 0 0; }
    .username, .logo-dog, .logout { display: none; }
    .nav { margin: 10px -24px 0; padding: 0 24px; flex-direction: row; overflow-x: auto; scrollbar-width: none; gap: 2px; }
    .nav::-webkit-scrollbar { display: none; }
    .nav a { flex: none; padding: 0.7rem 0.9rem; border-bottom: none; font-size: 12px; white-space: nowrap; }
    .nav a svg { display: none; }
    .main { padding-top: 20px; padding-bottom: 48px; }
    .greeting { font-size: 19px; margin: 4px 0 18px; word-break: break-word; }
    .stats { grid-template-columns: 1fr; gap: 28px; }
    .stat .visual { max-width: 170px; }
    .members { max-width: 170px; }
    section { scroll-margin-top: 120px; }
    .activity-wrap { padding: 14px 16px; }
  }
  @media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
</style>
</head>
<body>
@php
    // Sampul: 10 sampul terbaru dari controller, dua per tumpukan.
    // Jika belum ada sampul di database, pakai gambar contoh.
    $sampulAt = fn (int $i) => $sampul[$i] ?? asset('images/book-' . ($i + 1) . '.png');
    $avatar = asset('images/avatar-default.png');

    // Contoh aktivitas, sampai ada tabel log aktivitas.
    $aktivitas = [
        ['warna' => '#9F9E50', 'user' => 'Emma (emmareg@gmail.com)', 'teks' => 'bergabung.'],
        ['warna' => '#926735', 'user' => 'Howard (howard_not_coward@gmail.com)', 'teks' => 'mengembalikan “Beautiful Boy - David Sheff”.'],
        ['warna' => '#B35157', 'user' => 'Fred (fredericspider@gmail.com)', 'teks' => 'mengantre “Spider-Man Brand New Day - Zeb Wells”.'],
        ['warna' => '#926735', 'user' => 'Sugar_Plum1946 (sugarplum46@yuletide.id)', 'teks' => 'mengembalikan “Sense and Sensibility - Jane Austen”.'],
        ['warna' => '#445363', 'user' => 'Frosty_Lantern42 (lanternfrost@snowmail.id)', 'teks' => 'meminjam “Persuasion - Jane Austen”.'],
    ];
@endphp

<div class="app">

  <aside class="sidebar">
    <div class="band" aria-hidden="true"></div>
    <div class="side-inner">
      <div class="brand">batabutu</div>
      <div class="username">{{ Auth::user()->name }}</div>

      <img class="logo-dog" src="{{ asset('images/dog.png') }}" alt="" width="40" height="38">

      <nav class="nav" aria-label="Menu pustakawan">
        <a href="{{ route('profile.edit') }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
          Pengaturan
        </a>
        <a href="{{ route('pustakawan.dashboard') }}" class="is-active" aria-current="page">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z"/></svg>
          Dashboard
        </a>
        <a href="#pinjam">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd"/></svg>
          Pinjam Buku
        </a>
        <a href="#aktivitas">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
          Aktivitas Terbaru
        </a>
      </nav>

      <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    </div>
  </aside>

  <main class="main">
    <h1 class="greeting">Halo, {{ Auth::user()->name }}! Periksa buku?</h1>

    {{-- Dashboard --}}
    <section id="dashboard" aria-labelledby="h-dashboard">
      <div class="section-head">
        <img src="{{ asset('images/dog.png') }}" alt="" width="62" height="58">
        <h2 class="section-title" id="h-dashboard">Dashboard</h2>
      </div>

      <div class="stats">
        <div class="stat">
          <div class="visual">
            <div class="cover back"><img src="{{ $sampulAt(0) }}" alt=""></div>
            <div class="cover front"><img src="{{ $sampulAt(1) }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['buku']) }}</div>
          <div class="lbl">Buku</div>
        </div>

        <div class="stat">
          <div class="visual members">
            <div class="avatar" style="left:10%; top:0%; width:28%; height:28%;"><img src="{{ asset('images/avatar-books.png') }}" alt=""></div>
            <div class="avatar" style="left:38.5%; top:14.5%; width:59%; height:59%;"><img src="{{ $avatar }}" alt=""></div>
            <div class="avatar" style="left:0%; top:33%; width:20%; height:20%;"><img src="{{ asset('images/avatar-cat.png') }}" alt=""></div>
            <div class="avatar" style="left:2.5%; top:57.5%; width:43%; height:43%;"><img src="{{ asset('images/avatar-kitchen.png') }}" alt=""></div>
            <div class="avatar" style="left:53.5%; top:80.5%; width:20%; height:20%;"><img src="{{ asset('images/avatar-hijab.png') }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['anggota']) }}</div>
          <div class="lbl">Anggota</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="cover back"><img src="{{ $sampulAt(2) }}" alt=""></div>
            <div class="cover front"><img src="{{ $sampulAt(3) }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['dipinjam']) }}</div>
          <div class="lbl">Buku dipinjam</div>
        </div>
      </div>
    </section>

    {{-- Pinjam Buku --}}
    <section id="pinjam" aria-labelledby="h-pinjam">
      <div class="section-head">
        <img src="{{ asset('images/doodle-pinjam.png') }}" alt="" width="56" height="84">
        <h2 class="section-title" id="h-pinjam">Pinjam Buku</h2>
      </div>

      <div class="stats">
        <div class="stat">
          <div class="visual">
            <div class="cover back"><img src="{{ $sampulAt(4) }}" alt=""></div>
            <div class="cover front"><img src="{{ $sampulAt(5) }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['peminjaman_baru']) }}</div>
          <div class="lbl">Peminjaman baru</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="cover back"><img src="{{ $sampulAt(6) }}" alt=""></div>
            <div class="cover front"><img src="{{ $sampulAt(7) }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['antrean']) }}</div>
          <div class="lbl">Anggota berada di antrean</div>
        </div>

        <div class="stat">
          <div class="visual">
            <div class="cover back"><img src="{{ $sampulAt(8) }}" alt=""></div>
            <div class="cover front"><img src="{{ $sampulAt(9) }}" alt=""></div>
          </div>
          <div class="num">{{ number_format($stats['dikembalikan']) }}</div>
          <div class="lbl">Buku dikembalikan</div>
        </div>
      </div>
    </section>

    {{-- Aktivitas terbaru --}}
    <section id="aktivitas" aria-labelledby="h-aktivitas">
      <div class="section-head">
        <img src="{{ asset('images/cone.png') }}" alt="" width="36" height="106">
        <h2 class="section-title" id="h-aktivitas">Aktivitas terbaru</h2>
      </div>

      <div class="activity-wrap">
        <ul class="activity">
          @forelse ($aktivitas as $item)
            <li style="--c: {{ $item['warna'] }}"><b>{{ $item['user'] }}</b> {{ $item['teks'] }}</li>
          @empty
            <li>Belum ada aktivitas.</li>
          @endforelse
        </ul>
      </div>
      <a href="#aktivitas" class="see-all">Lihat semua</a>
    </section>
  </main>
</div>
</body>
</html>
