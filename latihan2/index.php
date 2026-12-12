<?php
// Inisialisasi variabel hasil
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUrl = trim($_POST['url'] ?? '');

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
        $port = ($parsedUrl['scheme'] === 'https') ? 443 : 80;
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
        $headersResponse = curl_exec($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        $serverHeader = $curlInfo['primary_ip'] ?? $ip;
        $httpCode = $curlInfo['http_code'] ?? 0;

        // Ekstrak Server Software dari Header
        preg_match('/Server: (.*)/i', $headersResponse, $matches);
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
        } elseif (stripos($serverSoftware, 'nginx') !== false && $latency < 50) {
            $predictedHardware = "High-Performance Dedicated Server (SSD, Optimized RAM)";
        } elseif ($httpCode >= 400) {
            $aiScore -= 30;
            $predictedHardware = "Server Down / Restricted Access";
        }

        $result = [
            'domain' => $domain,
            'ip' => $ip,
            'latency' => $latency,
            'http_code' => $httpCode,
            'server_software' => trim($serverSoftware),
            'ai_score' => $aiScore,
            'network_quality' => $networkQuality,
            'predicted_hardware' => $predictedHardware
        ];
    } else {
        $error = "Domain tidak valid. Silakan masukkan URL yang benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Web Network & Server Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen p-4 md:p-8 relative overflow-x-hidden">

    <!-- Glowing Background Ambient -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-3xl mx-auto relative z-10">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 rounded-full text-cyan-400 text-xs font-semibold uppercase tracking-wider mb-3">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span> Network Diagnostics
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-zinc-100 via-zinc-300 to-cyan-400 bg-clip-text text-transparent tracking-tight">
                AI Network & Server Scanner
            </h1>
            <p class="text-zinc-400 text-sm mt-1">Praktikum Jaringan Cerdas Multimedia: Deteksi Jaringan & Hardware Server Target via PHP.</p>
        </div>

        <!-- Form Input -->
        <form method="POST" class="bg-zinc-900/80 border border-zinc-800/80 p-3 md:p-4 rounded-2xl shadow-xl mb-8 flex flex-col md:flex-row gap-3 backdrop-blur-md">
            <div class="relative flex-1">
                <input type="text" name="url" placeholder="Contoh: github.com atau google.com" required
                       class="w-full bg-zinc-950/80 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 text-sm transition">
            </div>
            <button type="submit" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-zinc-950 font-bold px-6 py-3 rounded-xl transition duration-200 text-sm shadow-lg shadow-cyan-500/20 active:scale-[0.98] cursor-pointer">
                Scan Target
            </button>
        </form>

        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-300 p-4 rounded-xl mb-6 text-sm flex items-center gap-3">
                <span>⚠️</span> <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Hasil Analisis -->
        <?php if ($result): ?>
            <div class="bg-zinc-900/80 border border-zinc-800/80 rounded-2xl p-6 shadow-2xl space-y-6 backdrop-blur-md">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 border-b border-zinc-800/80 pb-4">
                    <div>
                        <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Target Domain</span>
                        <h2 class="text-xl font-bold text-cyan-400"><?= htmlspecialchars($result['domain']) ?></h2>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="px-2.5 py-1 bg-zinc-950 border border-zinc-800 rounded-md text-zinc-400 font-mono">IP: <?= $result['ip'] ?></span>
                        <span class="px-2.5 py-1 bg-zinc-950 border border-zinc-800 rounded-md text-emerald-400 font-mono font-semibold">HTTP <?= $result['http_code'] ?></span>
                    </div>
                </div>

                <!-- Metric Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-zinc-950/60 p-4 rounded-xl border border-zinc-800/80">
                        <span class="text-xs text-zinc-400 font-medium">Latensi Jaringan</span>
                        <p class="text-2xl font-bold text-cyan-300 mt-1 font-mono">
                            <?= $result['latency'] === -1 ? 'Timeout' : $result['latency'] . ' <span class="text-xs text-zinc-500 font-sans">ms</span>' ?>
                        </p>
                    </div>
                    <div class="bg-zinc-950/60 p-4 rounded-xl border border-zinc-800/80">
                        <span class="text-xs text-zinc-400 font-medium">Kualitas Jaringan (AI)</span>
                        <p class="text-lg font-bold text-amber-300 mt-1">
                            <?= $result['network_quality'] ?>
                        </p>
                    </div>
                    <div class="bg-zinc-950/60 p-4 rounded-xl border border-zinc-800/80">
                        <span class="text-xs text-zinc-400 font-medium">Skor Kesehatan</span>
                        <p class="text-2xl font-bold text-emerald-400 mt-1 font-mono">
                            <?= $result['ai_score'] ?> <span class="text-xs text-zinc-500 font-sans">/ 100</span>
                        </p>
                    </div>
                </div>

                <!-- System Info Box -->
                <div class="bg-zinc-950/60 p-5 rounded-xl border border-zinc-800/80 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-cyan-400">Estimasi Server & Hardware (Rule-Based AI)</h3>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-zinc-800/40 pb-2">
                            <span class="text-zinc-400">Web Server Signature:</span>
                            <span class="font-mono text-zinc-200 font-semibold"><?= htmlspecialchars($result['server_software']) ?></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-1">
                            <span class="text-zinc-400">Prediksi Kapasitas Hardware:</span>
                            <span class="font-medium text-emerald-300"><?= $result['predicted_hardware'] ?></span>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>

    </div>
</body>
</html>