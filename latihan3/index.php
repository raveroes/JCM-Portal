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
        $port = (($parsedUrl['scheme'] ?? 'https') === 'https') ? 443 : 80;
        $connection = @fsockopen($domain, $port, $errno, $errstr, 2);
        $latency = 0;

        if ($connection) {
            $latency = round((microtime(true) - $startTime) * 1000, 2); // milidetik (ms)
            fclose($connection);
        } else {
            $latency = -1; // Timeout / Gagal terhubung
        }

        // --- 2. DETEKSI HARDWARE & SERVER (Header Fingerprinting) ---
        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true); // Hanya ambil header
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $headersResponse = curl_exec($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        $serverHeader = $curlInfo['primary_ip'] ?? $ip;
        $httpCode = $curlInfo['http_code'] ?? 0;

        // Ekstrak Server Software dari Header
        preg_match('/Server: (.*)/i', (string)$headersResponse, $matches);
        $serverSoftware = $matches[1] ?? 'Unknown / Hidden';

        // --- 3. LOGIKA RULE-BASED ESTIMATOR HARDWARE & JARINGAN ---
        $aiScore = 100;
        $predictedHardware = "Standard Cloud Instance (2 vCPU, 4GB RAM)";
        $networkQuality = "Sangat Baik";

        if ($latency > 300 || $latency == -1) {
            $aiScore -= 40;
            $networkQuality = "Buruk / Kongesti Tinggi";
        } elseif ($latency > 150) {
            $aiScore -= 20;
            $networkQuality = "Sedang / Rata-rata";
        }

        // Prediksi hardware berdasarkan jenis web server / response time
        if (stripos($serverSoftware, 'cloudflare') !== false) {
            $predictedHardware = "Edge CDN Network (Distributed Proxy)";
        } elseif (stripos($serverSoftware, 'nginx') !== false && $latency < 50) {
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
        $error = "Domain tidak valid. Silakan masukkan URL yang benar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Network & Server Scanner</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between p-4 md:p-8">
    
    <div class="max-w-4xl mx-auto w-full">
        <!-- Header -->
        <header class="text-center my-8">
            <div class="inline-flex items-center justify-center p-3 bg-indigo-600/10 rounded-2xl mb-4 border border-indigo-500/20 text-indigo-400">
                <i class="fa-solid fa-network-wired text-2xl"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                AI Network & Server Scanner
            </h1>
            <p class="text-slate-400 text-sm md:text-base mt-2 max-w-lg mx-auto">
                Praktikum Jaringan Cerdas Multimedia: Analisis Jaringan & Estimasi Spesifikasi Server Target.
            </p>
        </header>

        <!-- Form Input -->
        <section class="bg-slate-900/80 backdrop-blur-xl p-4 md:p-6 rounded-2xl border border-slate-800 shadow-2xl mb-8">
            <form method="POST" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <input type="text" name="url" placeholder="Masukkan URL (Contoh: github.com)" required
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-10 pr-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">
                </div>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-indigo-500/20 transition duration-200 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Scan Target</span>
                </button>
            </form>
        </section>

        <!-- Pesan Error -->
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl mb-8 flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                <p class="text-sm font-medium"><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <!-- Hasil Analisis -->
        <?php if ($result): ?>
            <section class="bg-slate-900/80 backdrop-blur-xl rounded-2xl p-6 border border-slate-800 shadow-2xl space-y-6">
                <!-- Status Header -->
                <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-slate-800 pb-5 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Hasil Analisis Target</span>
                        <h2 class="text-2xl font-bold text-white flex items-center gap-2 mt-1">
                            <?= htmlspecialchars($result['domain']) ?>
                        </h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs px-3 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-slate-300 font-mono">
                            <i class="fa-solid fa-server mr-1.5 text-slate-500"></i>IP: <?= htmlspecialchars($result['ip']) ?>
                        </span>
                        <span class="text-xs px-3 py-1.5 rounded-full font-mono font-semibold <?= $result['http_code'] >= 200 && $result['http_code'] < 400 ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' ?>">
                            HTTP Status: <?= $result['http_code'] ?>
                        </span>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Card 1 -->
                    <div class="bg-slate-950/60 p-5 rounded-xl border border-slate-800/80">
                        <div class="flex justify-between items-center text-slate-400 text-xs font-medium mb-2">
                            <span>Latensi Jaringan</span>
                            <i class="fa-solid fa-bolt text-indigo-400"></i>
                        </div>
                        <p class="text-2xl font-bold text-white font-mono">
                            <?= $result['latency'] === -1 ? '<span class="text-rose-400">Timeout</span>' : $result['latency'] . ' <span class="text-xs text-slate-400 font-sans">ms</span>' ?>
                        </p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-slate-950/60 p-5 rounded-xl border border-slate-800/80">
                        <div class="flex justify-between items-center text-slate-400 text-xs font-medium mb-2">
                            <span>Kualitas Jaringan</span>
                            <i class="fa-solid fa-wifi text-amber-400"></i>
                        </div>
                        <p class="text-lg font-bold text-amber-300">
                            <?= htmlspecialchars($result['network_quality']) ?>
                        </p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-slate-950/60 p-5 rounded-xl border border-slate-800/80">
                        <div class="flex justify-between items-center text-slate-400 text-xs font-medium mb-2">
                            <span>Skor Kesehatan Server</span>
                            <i class="fa-solid fa-heart-pulse text-emerald-400"></i>
                        </div>
                        <p class="text-2xl font-bold text-emerald-400 font-mono">
                            <?= $result['ai_score'] ?> <span class="text-xs text-slate-500 font-sans">/ 100</span>
                        </p>
                    </div>
                </div>

                <!-- Hardware & Server Details -->
                <div class="bg-slate-950/60 p-5 rounded-xl border border-slate-800/80 space-y-4">
                    <h3 class="text-sm font-semibold text-indigo-400 flex items-center gap-2">
                        <i class="fa-solid fa-microchip"></i>
                        <span>Estimasi Server & Hardware (Rule-Based AI)</span>
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <span class="text-xs text-slate-400 block mb-1">Web Server Signature</span>
                            <p class="text-sm font-medium text-slate-200 bg-slate-900 px-3 py-2 rounded-lg border border-slate-800 font-mono">
                                <?= htmlspecialchars($result['server_software']) ?>
                            </p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block mb-1">Prediksi Kapasitas Hardware</span>
                            <p class="text-sm font-medium text-slate-200 bg-slate-900 px-3 py-2 rounded-lg border border-slate-800">
                                <?= htmlspecialchars($result['predicted_hardware']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="text-center text-xs text-slate-400 mt-12">
        <p>Praktikum Jaringan Cerdas Multimedia &copy; <?= date('Y') ?></p>
    </footer>

</body>
</html>