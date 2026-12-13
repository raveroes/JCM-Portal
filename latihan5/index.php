<?php
session_start();

// ===========================================================================
// 1. DAFTAR TARGET OBJEK GAME (Kata kunci AI & Label Bahasa Indonesia)
// ===========================================================================
$daftar_target = [
    'cat'                => 'Kucing',
    'dog'                => 'Anjing',
    'banana'             => 'Pisang',
    'sports car'         => 'Mobil Balap / Mobil',
    'coffee mug'         => 'Cangkir Kopi',
    'laptop'             => 'Laptop / Komputer',
    'acoustic guitar'    => 'Gitar',
    'cellular telephone' => 'Handphone / HP',
    'water bottle'       => 'Botol Minum'
];

// Logika Acak Target: Jika tombol "Ganti Misi" diklik ATAU target belum ada di session
if (isset($_GET['reset']) || !isset($_SESSION['target_key'])) {
    $random_key = array_rand($daftar_target);
    $_SESSION['target_key']   = $random_key;
    $_SESSION['target_label'] = $daftar_target[$random_key];

    // Redirect sederhana untuk membersihkan query string ?reset=1
    if (isset($_GET['reset'])) {
        header("Location: index.php");
        exit;
    }
}

$target_key   = $_SESSION['target_key'];   // Keyword Bahasa Inggris untuk AI
$target_label = $_SESSION['target_label']; // Label Tampilan Bahasa Indonesia

$message = "";
$status = "";

// ===========================================================================
// 2. LOGIKA VALIDASI GAME PADA BACKEND PHP
// ===========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ai_label'])) {
    $detected_label = strtolower(trim($_POST['ai_label']));
    $confidence = isset($_POST['ai_confidence']) ? $_POST['ai_confidence'] : '0';

    if (!empty($detected_label)) {
        // Pengecekan kecocokan keyword target pada hasil AI
        if (stripos($detected_label, $target_key) !== false || stripos($detected_label, explode(' ', $target_key)[0]) !== false) {
            $status = "success";
            $message = "BERHASIL! AI mendeteksi " . strtoupper($detected_label) . " dengan keyakinan " . $confidence . "%!";

            // Otomatis acak target baru untuk ronde berikutnya setelah berhasil
            $random_key = array_rand($daftar_target);
            $_SESSION['target_key']   = $random_key;
            $_SESSION['target_label'] = $daftar_target[$random_key];
        } else {
            $status = "danger";
            $message = "SALAH! Gambar terdeteksi sebagai '" . strtoupper($detected_label) . "', padahal targetnya adalah " . strtoupper($target_label) . ".";
        }
    } else {
        $status = "warning";
        $message = "AI tidak menemukan objek yang dikenali pada gambar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game AI Vision - PeakPath Design</title>
    
    <!-- Pustaka AI TensorFlow.js & MobileNet -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <!-- Google Fonts: IBM Plex Mono & Instrument Serif (PeakPath Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <style>
        /* =================================================================
           PEAKPATH DESIGN TOKENS 
           ================================================================= */
        :root {
            --color-primary: #C9F46B;
            --color-secondary: #000000;
            --color-accent: #A7FFD0;
            --color-bg: #03110E;
            --color-surface: #F6F0DD;
            --color-text-primary: #FFFFFF;
            --color-text-secondary: #A1A1AA;
            --color-border: #27272A;

            --font-display: "IBM Plex Mono", monospace;
            --font-body: "Instrument Serif", serif;
            --font-label: "IBM Plex Mono", monospace;

            --space-base: 8px;
            --space-gap: 16px;
            --space-card: 24px;
            --space-section: 80px;

            --radius-card: 16px;
            --radius-control: 8px;
            --radius-pill: 9999px;
        }

        * { box-sizing: border-box; }

        /* Background & Atmospheric Effect */
        body { 
            background-color: var(--color-bg); 
            color: var(--color-text-primary); 
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
            margin: 0; 
            padding: var(--space-section) 20px;
            position: relative;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Ambient Glow to simulate WebGL/Atmospheric layer */
        body::before {
            content: "";
            position: absolute;
            top: -20%; left: -10%;
            width: 70vw; height: 70vw;
            background: radial-gradient(circle, rgba(201,244,107,0.08) 0%, rgba(3,17,14,0) 70%);
            z-index: -1;
            animation: floatGlow 15s ease-in-out infinite alternate;
            pointer-events: none;
        }
        body::after {
            content: "";
            position: absolute;
            bottom: -20%; right: -10%;
            width: 60vw; height: 60vw;
            background: radial-gradient(circle, rgba(167,255,208,0.05) 0%, rgba(3,17,14,0) 70%);
            z-index: -1;
            animation: floatGlow 20s ease-in-out infinite alternate-reverse;
            pointer-events: none;
        }

        @keyframes floatGlow {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(5%, 10%) scale(1.1); }
        }

        .container { 
            max-width: 540px; 
            margin: auto; 
            position: relative;
            z-index: 1;
        }

        /* Typography */
        h1, h2, h3 {
            font-family: var(--font-display);
            font-weight: 500;
            margin: 0;
            color: var(--color-text-primary);
        }
        
        h2 { 
            font-size: 42px; /* Scaled down slightly from 64px for mobile/container fit */
            line-height: 1.04;
            letter-spacing: -1px;
            margin-bottom: var(--space-base); 
        }

        .subtitle { 
            color: var(--color-text-secondary); 
            font-size: 18px; /* Instrument Serif looks smaller, so bumping it up slightly */
            margin-bottom: 48px; 
        }

        /* Cards */
        .card { 
            background: rgba(246, 240, 221, 0.03); /* Subtle glass adaptation to keep text readable */
            backdrop-filter: blur(12px);
            border: 1px solid var(--color-border); 
            border-radius: var(--radius-card); 
            padding: var(--space-card); 
            margin-bottom: var(--space-gap); 
            transition: border-color 0.3s ease;
        }
        .card:hover {
            border-color: rgba(255,255,255,0.2);
        }

        /* Mission Specifics */
        .mission-label {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--color-accent);
            margin-bottom: 12px;
            display: block;
        }

        .target-display {
            font-family: var(--font-display);
            font-size: 32px;
            margin-bottom: 8px;
            color: var(--color-primary);
        }

        .ai-keyword {
            font-family: var(--font-label);
            background: var(--color-secondary);
            color: var(--color-text-secondary);
            padding: 4px 8px;
            border-radius: var(--radius-control);
            border: 1px solid var(--color-border);
            font-size: 12px;
        }

        /* Buttons */
        .btn-pill, .btn-primary { 
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-pill {
            background: var(--color-secondary);
            color: var(--color-text-primary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-pill);
            padding: 10px 20px;
            margin-top: 24px;
        }
        .btn-pill:hover { background: var(--color-border); }

        .btn-primary {
            background: var(--color-primary);
            color: var(--color-secondary);
            border-radius: var(--radius-control); /* Uses control radius for forms per spec */
            padding: 14px 24px;
            width: 100%;
            margin-top: 24px;
            font-size: 14px;
        }
        .btn-primary:hover:not(:disabled) {
            background: var(--color-accent);
            transform: translateY(-2px);
        }
        .btn-primary:disabled { 
            background: var(--color-border); 
            color: var(--color-text-secondary); 
            cursor: not-allowed; 
        }

        /* Form Elements */
        label {
            font-family: var(--font-label);
            font-size: 12px;
            color: var(--color-text-secondary);
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
        }

        input[type="file"] {
            font-family: var(--font-body);
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            color: var(--color-text-primary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-secondary);
            cursor: pointer;
            transition: border-color 0.3s;
        }
        input[type="file"]::-webkit-file-upload-button {
            font-family: var(--font-label);
            background: var(--color-surface);
            color: var(--color-secondary);
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 12px;
            font-weight: 600;
        }
        input[type="file"]:hover { border-color: var(--color-text-secondary); }

        #preview { 
            max-height: 250px; 
            display: none; 
            margin: 24px auto 0; 
            border-radius: var(--radius-control); 
            width: 100%;
            object-fit: cover;
            border: 1px solid var(--color-border);
        }

        #loading_status { 
            font-family: var(--font-label);
            font-size: 12px; 
            color: var(--color-primary); 
            display: none; 
            margin-top: 16px;
            text-align: center;
            letter-spacing: 1px;
            animation: blink 1.5s infinite;
        }

        /* Result Alerts */
        .result-card {
            border-radius: var(--radius-card); 
            padding: 20px; 
            margin-top: 24px; 
            font-family: var(--font-body);
            font-size: 18px;
        }
        .result-card h4 { 
            font-family: var(--font-label);
            font-size: 12px; 
            margin: 0 0 8px 0; 
            text-transform: uppercase;
        }
        .result-card.success { 
            background: rgba(201,244,107,0.1); 
            border: 1px solid var(--color-primary); 
            color: var(--color-primary);
        }
        .result-card.danger { 
            background: rgba(255,100,100,0.1); 
            border: 1px solid #FF6464; 
            color: #FF6464;
        }
        .result-card.warning { 
            background: rgba(246,240,221,0.1); 
            border: 1px solid var(--color-surface); 
            color: var(--color-surface);
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body>

    <main class="container">
        <h2>Vision AI</h2>
        <p class="subtitle">PeakPath Environment &middot; Client-Side Object Detection</p>

        <!-- Box Target Misi Acak -->
        <div class="card">
            <span class="mission-label">Current Objective</span>
            <div class="target-display">
                <?php echo strtoupper($target_label); ?>
            </div>
            <p style="margin: 0; color: var(--color-text-secondary); font-family: var(--font-body); font-size: 16px;">
                Required signature: <span class="ai-keyword"><?php echo $target_key; ?></span>
            </p>

            <a href="index.php?reset=1" class="btn-pill">Refresh Target</a>
        </div>

        <!-- Form Upload -->
        <div class="card">
            <form id="game_form" action="" method="POST">
                <div>
                    <label for="image_input">Upload Image Data</label>
                    <input type="file" id="image_input" accept="image/*" onchange="processImage(event)" required>
                </div>

                <img id="preview" src="#" alt="Preview">
                <p id="loading_status">INITIALIZING NEURAL NET...</p>

                <input type="hidden" name="ai_label" id="ai_label">
                <input type="hidden" name="ai_confidence" id="ai_confidence">

                <button type="submit" id="submit_btn" class="btn-primary" disabled>Analyze Image</button>
            </form>
        </div>

        <!-- Alert Hasil -->
        <?php if (!empty($message)): ?>
            <div class="result-card <?php echo $status; ?>">
                <h4>Analysis Result</h4>
                <p style="margin: 0;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>
    </main>

    <script>
        let model = null;

        async function loadModel() {
            model = await mobilenet.load();
            console.log("Model AI MobileNet Siap!");
        }
        loadModel();

        async function processImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('preview');
            const loading = document.getElementById('loading_status');
            const submitBtn = document.getElementById('submit_btn');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (!model) {
                alert("Model AI masih dimuat, mohon tunggu sebentar...");
                return;
            }

            loading.style.display = 'block';
            submitBtn.disabled = true;
            submitBtn.textContent = 'PROCESSING...';

            preview.onload = async () => {
                const predictions = await model.classify(preview);
                loading.style.display = 'none';

                if (predictions.length > 0) {
                    const topPrediction = predictions[0];
                    document.getElementById('ai_label').value = topPrediction.className;
                    document.getElementById('ai_confidence').value = Math.round(topPrediction.probability * 100);

                    submitBtn.disabled = false;
                    submitBtn.textContent = 'ANALYZE IMAGE';
                }
            };
        }
    </script>
</body>
</html>