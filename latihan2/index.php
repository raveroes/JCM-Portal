<?php
// Inisialisasi variabel hasil
$result = null;
$error = null;
$rawInputUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInputUrl = trim($_POST['url'] ?? '');
    $targetUrl = $rawInputUrl;

    // Validasi URL sederhana
    if (!preg_match("~^(?:f|ht)tps?://~i", $targetUrl)) {
        $targetUrl = "https://" . $targetUrl;
    }

    $parsedUrl = parse_url($targetUrl);
    $domain = $parsedUrl['host'] ?? '';

    if ($domain) {
        // --- 1. DETEKSI JARINGAN (IP & Latensi) ---
        $ip = gethostbyname($domain);

        // Ukur latensi menggunakan fsockopen ke port 80/443
        $startTime = microtime(true);
        $port = (($parsedUrl['scheme'] ?? 'https') === 'https') ? 443 : 80;
        $connection = @fsockopen($domain, $port, $errno, $errstr, 2);
        $latency = 0;

        if ($connection) {
            $latency = round((microtime(true) - $startTime) * 1000, 2); // dalam milidetik (ms)
            fclose($connection);
        } else {
            $latency = -1; // Timeout / Gagal terhubung
        }

        // --- 2. DETEKSI HARDWARE & SERVER (Header Fingerprinting) ---
        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true); // Hanya ambil header agar cepat
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'PeakPath-NetworkScanner/1.0');
        $headersResponse = curl_exec($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        $httpCode = $curlInfo['http_code'] ?? 0;

        // Ekstrak Server Software dari Header
        preg_match('/Server:\s*(.*)/i', (string)$headersResponse, $matches);
        $serverSoftware = $matches[1] ?? 'Unknown / Hidden';

        // --- 3. LOGIKA "AI" / RULE-BASED ESTIMATOR HARDWARE & JARINGAN ---
        $aiScore = 100;
        $predictedHardware = "Standard Cloud Instance (2 vCPU, 4GB RAM)";
        $networkQuality = "Excellent";

        if ($latency > 300 || $latency == -1) {
            $aiScore -= 40;
            $networkQuality = "Poor / High Congestion";
        } elseif ($latency > 150) {
            $aiScore -= 20;
            $networkQuality = "Moderate / Average";
        }

        // Prediksi hardware berdasarkan jenis web server / response time
        if (stripos($serverSoftware, 'cloudflare') !== false) {
            $predictedHardware = "Edge CDN Network (Distributed Proxy)";
        } elseif (stripos($serverSoftware, 'nginx') !== false && $latency < 50 && $latency >= 0) {
            $predictedHardware = "High-Performance Dedicated Server (SSD, Optimized RAM)";
        } elseif ($httpCode >= 400 || $httpCode === 0) {
            $aiScore -= 30;
            $predictedHardware = "Server Down / Restricted Access";
        }

        $result = [
            'domain' => $domain,
            'ip' => $ip,
            'latency' => $latency,
            'http_code' => $httpCode,
            'server_software' => trim($serverSoftware),
            'ai_score' => max(0, $aiScore),
            'network_quality' => $networkQuality,
            'predicted_hardware' => $predictedHardware
        ];
    } else {
        $error = "Domain tidak valid. Silakan masukkan URL atau nama domain yang benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Network &amp; Server Scanner — PeakPath</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        }
        * {
            box-sizing: border-box;
        }
        body {
            background-color: var(--background);
            color: var(--text-primary);
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        .font-mono-display {
            font-family: 'IBM Plex Mono', monospace;
        }
        .font-serif-body {
            font-family: 'Instrument Serif', Georgia, serif;
        }
        .peak-card {
            background-color: var(--surface);
            color: #03110E;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid rgba(201, 244, 107, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .btn-primary-pill {
            background-color: var(--primary);
            color: var(--secondary);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            border-radius: 9999px;
            border: 1px solid #03110E;
            transition: background-color 0.25s ease, transform 0.25s ease;
        }
        .btn-primary-pill:hover {
            background-color: var(--accent);
            transform: translateY(-1px);
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal {
            animation: fadeSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body class="min-h-screen relative selection:bg-[#C9F46B] selection:text-black">
    <!-- Atmospheric Dither Background -->
    <canvas id="peakpath-canvas" class="fixed inset-0 w-full h-full pointer-events-none z-0 opacity-35"></canvas>

    <div class="relative z-10 max-w-5xl mx-auto px-6">
        <!-- Top Navigation Bar -->
        <header class="pt-8 pb-6 flex items-center justify-between border-b border-[#27272A]">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#C9F46B] shadow-[0_0_12px_#C9F46B]"></span>
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] tracking-wider uppercase text-white">
                    DIAGNOSTICS // NETWORK SCANNER
                </span>
            </div>
            <a href="latihan.html" class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-4 py-2 rounded-full border border-[#27272A] text-[#A7FFD0] hover:border-[#C9F46B] hover:text-[#C9F46B] transition">
                RANDOM AI QUIZ &rarr;
            </a>
        </header>

        <!-- Hero Section (80px vertical rhythm) -->
        <section class="py-[80px] reveal">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#27272A] bg-[#03110E]/80 mb-6">
                <span class="w-2 h-2 rounded-full bg-[#A7FFD0]"></span>
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] text-[#A7FFD0] uppercase">
                    Modul 02 // Jaringan Cerdas Multimedia
                </span>
            </div>
            <h1 class="font-mono-display text-4xl sm:text-5xl md:text-[64px] font-medium leading-[1.04] tracking-normal text-white max-w-4xl">
                AI Network &amp; <span class="text-[#C9F46B]">Server Scanner.</span>
            </h1>
            <p class="font-serif-body text-xl sm:text-2xl text-[#A1A1AA] max-w-2xl mt-5 leading-relaxed">
                Inspeksi latensi koneksi TCP, resolusi alamat IP, tanda tangan web server, dan estimasi kapasitas infrastruktur target.
            </p>
        </section>

        <!-- Main Workspace -->
        <main class="pb-[80px] space-y-6">
            <!-- Input Card -->
            <section class="peak-card reveal">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-[#03110E]/15">
                    <span class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#C9F46B]">
                        TARGET ENDPOINT
                    </span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono-display text-[11px] text-[#03110E]/65">CONTOH:</span>
                        <button type="button" onclick="fillDomain('github.com')"
                            class="font-mono-display text-[11px] font-semibold px-2.5 py-1 rounded-[8px] border border-[#03110E]/25 text-[#03110E] hover:bg-[#03110E] hover:text-[#F6F0DD] transition cursor-pointer">
                            github.com
                        </button>
                        <button type="button" onclick="fillDomain('google.com')"
                            class="font-mono-display text-[11px] font-semibold px-2.5 py-1 rounded-[8px] border border-[#03110E]/25 text-[#03110E] hover:bg-[#03110E] hover:text-[#F6F0DD] transition cursor-pointer">
                            google.com
                        </button>
                    </div>
                </div>

                <form id="scanner-form" method="POST" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <label for="url-input" class="sr-only">URL atau Domain Target</label>
                        <input id="url-input" type="text" name="url"
                            value="<?= htmlspecialchars($rawInputUrl, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Masukkan domain atau URL (misal: github.com)" required
                            class="w-full px-4 py-3 bg-white/85 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-mono-display text-sm focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]">
                    </div>
                    <button id="scan-btn" type="submit"
                        class="btn-primary-pill px-7 py-3.5 uppercase whitespace-nowrap cursor-pointer">
                        SCAN TARGET &rarr;
                    </button>
                </form>
            </section>

            <?php if ($error): ?>
                <div class="rounded-[16px] p-5 bg-red-950/60 border border-red-400/35 text-red-200 flex items-center gap-3 reveal">
                    <span class="font-mono-display text-[12px] font-semibold uppercase px-2.5 py-1 rounded-full bg-red-900 text-red-100">
                        ERR // INVALID
                    </span>
                    <span class="font-serif-body text-lg"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Hasil Analisis -->
            <?php if ($result): ?>
                <section class="peak-card reveal" style="animation-delay: 90ms;">
                    <!-- Result Header -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 mb-6 border-b border-[#03110E]/15">
                        <div>
                            <span class="inline-block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#A7FFD0] mb-2">
                                DIAGNOSTIC REPORT // LIVE
                            </span>
                            <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] break-all">
                                <?= htmlspecialchars($result['domain']) ?>
                            </h2>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono-display text-[12px] font-semibold px-3.5 py-1.5 rounded-[8px] bg-[#03110E] text-white">
                                IP: <?= htmlspecialchars($result['ip']) ?>
                            </span>
                            <span class="font-mono-display text-[12px] font-semibold px-3.5 py-1.5 rounded-[8px] bg-[#03110E] text-[#C9F46B]">
                                HTTP <?= (int)$result['http_code'] ?>
                            </span>
                        </div>
                    </div>

                    <!-- Metric Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-[#03110E] text-white p-5 rounded-[8px] border border-[#27272A]">
                            <span class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#A1A1AA]">
                                LATENSI JARINGAN
                            </span>
                            <p class="font-mono-display text-2xl sm:text-3xl font-medium text-[#C9F46B] mt-2">
                                <?= $result['latency'] === -1 ? 'TIMEOUT' : $result['latency'] . ' <span class="text-xs text-[#A1A1AA]">ms</span>' ?>
                            </p>
                        </div>

                        <div class="bg-[#03110E] text-white p-5 rounded-[8px] border border-[#27272A]">
                            <span class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#A1A1AA]">
                                KUALITAS JARINGAN (AI)
                            </span>
                            <p class="font-mono-display text-lg sm:text-xl font-medium text-[#A7FFD0] mt-2.5 leading-snug">
                                <?= htmlspecialchars($result['network_quality']) ?>
                            </p>
                        </div>

                        <div class="bg-[#03110E] text-white p-5 rounded-[8px] border border-[#27272A]">
                            <span class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#A1A1AA]">
                                SKOR KESEHATAN
                            </span>
                            <p class="font-mono-display text-2xl sm:text-3xl font-medium text-white mt-2">
                                <?= (int)$result['ai_score'] ?> <span class="text-xs text-[#A1A1AA]">/ 100</span>
                            </p>
                        </div>
                    </div>

                    <!-- System Info Box -->
                    <div class="bg-white/65 border border-[#03110E]/15 rounded-[16px] p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E]">
                                ESTIMASI SERVER &amp; HARDWARE (RULE-BASED AI)
                            </h3>
                            <span class="w-2 h-2 rounded-full bg-[#03110E]"></span>
                        </div>

                        <div class="divide-y divide-[#03110E]/15">
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-serif-body text-lg text-[#03110E]/75">Web Server Signature</span>
                                <span class="font-mono-display text-sm font-semibold text-[#03110E]">
                                    <?= htmlspecialchars($result['server_software']) ?>
                                </span>
                            </div>
                            <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-serif-body text-lg text-[#03110E]/75">Prediksi Kapasitas Hardware</span>
                                <span class="font-mono-display text-xs font-semibold px-3 py-1 rounded-full bg-[#03110E] text-[#C9F46B]">
                                    <?= htmlspecialchars($result['predicted_hardware']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </main>
    </div>

    <script>
        function fillDomain(domain) {
            const input = document.getElementById('url-input');
            input.value = domain;
            input.focus();
        }

        (function () {
            const form = document.getElementById('scanner-form');
            const btn  = document.getElementById('scan-btn');

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'MEMINDAI TARGET...';
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });

            // Atmospheric Dither Background
            const canvas = document.getElementById('peakpath-canvas');
            if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const ctx = canvas.getContext('2d');
            let w, h, t = 0;

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            function draw() {
                ctx.clearRect(0, 0, w, h);
                const step = 28;
                for (let x = 0; x < w; x += step) {
                    for (let y = 0; y < h; y += step) {
                        const wave = Math.sin(x * 0.004 + t) * Math.cos(y * 0.004 - t * 0.8);
                        if (wave > 0.25) {
                            ctx.fillStyle = wave > 0.65 ? '#C9F46B' : '#A7FFD0';
                            ctx.globalAlpha = (wave - 0.25) * 0.35;
                            ctx.fillRect(x, y, 2, 2);
                        }
                    }
                }
                t += 0.015;
                requestAnimationFrame(draw);
            }
            draw();
        })();
    </script>
</body>
</html>