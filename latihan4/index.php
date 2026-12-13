<?php
// ==========================================================================
// LOGIKA PEMROSESAN TEXT-TO-SPEECH (TTS) VIA PHP
// ==========================================================================

$text_to_speak = "";
$audio_base64  = "";
$message       = "";
$status        = "";

// Preset kata untuk latihan Flashcard Suara
$flashcards = [
    "Selamat datang di praktikum Jaringan Cerdas Multimedia berbasis PHP.",
    "Kecerdasan buatan mampu mengubah teks menjadi suara secara otomatis.",
    "PHP mengolah data biner audio dan mengirimkannya ke antarmuka web.",
    "Multimedia interaktif meningkatkan efektivitas proses pembelajaran."
];

// Proses saat form dikirimkan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['custom_text'])) {
        $text_to_speak = trim($_POST['custom_text']);
    } elseif (!empty($_POST['flashcard_text'])) {
        $text_to_speak = trim($_POST['flashcard_text']);
    }

    if (!empty($text_to_speak)) {
        $language = "id";
        $encoded_text = urlencode($text_to_speak);

        $tts_url = "https://translate.google.com/translate_tts?ie=UTF-8&q={$encoded_text}&tl={$language}&client=tw-ob";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $tts_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');

        $audio_binary = curl_exec($ch);
        $http_code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200 && !empty($audio_binary)) {
            $audio_base64 = 'data:audio/mp3;base64,' . base64_encode($audio_binary);
            $status  = "success";
            $message = "AUDIO BERHASIL DISINTESIS.";
        } else {
            $status  = "danger";
            $message = "Gagal mengambil data suara dari server TTS (HTTP Status: {$http_code}).";
        }
    } else {
        $status  = "warning";
        $message = "Silakan masukkan teks atau pilih salah satu Flashcard terlebih dahulu.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TTS Studio — PeakPath</title>

    <!-- Google Fonts: IBM Plex Mono & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #C9F46B;
            --color-secondary: #03110E;
            --color-accent: #A7FFD0;
            --color-bg: #03110E;
            --color-surface: #F6F0DD;
            --color-text-primary: #FFFFFF;
            --color-text-secondary: #A1A1AA;
            --color-border: #27272A;

            --font-mono: 'IBM Plex Mono', monospace;
            --font-sans: 'Plus Jakarta Sans', sans-serif;

            --rounded-card: 16px;
            --rounded-control: 8px;
            --rounded-pill: 9999px;

            --spacing-gap: 16px;
            --spacing-card-padding: 24px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--color-bg);
            color: var(--color-text-primary);
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 16px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Ambient Glow Layer */
        body::before {
            content: "";
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(201, 244, 107, 0.08) 0%, rgba(3, 17, 14, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            width: 100%;
            max-width: 720px;
            position: relative;
            z-index: 1;
        }

        header {
            margin-bottom: 40px;
        }

        .pill-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: var(--color-primary);
            background: rgba(201, 244, 107, 0.08);
            border: 1px solid rgba(201, 244, 107, 0.2);
            padding: 6px 14px;
            border-radius: var(--rounded-pill);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        h1 {
            font-family: var(--font-mono);
            font-size: 40px;
            font-weight: 500;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--color-text-primary);
            margin-bottom: 12px;
        }

        p.subtitle {
            font-family: var(--font-sans);
            font-size: 16px;
            color: var(--color-text-secondary);
            font-weight: 400;
        }

        .section-label {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--color-text-secondary);
            margin-bottom: 16px;
        }

        /* Flashcard Grid */
        .flashcard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-gap);
            margin-bottom: 32px;
        }

        .flashcard-form {
            display: block;
            height: 100%;
        }

        .flashcard-btn {
            width: 100%;
            height: 100%;
            text-align: left;
            background-color: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--rounded-card);
            padding: var(--spacing-card-padding);
            color: #1a202c;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .flashcard-btn:hover {
            transform: translateY(-2px);
            border-color: var(--color-primary);
            box-shadow: 0 8px 24px rgba(201, 244, 107, 0.15);
        }

        .card-meta {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Input Form */
        .input-card {
            background: rgba(39, 39, 42, 0.3);
            border: 1px solid var(--color-border);
            border-radius: var(--rounded-card);
            padding: var(--spacing-card-padding);
            margin-bottom: 24px;
        }

        textarea {
            width: 100%;
            background: var(--color-bg);
            border: 1px solid var(--color-border);
            border-radius: var(--rounded-control);
            padding: 16px;
            color: var(--color-text-primary);
            font-family: var(--font-sans);
            font-size: 15px;
            line-height: 1.6;
            resize: vertical;
            min-height: 110px;
            outline: none;
            transition: border-color 0.2s ease;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        textarea:focus {
            border-color: var(--color-primary);
        }

        textarea::placeholder {
            color: var(--color-text-secondary);
        }

        .btn-primary {
            width: 100%;
            background-color: var(--color-primary);
            color: var(--color-secondary);
            border: none;
            border-radius: var(--rounded-control);
            padding: 14px 24px;
            font-family: var(--font-mono);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .btn-primary:hover {
            background-color: var(--color-accent);
            transform: translateY(-1px);
        }

        /* Output / Audio Card */
        .output-card {
            background-color: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--rounded-card);
            padding: var(--spacing-card-padding);
            color: #1a202c;
            margin-top: 24px;
        }

        .status-msg {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-msg.success { color: #15803D; }
        .status-msg.danger { color: #B91C1C; }
        .status-msg.warning { color: #B45309; }

        .active-quote {
            font-family: var(--font-sans);
            font-size: 16px;
            font-weight: 500;
            font-style: italic;
            margin-bottom: 20px;
            padding-left: 14px;
            border-left: 3px solid var(--color-secondary);
            color: #2d3748;
        }

        audio {
            width: 100%;
            height: 40px;
            border-radius: var(--rounded-control);
        }
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body>

    <main class="container">
        <header>
            <div class="pill-tag">PeakPath Engine</div>
            <h1>Synthesize Speech</h1>
            <p class="subtitle">Ubah teks menjadi narasi suara interaktif berbasis PHP & Google TTS.</p>
        </header>

        <section>
            <div class="section-label">Preset Flashcard</div>
            <div class="flashcard-grid">
                <?php foreach ($flashcards as $index => $card_text): ?>
                    <form action="" method="POST" class="flashcard-form">
                        <input type="hidden" name="flashcard_text" value="<?php echo htmlspecialchars($card_text); ?>">
                        <button type="submit" class="flashcard-btn">
                            <span class="card-meta">Kartu #<?php echo sprintf('%02d', $index + 1); ?></span>
                            <span>"<?php echo htmlspecialchars($card_text); ?>"</span>
                        </button>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="input-card">
            <div class="section-label">Input Teks Bebas</div>
            <form action="" method="POST">
                <textarea name="custom_text" placeholder="Ketik kalimat atau paragraf di sini..."><?php echo htmlspecialchars($text_to_speak); ?></textarea>
                <button type="submit" class="btn-primary">Generasi Suara</button>
            </form>
        </section>

        <?php if (!empty($message)): ?>
            <div class="output-card">
                <div class="status-msg <?php echo $status; ?>">
                    ● <?php echo htmlspecialchars($message); ?>
                </div>

                <?php if (!empty($audio_base64)): ?>
                    <p class="active-quote">"<?php echo htmlspecialchars($text_to_speak); ?>"</p>
                    <audio controls autoplay>
                        <source src="<?php echo $audio_base64; ?>" type="audio/mp3">
                        Browser Anda tidak mendukung elemen pemutar audio.
                    </audio>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>