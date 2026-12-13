<?php
/**
 * Jaringan Cerdas Multimedia — Portal Praktikum & Ruang Kerja
 */

$modules = [
    [
        'id'       => 'latihan1',
        'num'      => '01',
        'title'    => 'Media Vault & Galeri',
        'subtitle' => 'Unggah & Penyimpanan Media',
        'desc'     => 'Pengelolaan unggah berkas media dan tampilan galeri berbasis PHP dan MySQL.',
        'path'     => 'latihan1/index.php',
        'category' => 'php',
        'stack'    => 'PHP · MySQL',
        'env'      => 'Dinamis',
        'visual'   => 'vault',
        'extras'   => []
    ],
    [
        'id'       => 'latihan2',
        'num'      => '02',
        'title'    => 'Network Scanner & AI Quiz',
        'subtitle' => 'Pemeriksaan Jaringan & Kuis Interaktif',
        'desc'     => 'Pengecekan konektivitas jaringan dan informasi perangkat melalui PHP, disertai halaman Random AI Quiz.',
        'path'     => 'latihan2/index.php',
        'category' => 'network',
        'stack'    => 'PHP · HTML5',
        'env'      => 'Jaringan',
        'visual'   => 'radar',
        'extras'   => [
            ['label' => 'Random AI Quiz', 'path' => 'latihan2/latihan.html']
        ]
    ],
    [
        'id'       => 'latihan3',
        'num'      => '03',
        'title'    => 'Server Spec & Latency',
        'subtitle' => 'Pengukuran Waktu Respons Host',
        'desc'     => 'Pengujian latensi jaringan dalam milidetik (ms), status paket, dan pembacaan spesifikasi dasar host tujuan.',
        'path'     => 'latihan3/index.php',
        'category' => 'network',
        'stack'    => 'PHP · Network',
        'env'      => 'Jaringan',
        'visual'   => 'radar',
        'extras'   => []
    ],
    [
        'id'       => 'latihan4',
        'num'      => '04',
        'title'    => 'Text-to-Speech Studio',
        'subtitle' => 'Sintesis Teks Menjadi Suara',
        'desc'     => 'Konversi input teks menjadi audio narasi secara langsung menggunakan PHP dan layanan sintesis suara.',
        'path'     => 'latihan4/index.php',
        'category' => 'php',
        'stack'    => 'PHP · Audio',
        'env'      => 'Dinamis',
        'visual'   => 'wave',
        'extras'   => []
    ],
    [
        'id'       => 'latihan5',
        'num'      => '05',
        'title'    => 'Game AI Vision',
        'subtitle' => 'Deteksi Objek Berbasis Kamera',
        'desc'     => 'Pengenalan objek secara real-time di sisi klien menggunakan model jaringan saraf pada browser.',
        'path'     => 'latihan5/index.php',
        'category' => 'network',
        'stack'    => 'PHP · AI Vision',
        'env'      => 'Visi Komputer',
        'visual'   => 'vision',
        'extras'   => []
    ],
    [
        'id'       => 'latihan6',
        'num'      => '06',
        'title'    => 'Permainan Catur Web',
        'subtitle' => 'Papan Catur & Validasi Langkah',
        'desc'     => 'Simulasi permainan catur dua pemain berbasis JavaScript dengan aturan pergerakan bidak lengkap.',
        'path'     => 'latihan6/catur.html',
        'category' => 'game',
        'stack'    => 'HTML5 · JS',
        'env'      => 'Interaktif',
        'visual'   => 'matrix',
        'extras'   => []
    ],
    [
        'id'       => 'latihan7',
        'num'      => '07',
        'title'    => 'Pemutar Audio WebAMP',
        'subtitle' => 'Antarmuka Pemutar Musik Lokal',
        'desc'     => 'Pemutar audio bergaya klasik lengkap dengan kontrol pemutaran dan daftar lagu.',
        'path'     => 'latihan7/WebAMP.html',
        'category' => 'game',
        'stack'    => 'HTML5 · Audio',
        'env'      => 'Audio',
        'visual'   => 'wave',
        'extras'   => []
    ],
    [
        'id'       => 'latihan8',
        'num'      => '08',
        'title'    => 'Snake Canvas',
        'subtitle' => 'Permainan Arcade HTML5 Canvas',
        'desc'     => 'Permainan klasik Snake yang dirender menggunakan HTML5 Canvas dengan kontrol arah keyboard.',
        'path'     => 'latihan8/index.html',
        'category' => 'game',
        'stack'    => 'HTML5 · Canvas',
        'env'      => 'Interaktif',
        'visual'   => 'matrix',
        'extras'   => []
    ],
    [
        'id'       => 'latihan9',
        'num'      => '09',
        'title'    => 'TTS Geografi 25×25',
        'subtitle' => 'Teka-Teki Silang Interaktif',
        'desc'     => 'Papan Teka-Teki Silang berukuran 25×25 dengan daftar pertanyaan seputar geografi dunia.',
        'path'     => 'latihan9/tts.html',
        'category' => 'game',
        'stack'    => 'HTML5 · Grid',
        'env'      => 'Interaktif',
        'visual'   => 'matrix',
        'extras'   => []
    ],
    [
        'id'       => 'latihan10',
        'num'      => '10',
        'title'    => 'Tetris Klasik',
        'subtitle' => 'Permainan Susun Balok',
        'desc'     => 'Permainan susun balok Tetris dengan rotasi bidak, perhitungan skor, dan kontrol keyboard.',
        'path'     => 'latihan10/tetris.html',
        'category' => 'game',
        'stack'    => 'HTML5 · Arcade',
        'env'      => 'Interaktif',
        'visual'   => 'matrix',
        'extras'   => []
    ],
    [
        'id'       => 'latihan11',
        'num'      => '11',
        'title'    => 'Arsip File Multimedia (CRUD)',
        'subtitle' => 'Tambah, Ubah & Hapus Data Media',
        'desc'     => 'Sistem pengelolaan data multimedia lengkap mencakup tampilan daftar, unggah, sunting, dan hapus data.',
        'path'     => 'latihan11/list.php',
        'category' => 'php',
        'stack'    => 'PHP · MySQL',
        'env'      => 'Dinamis',
        'visual'   => 'vault',
        'extras'   => [
            ['label' => '+ Upload Baru', 'path' => 'latihan11/upload.php']
        ]
    ]
];

$requestedId = isset($_GET['m']) ? trim($_GET['m']) : '';
$requestedPath = isset($_GET['p']) ? trim($_GET['p']) : '';
$activeIndex = -1;

foreach ($modules as $idx => $mod) {
    if ($mod['id'] === $requestedId) {
        $activeIndex = $idx;
        break;
    }
}

$isWorkspace = ($activeIndex !== -1);
$activeModule = $isWorkspace ? $modules[$activeIndex] : null;
$initialIframeSrc = '';

if ($isWorkspace) {
    $allowedPaths = [$activeModule['path']];
    foreach ($activeModule['extras'] as $ex) {
        $allowedPaths[] = $ex['path'];
    }
    $initialIframeSrc = in_array($requestedPath, $allowedPaths, true) ? $requestedPath : $activeModule['path'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaringan Cerdas Multimedia — Raafi Rasyid Averoes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="apple-touch-icon" href="/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@1,6..72,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #C9F46B;
            --secondary: #000000;
            --accent: #A7FFD0;
            --background: #03110E;
            --surface: #F6F0DD;
            --text-primary: #FFFFFF;
            --text-secondary: #A1A1AA;
            --border: #27272A;

            --radius-card: 16px;
            --radius-control: 10px;
            --radius-pill: 9999px;

            --font-display: 'Bricolage Grotesque', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-sans: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-serif: 'Newsreader', Georgia, serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            --sidebar-width: 296px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        html, body {
            min-height: 100%;
            background-color: var(--background);
            color: var(--text-primary);
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.7;
            letter-spacing: 0.005em;
            -webkit-font-smoothing: antialiased;
        }

        /* =========================================================
           LIVE GENERATIVE BACKGROUND LAYER (PORTAL + WORKSPACE)
           ========================================================= */
        #ambient-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.92;
            transition: opacity 0.4s ease;
        }

        body.workspace-active #ambient-canvas {
            opacity: 0.85;
        }

        .ambient-orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(70px);
            will-change: transform;
        }

        .ambient-orb-top {
            top: -220px;
            left: 50%;
            width: 880px;
            height: 460px;
            background: radial-gradient(ellipse at center, rgba(201, 244, 107, 0.13) 0%, rgba(167, 255, 208, 0.04) 52%, transparent 75%);
            animation: orbFloatTop 18s ease-in-out infinite alternate;
        }

        .ambient-orb-bottom {
            bottom: -240px;
            right: -120px;
            width: 680px;
            height: 440px;
            background: radial-gradient(ellipse at center, rgba(167, 255, 208, 0.09) 0%, rgba(201, 244, 107, 0.03) 55%, transparent 78%);
            animation: orbFloatBottom 22s ease-in-out infinite alternate;
        }

        @keyframes orbFloatTop {
            0%   { transform: translate3d(-54%, 0px, 0) scale(1); }
            50%  { transform: translate3d(-46%, 28px, 0) scale(1.06); }
            100% { transform: translate3d(-52%, -14px, 0) scale(0.98); }
        }

        @keyframes orbFloatBottom {
            0%   { transform: translate3d(0px, 0px, 0) scale(1); }
            50%  { transform: translate3d(-45px, -30px, 0) scale(1.08); }
            100% { transform: translate3d(20px, -10px, 0) scale(0.96); }
        }

        /* =========================================================
           1. LANDING PAGE SHELL
           ========================================================= */
        .landing-page {
            position: relative;
            z-index: 1;
        }

        body.workspace-active {
            overflow: hidden;
            height: 100%;
        }

        body.workspace-active .landing-page {
            display: none;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Sticky Floating Pill Navbar */
        .navbar-wrap {
            position: sticky;
            top: 20px;
            z-index: 40;
            padding: 0 32px;
        }

        .navbar {
            max-width: 1140px;
            margin: 0 auto;
            height: 58px;
            padding: 0 12px 0 24px;
            border-radius: var(--radius-pill);
            background: rgba(3, 17, 14, 0.82);
            border: 1px solid rgba(39, 39, 42, 0.9);
            backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 0 10px rgba(201, 244, 107, 0.75);
            animation: pulseDot 2.8s ease-in-out infinite;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.32); opacity: 0.75; }
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            font-family: var(--font-sans);
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 7px 15px;
            border-radius: var(--radius-pill);
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .nav-status {
            font-family: var(--font-sans);
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .btn-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font-sans);
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.2;
            padding: 11px 22px;
            border-radius: var(--radius-pill);
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .btn-pill:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-primary:hover {
            background: var(--accent);
        }

        .btn-outline {
            background: rgba(3, 17, 14, 0.55);
            color: var(--text-primary);
            border-color: var(--border);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* =========================================================
           HERO SECTION — BALANCED & SPACIOUS
           ========================================================= */
        .hero-section {
            padding: 108px 0 96px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 64px;
            align-items: center;
        }

        .hero-eyebrow {
            font-family: var(--font-mono);
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 18px;
            display: inline-block;
        }

        .hero-heading {
            font-family: var(--font-display);
            font-size: clamp(40px, 5vw, 62px);
            font-weight: 600;
            line-height: 1.08;
            letter-spacing: -0.025em;
            color: var(--text-primary);
        }

        .hero-heading em {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 400;
            color: var(--primary);
            font-size: 1.06em;
            letter-spacing: 0.005em;
        }

        .hero-lead {
            margin-top: 24px;
            font-family: var(--font-sans);
            font-size: 17px;
            line-height: 1.75;
            color: var(--text-secondary);
            max-width: 530px;
        }

        .hero-cta-row {
            margin-top: 36px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        /* Calm Focal Object in Hero (#F6F0DD Surface) */
        .hero-card {
            background: var(--surface);
            color: #03110E;
            border-radius: var(--radius-card);
            padding: 28px;
            border: 1px solid rgba(201, 244, 107, 0.3);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .hero-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.03em;
        }

        .hero-card-badge {
            background: #03110E;
            color: var(--primary);
            padding: 4px 12px;
            border-radius: var(--radius-pill);
        }

        .hero-wave-stage {
            height: 176px;
            border-radius: 12px;
            background: #03110E;
            position: relative;
            overflow: hidden;
        }

        #hero-wave-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        .hero-wave-caption {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 12px;
            display: flex;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--accent);
            opacity: 0.9;
            pointer-events: none;
        }

        .hero-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-top: 4px;
        }

        .hero-card-note {
            font-family: var(--font-sans);
            font-size: 14px;
            line-height: 1.55;
            color: #27272A;
        }

        .btn-dark-pill {
            font-family: var(--font-sans);
            font-size: 12.5px;
            font-weight: 600;
            padding: 9px 16px;
            border-radius: var(--radius-pill);
            background: #03110E;
            color: var(--primary);
            border: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-dark-pill:hover {
            background: var(--primary);
            color: #03110E;
        }

        /* Clean Hairline Metrics Strip */
        .metrics-bar {
            margin-top: 84px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border-top: 1px solid rgba(39, 39, 42, 0.85);
            border-bottom: 1px solid rgba(39, 39, 42, 0.85);
            background: rgba(3, 17, 14, 0.45);
            backdrop-filter: blur(6px);
        }

        .metric-item {
            padding: 28px 22px;
            border-right: 1px solid rgba(39, 39, 42, 0.85);
        }

        .metric-item:last-child {
            border-right: none;
        }

        .metric-num {
            font-family: var(--font-display);
            font-size: 36px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--primary);
            line-height: 1.15;
        }

        .metric-desc {
            margin-top: 6px;
            font-family: var(--font-sans);
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* =========================================================
           SECTION RHYTHM & HEADERS
           ========================================================= */
        .page-section {
            padding: 112px 0;
        }

        .section-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 52px;
        }

        .section-kicker {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--accent);
            display: block;
            margin-bottom: 10px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(30px, 3.4vw, 40px);
            font-weight: 600;
            line-height: 1.18;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .section-lead {
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.7;
            color: var(--text-secondary);
            max-width: 450px;
        }

        /* =========================================================
           SECTION 1: HIGHLIGHTS (3 PILLAR CARDS)
           ========================================================= */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .pillar-card {
            background: var(--surface);
            color: #03110E;
            border-radius: var(--radius-card);
            padding: 32px;
            border: 1px solid rgba(201, 244, 107, 0.25);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 28px;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .pillar-card:hover {
            transform: translateY(-4px);
        }

        .pillar-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
        }

        .pillar-tag {
            background: #03110E;
            color: var(--primary);
            padding: 4px 11px;
            border-radius: var(--radius-pill);
        }

        .pillar-title {
            font-family: var(--font-display);
            font-size: 21px;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: -0.015em;
            margin-top: 20px;
            color: #03110E;
        }

        .pillar-body {
            font-family: var(--font-sans);
            font-size: 15px;
            line-height: 1.7;
            color: #3F3F46;
            margin-top: 10px;
        }

        .pillar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 18px;
            border-top: 1px solid rgba(3, 17, 14, 0.12);
        }

        /* =========================================================
           SECTION 2: MODULES DIRECTORY (SPLIT EDITORIAL + SPOTLIGHT)
           ========================================================= */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 0;
            margin-bottom: 36px;
            border-top: 1px solid rgba(39, 39, 42, 0.8);
            border-bottom: 1px solid rgba(39, 39, 42, 0.8);
        }

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tab-btn {
            font-family: var(--font-sans);
            font-size: 13.5px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: var(--radius-pill);
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn:hover {
            color: var(--text-primary);
        }

        .tab-btn.active {
            color: var(--secondary);
            background: var(--primary);
            font-weight: 600;
        }

        .minimal-search {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: var(--radius-pill);
            border: 1px solid rgba(39, 39, 42, 0.95);
            background: rgba(3, 17, 14, 0.65);
            min-width: 250px;
            transition: border-color 0.2s ease;
        }

        .minimal-search:focus-within {
            border-color: var(--primary);
        }

        .minimal-search input {
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-primary);
            font-family: var(--font-sans);
            font-size: 13.5px;
            width: 100%;
        }

        .minimal-search kbd {
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--text-secondary);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1px 6px;
        }

        .editorial-split {
            display: grid;
            grid-template-columns: 1.18fr 0.82fr;
            gap: 56px;
            align-items: start;
        }

        .index-list {
            display: flex;
            flex-direction: column;
            background: rgba(3, 17, 14, 0.5);
            border-radius: var(--radius-card);
            padding: 4px 8px;
            backdrop-filter: blur(6px);
        }

        .index-row {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(39, 39, 42, 0.85);
            padding: 20px 14px;
            display: grid;
            grid-template-columns: 44px 1fr auto;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            color: var(--text-primary);
            border-radius: var(--radius-control);
            transition: background-color 0.22s ease, padding-left 0.25s cubic-bezier(0.22, 1, 0.36, 1), color 0.2s ease;
        }

        .index-row:last-child {
            border-bottom: none;
        }

        .index-row:hover,
        .index-row.is-previewed {
            background: rgba(201, 244, 107, 0.06);
            padding-left: 20px;
        }

        .row-num {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: color 0.2s ease;
        }

        .index-row:hover .row-num,
        .index-row.is-previewed .row-num {
            color: var(--primary);
        }

        .row-main {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .row-title {
            font-family: var(--font-display);
            font-size: 17.5px;
            font-weight: 600;
            line-height: 1.35;
            letter-spacing: -0.01em;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: color 0.2s ease;
        }

        .index-row:hover .row-title,
        .index-row.is-previewed .row-title {
            color: var(--primary);
        }

        .row-sub {
            font-family: var(--font-sans);
            font-size: 14px;
            line-height: 1.5;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .row-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
        }

        .row-arrow {
            opacity: 0;
            transform: translateX(-6px);
            color: var(--primary);
            transition: opacity 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .index-row:hover .row-arrow,
        .index-row.is-previewed .row-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* Sticky #F6F0DD Spotlight Card */
        .spotlight-sticky {
            position: sticky;
            top: 96px;
        }

        .spotlight-card {
            background-color: var(--surface);
            color: #03110E;
            border-radius: var(--radius-card);
            padding: 32px;
            border: 1px solid rgba(201, 244, 107, 0.35);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .spotlight-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .spotlight-badge {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: var(--radius-pill);
            background: #03110E;
            color: var(--primary);
        }

        .spotlight-env {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            color: #3F3F46;
        }

        .spotlight-schematic {
            height: 144px;
            border-radius: 12px;
            background: #03110E;
            position: relative;
            overflow: hidden;
        }

        #schematic-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        .schematic-caption {
            position: absolute;
            bottom: 10px;
            left: 14px;
            right: 14px;
            display: flex;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--accent);
            opacity: 0.85;
            pointer-events: none;
        }

        .spotlight-title {
            font-family: var(--font-display);
            font-size: 23px;
            font-weight: 600;
            line-height: 1.28;
            letter-spacing: -0.015em;
            color: #03110E;
        }

        .spotlight-desc {
            font-family: var(--font-sans);
            font-size: 15.5px;
            line-height: 1.7;
            color: #3F3F46;
            margin-top: 10px;
        }

        .spotlight-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid rgba(3, 17, 14, 0.12);
        }

        .btn-spotlight-primary {
            flex: 1;
            min-width: 160px;
            background: #03110E;
            color: var(--primary);
            font-family: var(--font-sans);
            font-size: 13.5px;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: var(--radius-pill);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-spotlight-primary:hover {
            background: var(--primary);
            color: #03110E;
        }

        .btn-spotlight-sub {
            background: transparent;
            color: #03110E;
            font-family: var(--font-sans);
            font-size: 12.5px;
            font-weight: 600;
            padding: 11px 16px;
            border-radius: var(--radius-pill);
            border: 1px solid rgba(3, 17, 14, 0.28);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-spotlight-sub:hover {
            background: #03110E;
            color: var(--accent);
        }

        /* =========================================================
           SECTION 3: ABOUT & FOOTER
           ========================================================= */
        .about-box {
            background: var(--surface);
            color: #03110E;
            border-radius: var(--radius-card);
            padding: 44px;
            display: grid;
            grid-template-columns: 1.12fr 0.88fr;
            gap: 48px;
            align-items: center;
        }

        .about-kicker {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #3F3F46;
        }

        .about-box h2 {
            font-family: var(--font-display);
            font-size: clamp(26px, 3vw, 34px);
            font-weight: 600;
            line-height: 1.22;
            letter-spacing: -0.02em;
            margin-top: 10px;
        }

        .about-box p {
            font-family: var(--font-sans);
            font-size: 15.5px;
            line-height: 1.75;
            color: #3F3F46;
            margin-top: 14px;
        }

        .dossier-card {
            background: #03110E;
            color: var(--text-primary);
            padding: 28px;
            border-radius: 14px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .dossier-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 16px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
        }

        .dossier-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .dossier-row span:first-child {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            flex-shrink: 0;
        }

        .dossier-row span:last-child {
            font-family: var(--font-sans);
            font-weight: 600;
            color: var(--primary);
            text-align: right;
        }

        .site-footer {
            padding: 48px 0 72px;
            border-top: 1px solid rgba(39, 39, 42, 0.85);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            font-family: var(--font-sans);
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .footer-author {
            font-family: var(--font-display);
            color: var(--text-primary);
            font-weight: 600;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* =========================================================
           2. UNIFIED WORKSPACE SHELL — ATTRACTIVE & READABLE
           ========================================================= */
        .workspace-shell {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: none;
            background: transparent;
        }

        body.workspace-active {
            background: #020C09;
        }

        body.workspace-active .workspace-shell {
            display: flex;
        }

        .ws-sidebar {
            width: var(--sidebar-width);
            height: 100%;
            background: linear-gradient(180deg, rgba(4, 22, 18, 0.84) 0%, rgba(2, 13, 10, 0.9) 100%);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(201, 244, 107, 0.16);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
            transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Subtle vertical signal pulse along sidebar edge */
        .ws-sidebar::after {
            content: '';
            position: absolute;
            top: 0;
            right: -1px;
            width: 1px;
            height: 140px;
            background: linear-gradient(180deg, transparent 0%, var(--primary) 50%, transparent 100%);
            opacity: 0.65;
            pointer-events: none;
            animation: sidebarBeam 7s ease-in-out infinite;
        }

        @keyframes sidebarBeam {
            0%   { transform: translateY(-140px); opacity: 0; }
            20%  { opacity: 0.75; }
            80%  { opacity: 0.75; }
            100% { transform: translateY(100vh); opacity: 0; }
        }

        .workspace-shell.collapsed .ws-sidebar {
            width: 0;
            border-right: none;
        }

        .ws-sidebar-inner {
            width: var(--sidebar-width);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* Top Action Bar in Sidebar */
        .ws-sidebar-top {
            height: 54px;
            padding: 0 14px;
            border-bottom: 1px solid rgba(39, 39, 42, 0.75);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .ws-home-btn {
            background: var(--primary);
            color: var(--secondary);
            border: none;
            border-radius: var(--radius-pill);
            padding: 6px 14px;
            font-family: var(--font-display);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .ws-home-btn:hover {
            background: var(--accent);
            transform: translateX(-2px);
        }

        .ws-collapse-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid rgba(39, 39, 42, 0.9);
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-secondary);
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.18s ease;
        }

        .ws-collapse-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Editorial Header + Quick Filter inside Sidepanel */
        .ws-brand-block {
            padding: 16px 14px 12px;
            border-bottom: 1px solid rgba(39, 39, 42, 0.7);
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
        }

        .ws-brand-title-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }

        .ws-brand-heading {
            font-family: var(--font-display);
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: var(--text-primary);
        }

        .ws-brand-heading em {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 400;
            color: var(--primary);
            font-size: 17px;
        }

        .ws-brand-kicker {
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.05em;
            color: var(--accent);
            opacity: 0.9;
        }

        .ws-search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 11px;
            border-radius: 9px;
            border: 1px solid rgba(39, 39, 42, 0.95);
            background: rgba(3, 17, 14, 0.72);
            transition: border-color 0.2s ease;
        }

        .ws-search-box:focus-within {
            border-color: var(--primary);
        }

        .ws-search-icon {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
        }

        .ws-search-box input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-family: var(--font-sans);
            font-size: 12.5px;
            color: var(--text-primary);
        }

        .ws-search-box input::placeholder {
            color: #71717A;
        }

        .ws-filter-pills {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
            background: rgba(3, 17, 14, 0.72);
            padding: 3px;
            border-radius: 9px;
            border: 1px solid rgba(39, 39, 42, 0.75);
        }

        .ws-filter-btn {
            font-family: var(--font-sans);
            font-size: 11px;
            font-weight: 500;
            padding: 4px 4px;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .ws-filter-btn:hover {
            color: var(--text-primary);
        }

        .ws-filter-btn.active {
            background: rgba(201, 244, 107, 0.18);
            color: var(--primary);
            font-weight: 600;
        }

        /* Module Navigation List */
        .ws-nav {
            flex: 1;
            min-height: 120px;
            overflow-y: auto;
            padding: 10px 10px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .ws-nav::-webkit-scrollbar {
            width: 4px;
        }

        .ws-nav::-webkit-scrollbar-thumb {
            background: rgba(201, 244, 107, 0.25);
            border-radius: 99px;
        }

        .ws-item {
            width: 100%;
            text-align: left;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 9px 10px;
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ws-item:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(39, 39, 42, 0.85);
            transform: translateX(2px);
        }

        .ws-item.active {
            color: var(--text-primary);
            background: linear-gradient(90deg, rgba(201, 244, 107, 0.16) 0%, rgba(167, 255, 208, 0.05) 100%);
            border-color: rgba(201, 244, 107, 0.38);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
        }

        .ws-item-num {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(39, 39, 42, 0.9);
            border-radius: 7px;
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .ws-item:hover .ws-item-num {
            color: var(--primary);
            border-color: rgba(201, 244, 107, 0.35);
        }

        .ws-item.active .ws-item-num {
            background: var(--primary);
            color: var(--secondary);
            border-color: var(--primary);
        }

        .ws-item-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .ws-item-name {
            font-family: var(--font-display);
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: -0.01em;
            color: #E4E4E7;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: color 0.18s ease;
        }

        .ws-item:hover .ws-item-name,
        .ws-item.active .ws-item-name {
            color: var(--text-primary);
        }

        .ws-item-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 10px;
            color: #71717A;
        }

        .ws-item.active .ws-item-meta {
            color: var(--accent);
        }

        .ws-item-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--accent);
            flex-shrink: 0;
            opacity: 0.85;
        }

        /* Signature Warm Cream (#F6F0DD) Active Module Dossier Card in Sidepanel */
        .ws-dossier {
            margin: 8px 12px 12px;
            padding: 14px;
            border-radius: 14px;
            background: var(--surface);
            color: #03110E;
            border: 1px solid rgba(201, 244, 107, 0.38);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.45);
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
        }

        .ws-dossier-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 600;
        }

        .ws-dossier-badge {
            background: #03110E;
            color: var(--primary);
            padding: 3px 9px;
            border-radius: var(--radius-pill);
        }

        .ws-dossier-env {
            color: #3F3F46;
        }

        .ws-mini-stage {
            height: 54px;
            border-radius: 9px;
            background: #03110E;
            position: relative;
            overflow: hidden;
        }

        #ws-mini-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        .ws-dossier-desc {
            font-family: var(--font-sans);
            font-size: 12px;
            line-height: 1.5;
            color: #27272A;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ws-progress-track {
            height: 4px;
            border-radius: 99px;
            background: rgba(3, 17, 14, 0.14);
            overflow: hidden;
        }

        .ws-progress-fill {
            height: 100%;
            width: 9%;
            background: #03110E;
            border-radius: 99px;
            transition: width 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Workspace Main & Topbar (Translucent so live ambient canvas shows around stage) */
        .ws-main {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: rgba(2, 12, 9, 0.52);
        }

        .ws-topbar {
            height: 54px;
            padding: 0 16px;
            background: rgba(3, 17, 14, 0.82);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(39, 39, 42, 0.85);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-shrink: 0;
        }

        .ws-group {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .icon-btn {
            font-family: var(--font-sans);
            font-size: 12.5px;
            font-weight: 500;
            height: 31px;
            padding: 0 11px;
            border-radius: 8px;
            border: 1px solid rgba(39, 39, 42, 0.95);
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-secondary);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            transition: all 0.16s ease;
        }

        .icon-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(201, 244, 107, 0.08);
        }

        .ws-toggle-btn {
            display: none;
        }

        .workspace-shell.collapsed .ws-toggle-btn {
            display: inline-flex;
            border-color: rgba(201, 244, 107, 0.35);
            color: var(--primary);
        }

        .ws-crumb-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .ws-crumb-badge {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: var(--radius-pill);
            background: rgba(201, 244, 107, 0.14);
            border: 1px solid rgba(201, 244, 107, 0.32);
            color: var(--primary);
            flex-shrink: 0;
        }

        .ws-crumb-title {
            font-family: var(--font-display);
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ws-crumb-stack {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            padding-left: 10px;
            border-left: 1px solid var(--border);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .sub-tabs {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px;
            border-radius: var(--radius-pill);
            border: 1px solid rgba(167, 255, 208, 0.25);
            background: rgba(167, 255, 208, 0.06);
            margin-left: 4px;
        }

        .sub-tab-btn {
            font-family: var(--font-sans);
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 11px;
            border-radius: var(--radius-pill);
            border: none;
            background: transparent;
            color: var(--accent);
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .sub-tab-btn.active {
            background: var(--primary);
            color: var(--secondary);
        }

        .ws-ext-btn {
            background: rgba(201, 244, 107, 0.1);
            border-color: rgba(201, 244, 107, 0.3);
            color: var(--primary);
        }

        .ws-ext-btn:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        /* Framed Stage around Iframe */
        .ws-stage {
            flex: 1;
            min-height: 0;
            padding: 12px 14px 14px;
            display: flex;
        }

        .ws-frame-wrap {
            flex: 1;
            width: 100%;
            height: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(201, 244, 107, 0.22);
            background: #03110E;
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(167, 255, 208, 0.06);
            position: relative;
        }

        #module-frame {
            width: 100%;
            height: 100%;
            border: none;
            background: #03110E;
            opacity: 1;
            transition: opacity 0.22s ease;
        }

        #module-frame.is-loading {
            opacity: 0.35;
        }

        @media (prefers-reduced-motion: reduce) {
            .ambient-orb, .brand-dot, .ws-sidebar::after {
                animation: none !important;
            }
        }

        @media (max-height: 680px) {
            .ws-mini-stage {
                display: none;
            }
        }

        @media (max-width: 960px) {
            .nav-links, .nav-status {
                display: none;
            }
            .hero-grid, .pillars-grid, .editorial-split, .about-box {
                grid-template-columns: 1fr;
                gap: 32px;
            }
            .spotlight-sticky {
                position: static;
                order: -1;
            }
            .metrics-bar {
                grid-template-columns: repeat(2, 1fr);
            }
            .metric-item:nth-child(2) {
                border-right: none;
            }
            .metric-item:nth-child(1), .metric-item:nth-child(2) {
                border-bottom: 1px solid rgba(39, 39, 42, 0.85);
            }
            .ws-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                z-index: 60;
            }
            .ws-toggle-btn {
                display: inline-flex;
            }
            .ws-crumb-stack {
                display: none;
            }
            .ws-stage {
                padding: 0;
            }
            .ws-frame-wrap {
                border-radius: 0;
                border: none;
            }
        }
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body class="<?= $isWorkspace ? 'workspace-active' : '' ?>">

    <!-- Live Generative Background (Active on both Portal & Workspace) -->
    <canvas id="ambient-canvas"></canvas>
    <div class="ambient-orb ambient-orb-top"></div>
    <div class="ambient-orb ambient-orb-bottom"></div>

    <!-- =========================================================
         1. LANDING PAGE
         ========================================================= -->
    <div class="landing-page" id="home">
        <!-- Sticky Pill Navbar -->
        <div class="navbar-wrap">
            <header class="navbar">
                <a href="#home" class="nav-brand">
                    <span class="brand-dot"></span>
                    <span>JCM · Portal Praktikum</span>
                </a>

                <nav class="nav-links">
                    <a href="#home" class="nav-link">Home</a>
                    <a href="#highlights" class="nav-link">Highlights</a>
                    <a href="#modules" class="nav-link">Modules</a>
                    <a href="#about" class="nav-link">About</a>
                </nav>

                <div class="nav-actions">
                    <span class="nav-status">11 Modul Praktikum</span>
                    <button type="button" class="btn-pill btn-primary" onclick="openModule('latihan1')">
                        Workspace ↗
                    </button>
                </div>
            </header>
        </div>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-grid">
                    <div>
                        <span class="hero-eyebrow">Jaringan Cerdas Multimedia · Semester 7</span>
                        <h1 class="hero-heading">
                            Sebelas praktikum.<br>
                            <em>Satu ruang kerja.</em>
                        </h1>
                        <p class="hero-lead">
                            Portal terpadu untuk seluruh latihan Jaringan Cerdas Multimedia—mencakup pengelolaan media dinamis, diagnostik jaringan, sintesis suara, deteksi objek, hingga simulasi interaktif.
                        </p>
                        <div class="hero-cta-row">
                            <button type="button" class="btn-pill btn-primary" onclick="openModule('latihan1')">
                                Buka Workspace →
                            </button>
                            <a href="#modules" class="btn-pill btn-outline">
                                Lihat Daftar Modul ↓
                            </a>
                        </div>
                    </div>

                    <!-- Calm Focal Surface Card -->
                    <div class="hero-card">
                        <div class="hero-card-top">
                            <span class="hero-card-badge">JCM // WORKSPACE</span>
                            <span>11 LATIHAN TERSEDIA</span>
                        </div>

                        <div class="hero-wave-stage">
                            <canvas id="hero-wave-canvas"></canvas>
                            <div class="hero-wave-caption">
                                <span>MODUL 01 — 11</span>
                                <span>PHP · MYSQL · HTML5</span>
                            </div>
                        </div>

                        <div class="hero-card-footer">
                            <span class="hero-card-note">Mulai langsung dari Latihan 01 atau pilih modul di bawah.</span>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan1')">
                                Latihan 01 →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hairline Metrics Strip -->
                <div class="metrics-bar">
                    <div class="metric-item">
                        <div class="metric-num">11</div>
                        <div class="metric-desc">Modul Praktikum Terpadu</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-num">03</div>
                        <div class="metric-desc">Kelompok Teknologi</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-num">05</div>
                        <div class="metric-desc">Simulasi &amp; Pemutar Audio</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-num">01</div>
                        <div class="metric-desc">Antarmuka Terpusat</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 1: Curated Highlights -->
        <section class="page-section" id="highlights">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="section-kicker">01 / Ringkasan Materi</span>
                        <h2 class="section-title">Tiga Kelompok Praktikum</h2>
                    </div>
                    <p class="section-lead">
                        Pembagian seluruh modul berdasarkan teknologi pemrosesan data, analisis jaringan, dan aplikasi interaktif.
                    </p>
                </div>

                <div class="pillars-grid">
                    <article class="pillar-card">
                        <div>
                            <div class="pillar-meta">
                                <span class="pillar-tag">01 · PHP &amp; MYSQL</span>
                                <span>3 MODUL</span>
                            </div>
                            <h3 class="pillar-title">Pengelolaan Media &amp; CRUD</h3>
                            <p class="pillar-body">
                                Penyimpanan aset media, tampilan galeri, serta operasi pengelolaan data lengkap untuk kebutuhan aplikasi web dinamis.
                            </p>
                        </div>
                        <div class="pillar-actions">
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan1')">Latihan 01</button>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan11')">Latihan 11</button>
                        </div>
                    </article>

                    <article class="pillar-card">
                        <div>
                            <div class="pillar-meta">
                                <span class="pillar-tag">02 · NETWORK &amp; AI</span>
                                <span>3 MODUL</span>
                            </div>
                            <h3 class="pillar-title">Jaringan, Suara &amp; Visi Komputer</h3>
                            <p class="pillar-body">
                                Pengujian konektivitas host dan latensi, sintesis teks menjadi suara, serta deteksi objek berbasis kamera.
                            </p>
                        </div>
                        <div class="pillar-actions">
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan3')">Latihan 03</button>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan4')">Latihan 04</button>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan5')">Latihan 05</button>
                        </div>
                    </article>

                    <article class="pillar-card">
                        <div>
                            <div class="pillar-meta">
                                <span class="pillar-tag">03 · AUDIO &amp; GAMES</span>
                                <span>5 MODUL</span>
                            </div>
                            <h3 class="pillar-title">Pemutar Audio &amp; Permainan Web</h3>
                            <p class="pillar-body">
                                Pemutar audio WebAMP beserta permainan berbasis HTML5 dan JavaScript: Catur, Snake, TTS Geografi, dan Tetris.
                            </p>
                        </div>
                        <div class="pillar-actions">
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan6')">Catur</button>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan7')">WebAMP</button>
                            <button type="button" class="btn-dark-pill" onclick="openModule('latihan10')">Tetris</button>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Section 2: Interactive Split Modules Directory -->
        <section class="page-section" id="modules">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="section-kicker">02 / Daftar Modul</span>
                        <h2 class="section-title">Indeks Latihan 01–11</h2>
                    </div>
                    <p class="section-lead">
                        Arahkan kursor pada daftar untuk melihat rincian modul, atau klik untuk langsung membukanya di ruang kerja.
                    </p>
                </div>

                <div class="filter-bar">
                    <div class="tabs" id="filter-tabs">
                        <button type="button" class="tab-btn active" data-filter="all">Semua (11)</button>
                        <button type="button" class="tab-btn" data-filter="php">PHP &amp; MySQL (3)</button>
                        <button type="button" class="tab-btn" data-filter="network">AI &amp; Network (3)</button>
                        <button type="button" class="tab-btn" data-filter="game">Audio &amp; Games (5)</button>
                    </div>

                    <div class="minimal-search">
                        <input type="text" id="search-input" placeholder="Cari modul...">
                        <kbd>/</kbd>
                    </div>
                </div>

                <div class="editorial-split">
                    <!-- Left: Clean Hairline Index -->
                    <div class="index-list" id="index-list">
                        <?php foreach ($modules as $idx => $mod): ?>
                            <button
                                type="button"
                                class="index-row <?= $idx === 0 ? 'is-previewed' : '' ?>"
                                data-index="<?= $idx ?>"
                                data-category="<?= htmlspecialchars($mod['category']) ?>"
                                data-search="<?= htmlspecialchars(strtolower($mod['num'] . ' ' . $mod['title'] . ' ' . $mod['subtitle'] . ' ' . $mod['desc'] . ' ' . $mod['stack'])) ?>"
                                onmouseenter="previewModule(<?= $idx ?>)"
                                onclick="openModule('<?= htmlspecialchars($mod['id']) ?>')"
                            >
                                <span class="row-num"><?= htmlspecialchars($mod['num']) ?></span>
                                <span class="row-main">
                                    <span class="row-title"><?= htmlspecialchars($mod['title']) ?></span>
                                    <span class="row-sub"><?= htmlspecialchars($mod['subtitle']) ?></span>
                                </span>
                                <span class="row-meta">
                                    <span><?= htmlspecialchars($mod['stack']) ?></span>
                                    <span class="row-arrow">→</span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Right: Single Sticky #F6F0DD Spotlight Card -->
                    <aside class="spotlight-sticky">
                        <div class="spotlight-card">
                            <div class="spotlight-top">
                                <span class="spotlight-badge" id="sp-num">LATIHAN 01</span>
                                <span class="spotlight-env" id="sp-env">Dinamis · PHP · MySQL</span>
                            </div>

                            <div class="spotlight-schematic">
                                <canvas id="schematic-canvas"></canvas>
                                <div class="schematic-caption">
                                    <span id="sp-path">latihan1/index.php</span>
                                    <span>PRATINJAU MODUL</span>
                                </div>
                            </div>

                            <div>
                                <h3 class="spotlight-title" id="sp-title">Media Vault &amp; Galeri</h3>
                                <p class="spotlight-desc" id="sp-desc">
                                    Pengelolaan unggah berkas media dan tampilan galeri berbasis PHP dan MySQL.
                                </p>
                            </div>

                            <div class="spotlight-actions" id="sp-actions">
                                <button type="button" class="btn-spotlight-primary" onclick="openModule('latihan1')">
                                    Buka Latihan 01 →
                                </button>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <!-- Section 3: About & Course Info -->
        <section class="page-section" id="about">
            <div class="container">
                <div class="about-box">
                    <div>
                        <span class="about-kicker">03 / Tentang Praktikum</span>
                        <h2>Dokumentasi Jaringan Cerdas Multimedia.</h2>
                        <p>
                            Halaman ini menghimpun seluruh latihan praktikum mata kuliah Jaringan Cerdas Multimedia dalam satu ruang kerja terpadu—mulai dari pengelolaan data multimedia, diagnostik jaringan, pemrosesan audio dan visi komputer, hingga permainan interaktif berbasis web.
                        </p>
                        <div style="margin-top: 28px;">
                            <button type="button" class="btn-dark-pill" style="padding: 12px 22px; font-size: 13.5px;" onclick="openModule('latihan1')">
                                Buka Latihan 01 →
                            </button>
                        </div>
                    </div>

                    <div class="dossier-card">
                        <div class="dossier-row">
                            <span>PENYUSUN</span>
                            <span>Raafi Rasyid Averoes</span>
                        </div>
                        <div class="dossier-row">
                            <span>MATA KULIAH</span>
                            <span>Jaringan Cerdas Multimedia</span>
                        </div>
                        <div class="dossier-row">
                            <span>PROGRAM STUDI</span>
                            <span>Teknologi Rekayasa Multimedia</span>
                        </div>
                        <div class="dossier-row">
                            <span>INSTITUSI</span>
                            <span>Politeknik Negeri Media Kreatif</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <div class="container">
            <footer class="site-footer">
                <div>
                    <span class="footer-author">Raafi Rasyid Averoes</span> · Jaringan Cerdas Multimedia · 2026
                </div>
                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#highlights">Highlights</a>
                    <a href="#modules">Modules</a>
                    <a href="#about">About</a>
                </div>
            </footer>
        </div>
    </div>

    <!-- =========================================================
         2. UNIFIED WORKSPACE SHELL
         ========================================================= -->
    <div class="workspace-shell" id="workspace-shell">
        <aside class="ws-sidebar">
            <div class="ws-sidebar-inner">
                <div class="ws-sidebar-top">
                    <button type="button" class="ws-home-btn" onclick="returnToHub()">
                        ← Portal
                    </button>
                    <button type="button" class="ws-collapse-btn" onclick="toggleSidebar()" title="Sembunyikan Panel">
                        ◧
                    </button>
                </div>

                <div class="ws-brand-block">
                    <div class="ws-brand-title-row">
                        <div class="ws-brand-heading">Ruang <em>Praktikum</em></div>
                        <span class="ws-brand-kicker">JCM · 01–11</span>
                    </div>

                    <div class="ws-search-box">
                        <span class="ws-search-icon">/</span>
                        <input type="text" id="ws-search-input" placeholder="Filter modul...">
                    </div>

                    <div class="ws-filter-pills" id="ws-filter-tabs">
                        <button type="button" class="ws-filter-btn active" data-ws-filter="all">Semua</button>
                        <button type="button" class="ws-filter-btn" data-ws-filter="php">PHP</button>
                        <button type="button" class="ws-filter-btn" data-ws-filter="network">AI/Net</button>
                        <button type="button" class="ws-filter-btn" data-ws-filter="game">Game</button>
                    </div>
                </div>

                <nav class="ws-nav" id="ws-nav">
                    <?php foreach ($modules as $mod): ?>
                        <button
                            type="button"
                            class="ws-item <?= ($activeModule && $activeModule['id'] === $mod['id']) ? 'active' : '' ?>"
                            data-id="<?= htmlspecialchars($mod['id']) ?>"
                            data-category="<?= htmlspecialchars($mod['category']) ?>"
                            data-search="<?= htmlspecialchars(strtolower($mod['num'] . ' ' . $mod['title'] . ' ' . $mod['subtitle'] . ' ' . $mod['stack'])) ?>"
                            onclick="openModule('<?= htmlspecialchars($mod['id']) ?>')"
                        >
                            <span class="ws-item-num"><?= htmlspecialchars($mod['num']) ?></span>
                            <span class="ws-item-info">
                                <span class="ws-item-name"><?= htmlspecialchars($mod['title']) ?></span>
                                <span class="ws-item-meta">
                                    <span><?= htmlspecialchars($mod['stack']) ?></span>
                                    <?php if (!empty($mod['extras'])): ?>
                                        <span class="ws-item-dot" title="Memiliki sub-halaman"></span>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </nav>

                <!-- Active Module Warm Cream Dossier Card -->
                <div class="ws-dossier">
                    <div class="ws-dossier-top">
                        <span class="ws-dossier-badge" id="ws-dossier-count">
                            MODUL <?= $activeModule ? htmlspecialchars($activeModule['num']) : '01' ?> / 11
                        </span>
                        <span class="ws-dossier-env" id="ws-dossier-env">
                            <?= $activeModule ? htmlspecialchars($activeModule['env']) : 'Dinamis' ?>
                        </span>
                    </div>

                    <div class="ws-mini-stage">
                        <canvas id="ws-mini-canvas"></canvas>
                    </div>

                    <p class="ws-dossier-desc" id="ws-dossier-desc">
                        <?= $activeModule ? htmlspecialchars($activeModule['desc']) : htmlspecialchars($modules[0]['desc']) ?>
                    </p>

                    <div class="ws-progress-track">
                        <div
                            class="ws-progress-fill"
                            id="ws-progress-fill"
                            style="width: <?= $isWorkspace ? round((($activeIndex + 1) / count($modules)) * 100) : 9 ?>%;"
                        ></div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="ws-main">
            <div class="ws-topbar">
                <div class="ws-group">
                    <button type="button" class="icon-btn ws-toggle-btn" onclick="toggleSidebar()" title="Tampilkan Daftar Modul">
                        ☰ Modul
                    </button>

                    <div class="ws-crumb-wrap">
                        <span class="ws-crumb-badge" id="ws-crumb-num">
                            LATIHAN <?= $activeModule ? htmlspecialchars($activeModule['num']) : '01' ?>
                        </span>
                        <span class="ws-crumb-title" id="ws-crumb-title">
                            <?= $activeModule ? htmlspecialchars($activeModule['title']) : '' ?>
                        </span>
                        <span class="ws-crumb-stack" id="ws-crumb-stack">
                            <?= $activeModule ? htmlspecialchars($activeModule['stack']) : '' ?>
                        </span>
                    </div>

                    <div class="sub-tabs" id="sub-tabs" style="display: none;"></div>
                </div>

                <div class="ws-group">
                    <button type="button" class="icon-btn" onclick="stepModule(-1)" title="Sebelumnya (Alt + ←)">
                        ‹ Prev
                    </button>
                    <button type="button" class="icon-btn" onclick="stepModule(1)" title="Berikutnya (Alt + →)">
                        Next ›
                    </button>
                    <button type="button" class="icon-btn" onclick="reloadFrame()" title="Muat Ulang">
                        ↻
                    </button>
                    <a href="<?= htmlspecialchars($initialIframeSrc ?: '#') ?>" target="_blank" rel="noopener" class="icon-btn ws-ext-btn" id="ext-link" title="Buka di Tab Baru">
                        Tab Baru ↗
                    </a>
                </div>
            </div>

            <div class="ws-stage">
                <div class="ws-frame-wrap">
                    <iframe
                        id="module-frame"
                        src="<?= htmlspecialchars($initialIframeSrc) ?>"
                        title="Workspace JCM"
                        allow="autoplay; microphone; camera; fullscreen"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        const MODULES = <?= json_encode($modules, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
        let currentIndex = <?= (int)$activeIndex ?>;
        let currentSubPath = <?= json_encode($initialIframeSrc, JSON_UNESCAPED_SLASHES) ?>;
        let activeVisualType = MODULES[0].visual;
        let wsActiveVisualType = <?= $isWorkspace ? json_encode($activeModule['visual']) : json_encode($modules[0]['visual']) ?>;

        // Signal pulse state for background animation feedback
        let bgSignalPulse = 0;
        function triggerBgPulse() {
            bgSignalPulse = 1.0;
        }

        const body = document.body;
        const shell = document.getElementById('workspace-shell');
        const frame = document.getElementById('module-frame');
        const wsCrumbNum = document.getElementById('ws-crumb-num');
        const wsCrumbTitle = document.getElementById('ws-crumb-title');
        const wsCrumbStack = document.getElementById('ws-crumb-stack');
        const subTabs = document.getElementById('sub-tabs');
        const extLink = document.getElementById('ext-link');

        // Workspace Dossier Elements
        const wsDossierCount = document.getElementById('ws-dossier-count');
        const wsDossierEnv = document.getElementById('ws-dossier-env');
        const wsDossierDesc = document.getElementById('ws-dossier-desc');
        const wsProgressFill = document.getElementById('ws-progress-fill');

        // Spotlight Elements
        const spNum = document.getElementById('sp-num');
        const spEnv = document.getElementById('sp-env');
        const spPath = document.getElementById('sp-path');
        const spTitle = document.getElementById('sp-title');
        const spDesc = document.getElementById('sp-desc');
        const spActions = document.getElementById('sp-actions');

        function previewModule(idx) {
            const mod = MODULES[idx];
            if (!mod) return;

            document.querySelectorAll('.index-row').forEach((row, i) => {
                row.classList.toggle('is-previewed', i === idx);
            });

            activeVisualType = mod.visual;
            spNum.textContent = `LATIHAN ${mod.num}`;
            spEnv.textContent = `${mod.env} · ${mod.stack}`;
            spPath.textContent = mod.path;
            spTitle.textContent = mod.title;
            spDesc.textContent = mod.desc;

            let actionsHtml = `
                <button type="button" class="btn-spotlight-primary" onclick="openModule('${mod.id}')">
                    Buka Latihan ${mod.num} →
                </button>
            `;
            if (mod.extras && mod.extras.length > 0) {
                mod.extras.forEach(ex => {
                    actionsHtml += `
                        <button type="button" class="btn-spotlight-sub" onclick="openModule('${mod.id}', '${ex.path}')">
                            ${ex.label} ↗
                        </button>
                    `;
                });
            }
            spActions.innerHTML = actionsHtml;
        }

        function focusFrame() {
            frame.classList.remove('is-loading');
            try {
                frame.focus();
                if (frame.contentWindow) {
                    frame.contentWindow.focus();
                }
            } catch (e) {}
        }

        frame.addEventListener('load', focusFrame);

        function renderSubTabs(mod, activePath) {
            if (!mod.extras || mod.extras.length === 0) {
                subTabs.style.display = 'none';
                subTabs.innerHTML = '';
                return;
            }
            const items = [{ label: 'Utama', path: mod.path }, ...mod.extras];
            subTabs.style.display = 'inline-flex';
            subTabs.innerHTML = items.map(item => `
                <button
                    type="button"
                    class="sub-tab-btn ${item.path === activePath ? 'active' : ''}"
                    onclick="openModule('${mod.id}', '${item.path}')"
                >${item.label}</button>
            `).join('');
        }

        function openModule(id, customPath = null, pushHistory = true) {
            const idx = MODULES.findIndex(m => m.id === id);
            if (idx === -1) return;

            currentIndex = idx;
            const mod = MODULES[idx];
            const targetPath = customPath || mod.path;
            currentSubPath = targetPath;
            wsActiveVisualType = mod.visual;

            triggerBgPulse();
            body.classList.add('workspace-active');

            document.querySelectorAll('.ws-item').forEach(btn => {
                const isActive = btn.dataset.id === id;
                btn.classList.toggle('active', isActive);
                if (isActive) {
                    btn.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }
            });

            wsCrumbNum.textContent = `LATIHAN ${mod.num}`;
            wsCrumbTitle.textContent = mod.title;
            wsCrumbStack.textContent = mod.stack;
            extLink.href = targetPath;

            // Update Sidepanel Dossier Card
            wsDossierCount.textContent = `MODUL ${mod.num} / ${MODULES.length}`;
            wsDossierEnv.textContent = mod.env;
            wsDossierDesc.textContent = mod.desc;
            wsProgressFill.style.width = `${Math.round(((idx + 1) / MODULES.length) * 100)}%`;

            renderSubTabs(mod, targetPath);

            if (frame.getAttribute('src') !== targetPath) {
                frame.classList.add('is-loading');
                frame.src = targetPath;
            } else {
                focusFrame();
            }

            if (pushHistory) {
                const url = new URL(window.location.href);
                url.searchParams.set('m', mod.id);
                if (customPath && customPath !== mod.path) {
                    url.searchParams.set('p', customPath);
                } else {
                    url.searchParams.delete('p');
                }
                window.history.pushState({ id: mod.id, path: targetPath }, '', url.toString());
            }
        }

        function returnToHub(pushHistory = true) {
            triggerBgPulse();
            body.classList.remove('workspace-active');
            currentIndex = -1;
            if (pushHistory) {
                const url = new URL(window.location.href);
                url.searchParams.delete('m');
                url.searchParams.delete('p');
                window.history.pushState({}, '', url.toString());
            }
        }

        function stepModule(delta) {
            if (currentIndex === -1) {
                openModule(MODULES[0].id);
                return;
            }
            const next = (currentIndex + delta + MODULES.length) % MODULES.length;
            openModule(MODULES[next].id);
        }

        function toggleSidebar() {
            shell.classList.toggle('collapsed');
            setTimeout(focusFrame, 280);
        }

        function reloadFrame() {
            if (currentSubPath) {
                triggerBgPulse();
                frame.classList.add('is-loading');
                frame.src = currentSubPath;
            }
        }

        window.addEventListener('popstate', () => {
            const params = new URLSearchParams(window.location.search);
            const m = params.get('m');
            const p = params.get('p');
            if (m) openModule(m, p, false);
            else returnToHub(false);
        });

        // Landing Directory Filter & Search
        const tabBtns = document.querySelectorAll('.tab-btn');
        const searchInput = document.getElementById('search-input');
        const rows = document.querySelectorAll('.index-row');
        let activeFilter = 'all';

        function applyFilters() {
            const q = searchInput.value.trim().toLowerCase();
            let firstVisibleIdx = -1;
            rows.forEach((row, idx) => {
                const okCat = activeFilter === 'all' || row.dataset.category === activeFilter;
                const okSearch = !q || row.dataset.search.includes(q);
                const show = okCat && okSearch;
                row.style.display = show ? 'grid' : 'none';
                if (show && firstVisibleIdx === -1) firstVisibleIdx = idx;
            });
            if (firstVisibleIdx !== -1) {
                previewModule(firstVisibleIdx);
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeFilter = btn.dataset.filter;
                applyFilters();
            });
        });

        searchInput.addEventListener('input', applyFilters);

        // Workspace Sidepanel Filter & Search
        const wsFilterBtns = document.querySelectorAll('.ws-filter-btn');
        const wsSearchInput = document.getElementById('ws-search-input');
        const wsItems = document.querySelectorAll('.ws-item');
        let wsActiveFilter = 'all';

        function applyWsFilters() {
            const q = wsSearchInput.value.trim().toLowerCase();
            wsItems.forEach(item => {
                const okCat = wsActiveFilter === 'all' || item.dataset.category === wsActiveFilter;
                const okSearch = !q || item.dataset.search.includes(q);
                item.style.display = (okCat && okSearch) ? 'flex' : 'none';
            });
        }

        wsFilterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                wsFilterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                wsActiveFilter = btn.dataset.wsFilter;
                applyWsFilters();
            });
        });

        wsSearchInput.addEventListener('input', applyWsFilters);

        window.addEventListener('keydown', (e) => {
            if (!body.classList.contains('workspace-active')) {
                if (e.key === '/' && document.activeElement !== searchInput) {
                    e.preventDefault();
                    searchInput.focus();
                }
            } else if (e.altKey && e.key === 'ArrowRight') {
                e.preventDefault();
                stepModule(1);
            } else if (e.altKey && e.key === 'ArrowLeft') {
                e.preventDefault();
                stepModule(-1);
            }
        });

        if (currentIndex !== -1) {
            renderSubTabs(MODULES[currentIndex], currentSubPath);
        }

        // Shared Schematic Renderer for Spotlight & Workspace Sidepanel
        function renderVisualOnCanvas(canvas, visualType, t) {
            if (!canvas) return;
            const rect = canvas.parentElement.getBoundingClientRect();
            if (rect.width <= 0 || rect.height <= 0) return;

            if (canvas.width !== Math.floor(rect.width) || canvas.height !== Math.floor(rect.height)) {
                canvas.width = Math.floor(rect.width);
                canvas.height = Math.floor(rect.height);
            }

            const ctx = canvas.getContext('2d');
            const w = canvas.width;
            const h = canvas.height;
            const compact = h < 80;
            ctx.clearRect(0, 0, w, h);

            if (visualType === 'wave') {
                const bars = compact ? 28 : 36;
                const barW = compact ? 2.5 : 3;
                const padX = compact ? 16 : 24;
                const gap = (w - padX * 2) / bars;
                const maxAmp = compact ? h * 0.62 : 48;
                const centerY = compact ? h / 2 : (h - 14) / 2;

                for (let i = 0; i < bars; i++) {
                    const amp = Math.abs(Math.sin(i * 0.35 + t * 2.2) * Math.cos(i * 0.18 - t)) * maxAmp + 4;
                    const x = padX + i * gap;
                    const y = centerY - amp / 2;
                    ctx.fillStyle = i % 4 === 0 ? '#C9F46B' : 'rgba(167, 255, 208, 0.55)';
                    ctx.fillRect(x, y, barW, amp);
                }
            } else if (visualType === 'radar') {
                const cx = w / 2;
                const cy = compact ? h / 2 : (h - 12) / 2;
                const maxR = compact ? Math.min(w, h) * 0.42 : 58;
                const stepR = compact ? 8 : 14;

                for (let r = stepR; r <= maxR; r += stepR) {
                    ctx.beginPath();
                    ctx.arc(cx, cy, r, 0, Math.PI * 2);
                    ctx.strokeStyle = 'rgba(167, 255, 208, 0.24)';
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
                const sweep = t * 1.8;
                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.lineTo(cx + Math.cos(sweep) * maxR, cy + Math.sin(sweep) * maxR);
                ctx.strokeStyle = '#C9F46B';
                ctx.lineWidth = 1.5;
                ctx.stroke();
            } else if (visualType === 'vision') {
                const cx = w / 2 + Math.sin(t) * (compact ? 22 : 28);
                const cy = (compact ? h / 2 : (h - 12) / 2) + Math.cos(t * 0.8) * (compact ? 5 : 12);
                const bw = compact ? 44 : 68;
                const bh = compact ? 24 : 44;
                ctx.strokeStyle = '#C9F46B';
                ctx.lineWidth = 1.5;
                ctx.strokeRect(cx - bw / 2, cy - bh / 2, bw, bh);
                ctx.fillStyle = 'rgba(201, 244, 107, 0.16)';
                ctx.fillRect(cx - bw / 2, cy - bh / 2, bw, bh);
            } else if (visualType === 'matrix') {
                const cols = compact ? 16 : 14;
                const rows = compact ? 3 : 5;
                const cell = compact ? 8 : 12;
                const gap = compact ? 3 : 4;
                const startX = (w - cols * (cell + gap)) / 2;
                const startY = compact ? (h - rows * (cell + gap)) / 2 : 20;

                for (let r = 0; r < rows; r++) {
                    for (let c = 0; c < cols; c++) {
                        const active = Math.sin(r * 1.3 + c * 0.7 + t * 2) > 0.45;
                        ctx.fillStyle = active ? '#C9F46B' : 'rgba(167, 255, 208, 0.15)';
                        ctx.fillRect(startX + c * (cell + gap), startY + r * (cell + gap), cell, cell);
                    }
                }
            } else {
                const lines = compact ? 2 : 3;
                const boxH = compact ? 11 : 16;
                const gapY = compact ? 16 : 26;
                const startY = compact ? 12 : 26;
                const padX = compact ? 20 : 36;

                for (let i = 0; i < lines; i++) {
                    const y = startY + i * gapY;
                    const pulse = Math.sin(t * 2 + i) > 0;
                    ctx.strokeStyle = pulse ? '#C9F46B' : 'rgba(167, 255, 208, 0.28)';
                    ctx.lineWidth = 1;
                    ctx.strokeRect(padX, y, w - padX * 2, boxH);
                    ctx.fillStyle = pulse ? '#C9F46B' : '#A7FFD0';
                    ctx.fillRect(padX + 6, y + (boxH - 4) / 2, 4, 4);
                }
            }
        }

        // 1. Live Generative Background (Topographic Dither Field + Multimedia Network Constellation)
        (function initAmbientBackground() {
            const canvas = document.getElementById('ambient-canvas');
            const ctx = canvas.getContext('2d');
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let w = 0, h = 0, t = 0;
            let mouse = { x: -9999, y: -9999, active: false };
            let nodes = [];

            function createNodes() {
                const count = Math.min(46, Math.max(22, Math.floor((w * h) / 36000)));
                nodes = [];
                for (let i = 0; i < count; i++) {
                    nodes.push({
                        x: Math.random() * w,
                        y: Math.random() * h,
                        vx: (Math.random() - 0.5) * 0.34,
                        vy: (Math.random() - 0.5) * 0.34,
                        r: Math.random() > 0.72 ? 2.2 : 1.4,
                        isPrimary: i % 3 === 0,
                        phase: Math.random() * Math.PI * 2
                    });
                }
            }

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
                createNodes();
            }

            window.addEventListener('resize', resize);
            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
                mouse.active = true;
            }, { passive: true });
            window.addEventListener('mouseleave', () => {
                mouse.active = false;
            });

            resize();

            function draw() {
                ctx.clearRect(0, 0, w, h);
                const isWs = body.classList.contains('workspace-active');

                // Layer A: Subtle Topographic Dot-Matrix Ripples
                const step = isWs ? 36 : 32;
                const pulseBoost = bgSignalPulse * 0.22;
                for (let y = 0; y < h; y += step) {
                    for (let x = 0; x < w; x += step) {
                        const wave = Math.sin(x * 0.0065 + t) * Math.cos(y * 0.0065 - t * 0.7);
                        if (wave > 0.32) {
                            let alpha = (wave - 0.32) * (isWs ? 0.32 : 0.42) + pulseBoost;
                            if (mouse.active) {
                                const dx = x - mouse.x;
                                const dy = y - mouse.y;
                                const distSq = dx * dx + dy * dy;
                                if (distSq < 36000) {
                                    alpha += (1 - distSq / 36000) * 0.24;
                                }
                            }
                            ctx.fillStyle = (x + y) % (step * 2) === 0
                                ? `rgba(201, 244, 107, ${Math.min(0.65, alpha)})`
                                : `rgba(167, 255, 208, ${Math.min(0.45, alpha * 0.72)})`;
                            ctx.fillRect(x, y, 2, 2);
                        }
                    }
                }

                // Layer B: Multimedia Network Constellation & Signal Pulses
                const maxLinkDist = isWs ? 145 : 175;
                const maxLinkDistSq = maxLinkDist * maxLinkDist;

                for (let i = 0; i < nodes.length; i++) {
                    const n = nodes[i];
                    if (!prefersReduced) {
                        n.x += n.vx * (1 + bgSignalPulse * 1.4);
                        n.y += n.vy * (1 + bgSignalPulse * 1.4);
                        if (n.x < -20) n.x = w + 20;
                        if (n.x > w + 20) n.x = -20;
                        if (n.y < -20) n.y = h + 20;
                        if (n.y > h + 20) n.y = -20;
                    }

                    // Connect nearby nodes
                    for (let j = i + 1; j < nodes.length; j++) {
                        const m = nodes[j];
                        const dx = n.x - m.x;
                        const dy = n.y - m.y;
                        const distSq = dx * dx + dy * dy;

                        if (distSq < maxLinkDistSq) {
                            const ratio = 1 - Math.sqrt(distSq) / maxLinkDist;
                            const lineAlpha = ratio * (isWs ? 0.16 : 0.22) + bgSignalPulse * ratio * 0.16;
                            ctx.beginPath();
                            ctx.moveTo(n.x, n.y);
                            ctx.lineTo(m.x, m.y);
                            ctx.strokeStyle = (n.isPrimary || m.isPrimary)
                                ? `rgba(201, 244, 107, ${lineAlpha})`
                                : `rgba(167, 255, 208, ${lineAlpha})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();

                            // Travelling data-packet spark along selected links
                            if (!prefersReduced && (i + j) % 5 === 0 && ratio > 0.35) {
                                const packetPos = (Math.sin(t * 1.4 + i + j) + 1) * 0.5;
                                const px = n.x + (m.x - n.x) * packetPos;
                                const py = n.y + (m.y - n.y) * packetPos;
                                ctx.fillStyle = `rgba(201, 244, 107, ${ratio * 0.75})`;
                                ctx.fillRect(px - 1.2, py - 1.2, 2.4, 2.4);
                            }
                        }
                    }

                    // Cursor proximity link
                    if (mouse.active) {
                        const mdx = n.x - mouse.x;
                        const mdy = n.y - mouse.y;
                        const mDistSq = mdx * mdx + mdy * mdy;
                        if (mDistSq < 32400) {
                            const mRatio = 1 - Math.sqrt(mDistSq) / 180;
                            ctx.beginPath();
                            ctx.moveTo(n.x, n.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `rgba(201, 244, 107, ${mRatio * 0.28})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }

                    // Draw node point
                    const twinkle = 0.55 + 0.45 * Math.sin(t * 2 + n.phase);
                    ctx.beginPath();
                    ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
                    ctx.fillStyle = n.isPrimary
                        ? `rgba(201, 244, 107, ${0.42 + twinkle * 0.45})`
                        : `rgba(167, 255, 208, ${0.32 + twinkle * 0.38})`;
                    ctx.fill();
                }

                // Expanding shockwave ring when switching modules
                if (bgSignalPulse > 0.01) {
                    const ringRadius = (1 - bgSignalPulse) * Math.max(w, h) * 0.65;
                    ctx.beginPath();
                    ctx.arc(isWs ? 148 : w * 0.5, isWs ? 27 : h * 0.4, ringRadius, 0, Math.PI * 2);
                    ctx.strokeStyle = `rgba(201, 244, 107, ${bgSignalPulse * 0.28})`;
                    ctx.lineWidth = 1.5;
                    ctx.stroke();
                    bgSignalPulse *= 0.94;
                } else {
                    bgSignalPulse = 0;
                }

                if (!prefersReduced) {
                    t += 0.015;
                }
                requestAnimationFrame(draw);
            }
            draw();
        })();

        // 2. Hero Topographic Dot-Wave
        (function initHeroWave() {
            const canvas = document.getElementById('hero-wave-canvas');
            const ctx = canvas.getContext('2d');
            let t = 0;

            function drawWave() {
                if (!body.classList.contains('workspace-active')) {
                    const rect = canvas.parentElement.getBoundingClientRect();
                    if (rect.width > 0 && (canvas.width !== Math.floor(rect.width) || canvas.height !== Math.floor(rect.height))) {
                        canvas.width = Math.floor(rect.width);
                        canvas.height = Math.floor(rect.height);
                    }
                    const w = canvas.width;
                    const h = canvas.height;
                    ctx.clearRect(0, 0, w, h);

                    const rows = 13;
                    const cols = 40;
                    const gx = w / cols;
                    const gy = h / rows;

                    for (let r = 2; r < rows - 2; r++) {
                        for (let c = 1; c < cols - 1; c++) {
                            const x = c * gx;
                            const offset = Math.sin(c * 0.24 + t + r * 0.45) * 8 + Math.cos(c * 0.12 - t * 0.8) * 4;
                            const y = r * gy + offset;
                            const intensity = (Math.sin(c * 0.2 + r * 0.5 + t) + 1) * 0.5;
                            ctx.fillStyle = intensity > 0.68
                                ? `rgba(201, 244, 107, ${0.35 + intensity * 0.5})`
                                : `rgba(167, 255, 208, ${0.14 + intensity * 0.28})`;
                            ctx.fillRect(x, y, 2.5, 2.5);
                        }
                    }
                    t += 0.022;
                }
                requestAnimationFrame(drawWave);
            }
            drawWave();
        })();

        // 3. Dynamic Schematic Canvases (Landing Spotlight + Workspace Sidepanel)
        (function initSchematics() {
            const spotlightCanvas = document.getElementById('schematic-canvas');
            const wsMiniCanvas = document.getElementById('ws-mini-canvas');
            let t = 0;

            function loop() {
                if (!body.classList.contains('workspace-active')) {
                    renderVisualOnCanvas(spotlightCanvas, activeVisualType, t);
                } else if (!shell.classList.contains('collapsed')) {
                    renderVisualOnCanvas(wsMiniCanvas, wsActiveVisualType, t);
                }
                t += 0.02;
                requestAnimationFrame(loop);
            }
            loop();
        })();
    </script>
</body>
</html>