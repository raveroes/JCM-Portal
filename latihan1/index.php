<?php
include 'koneksi.php';

$message = "";

// Upload logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['media_file'])) {
    $title = trim($_POST['title']);
    $file = $_FILES['media_file'];

    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];

    $allowedImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedAudio = ['mp3', 'wav', 'ogg'];

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileError === 0) {
        if (in_array($fileExt, array_merge($allowedImage, $allowedAudio))) {
            if ($fileSize <= 5 * 1024 * 1024) {
                $newFileName = uniqid('media_', true) . '.' . $fileExt;
                $uploadDir = 'uploads/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileDestination = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    $stmt = $pdo->prepare("INSERT INTO assets (title, file_name, file_type, file_size) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$title, $newFileName, $fileExt, $fileSize]);
                    $message = "<div class='toast success'><span>[SYS_OK]</span> Aset multimedia berhasil diunggah!</div>";
                } else {
                    $message = "<div class='toast error'><span>[ERR_500]</span> Gagal mengunggah file ke direktori server.</div>";
                }
            } else {
                $message = "<div class='toast error'><span>[ERR_SIZE]</span> Ukuran file melebihi batas 5MB.</div>";
            }
        } else {
            $message = "<div class='toast error'><span>[ERR_FMT]</span> Format file tidak didukung!</div>";
        }
    } else {
        $message = "<div class='toast error'><span>[ERR_UNK]</span> Terjadi kesalahan sistem saat unggah.</div>";
    }
}

// Ambil data aset dari database
$stmt = $pdo->query("SELECT * FROM assets ORDER BY id DESC");
$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik ringkas
$totalAssets = count($assets);
$imageCount = 0;
$audioCount = 0;
foreach ($assets as $a) {
    if (in_array(strtolower($a['file_type']), ['jpg','jpeg','png','gif','webp'])) $imageCount++;
    else $audioCount++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VAULT // Multimedia Control Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg: #06080d;
            --panel: #0d121d;
            --panel-border: #1a2336;
            --panel-hover: #243049;
            --accent: #3b82f6;
            --accent-green: #10b981;
            --accent-cyan: #06b6d4;
            --text-title: #e2e8f0;
            --text-body: #94a3b8;
            --text-dim: #64748b;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Space Grotesk', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-body);
            padding: 30px;
            min-height: 100vh;
        }

        .dashboard {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* Top Bar */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: var(--radius);
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-tag {
            font-family: 'JetBrains Mono', monospace;
            background: rgba(59, 130, 246, 0.15);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .brand-box h1 {
            font-size: 20px;
            color: var(--text-title);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* Toast / Alert */
        .toast {
            padding: 14px 20px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 600;
            font-family: 'JetBrains Mono', monospace;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toast.success {
            background: rgba(16, 185, 129, 0.1);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .toast.error {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Bento Layout Main Grid */
        .bento-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
        }

        @media (max-width: 960px) {
            .bento-grid { grid-template-columns: 1fr; }
        }

        .bento-card {
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: var(--radius);
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--panel-border);
        }

        .card-header h2 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-title);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Quick Analytics Widgets */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat-widget {
            background: #090d15;
            border: 1px solid var(--panel-border);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }

        .stat-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-title);
        }

        .stat-lbl {
            font-size: 11px;
            color: var(--text-dim);
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* Custom Form Inputs */
        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            background: #090d15;
            border: 1px solid var(--panel-border);
            border-radius: 8px;
            color: var(--text-title);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }

        input[type="text"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        /* Dropzone Terminal Box */
        .terminal-dropzone {
            position: relative;
            border: 1px dashed var(--panel-border);
            border-radius: 10px;
            padding: 24px 16px;
            text-align: center;
            background: #090d15;
            cursor: pointer;
            transition: all 0.2s;
        }

        .terminal-dropzone:hover {
            border-color: var(--accent);
            background: #0c121e;
        }

        .terminal-dropzone input[type="file"] {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .dropzone-msg {
            font-size: 13px;
            color: var(--text-body);
        }

        .dropzone-msg strong {
            color: var(--accent);
        }

        .btn-action {
            margin-top: auto;
            width: 100%;
            background: var(--accent);
            color: #ffffff;
            border: none;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-action:hover {
            background: #2563eb;
        }

        /* Gallery Masonry / Grid */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
        }

        .media-item {
            background: #090d15;
            border: 1px solid var(--panel-border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.2s;
        }

        .media-item:hover {
            border-color: var(--panel-hover);
            transform: translateY(-2px);
        }

        .media-viewport {
            height: 130px;
            background: #040609;
            display: grid;
            place-items: center;
            border-bottom: 1px solid var(--panel-border);
        }

        .media-viewport img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-viewport audio {
            width: 88%;
            height: 36px;
        }

        .media-details {
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .media-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-title);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .media-tags {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: var(--text-dim);
            font-family: 'JetBrains Mono', monospace;
        }

        .chip {
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.12);
            color: var(--accent);
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .chip.audio {
            background: rgba(16, 185, 129, 0.12);
            color: var(--accent-green);
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .btn-launch {
            display: block;
            text-align: center;
            padding: 8px;
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: 6px;
            color: var(--text-title);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin-top: auto;
            transition: all 0.2s;
        }

        .btn-launch:hover {
            background: var(--panel-border);
            color: #fff;
        }

        .empty-display {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: var(--text-dim);
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <!-- Header Controls -->
    <header class="topbar">
        <div class="brand-box">
            <span class="brand-tag">v2.0</span>
            <h1>Media Vault Console</h1>
        </div>
        <div style="font-family: 'JetBrains Mono', monospace; font-size: 12px; color: var(--text-dim);">
            STATUS: <span style="color: var(--accent-green); font-weight: 600;">ONLINE</span>
        </div>
    </header>

    <?= $message ?>

    <!-- Bento Grid Content -->
    <div class="bento-grid">
        <!-- Sidebar Upload Panel -->
        <section class="bento-card">
            <div class="card-header">
                <h2>Terminal Unggah</h2>
            </div>

            <!-- Stats Bar -->
            <div class="stats-row">
                <div class="stat-widget">
                    <div class="stat-val"><?= $totalAssets ?></div>
                    <div class="stat-lbl">Total</div>
                </div>
                <div class="stat-widget">
                    <div class="stat-val"><?= $imageCount ?></div>
                    <div class="stat-lbl">Gambar</div>
                </div>
                <div class="stat-widget">
                    <div class="stat-val"><?= $audioCount ?></div>
                    <div class="stat-lbl">Audio</div>
                </div>
            </div>

            <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1;">
                <div class="form-group">
                    <label for="title">Judul Aset</label>
                    <input type="text" name="title" id="title" required placeholder="Contoh: BGM_Boss_Level">
                </div>

                <div class="form-group">
                    <label>Berkas Media</label>
                    <div class="terminal-dropzone">
                        <input type="file" name="media_file" id="media_file" required onchange="updateFileName(this)">
                        <div class="dropzone-msg" id="dropzone-label">
                            <strong>Pilih Berkas</strong> atau drag ke sini
                            <div style="margin-top: 4px; color: var(--text-dim); font-size: 11px;">Maks 5MB (JPG, PNG, WEBP, MP3, WAV)</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-action">Unggah Aset</button>
            </form>
        </section>

        <!-- Main Media Vault Panel -->
        <section class="bento-card">
            <div class="card-header">
                <h2>Pustaka Aset Server</h2>
                <span style="font-family: 'JetBrains Mono', monospace; font-size: 12px; color: var(--text-dim);">
                    [<?= $totalAssets ?> Item]
                </span>
            </div>

            <div class="media-grid">
                <?php if (empty($assets)): ?>
                    <div class="empty-display">
                        [NO_DATA] Belum ada aset multimedia yang tersimpan di server.
                    </div>
                <?php else: ?>
                    <?php foreach ($assets as $asset): ?>
                        <?php 
                            $ext = strtolower($asset['file_type']); 
                            $filePath = 'uploads/' . $asset['file_name'];
                            $isAudio = in_array($ext, ['mp3', 'wav', 'ogg']);
                        ?>
                        <div class="media-item">
                            <div class="media-viewport">
                                <?php if ($isAudio): ?>
                                    <audio controls><source src="<?= $filePath ?>" type="audio/<?= $ext ?>"></audio>
                                <?php else: ?>
                                    <img src="<?= $filePath ?>" alt="Preview" loading="lazy">
                                <?php endif; ?>
                            </div>
                            <div class="media-details">
                                <div class="media-title" title="<?= htmlspecialchars($asset['title']); ?>">
                                    <?= htmlspecialchars($asset['title']); ?>
                                </div>
                                <div class="media-tags">
                                    <span class="chip <?= $isAudio ? 'audio' : '' ?>"><?= strtoupper($asset['file_type']); ?></span>
                                    <span><?= number_format($asset['file_size'] / 1024, 1); ?> KB</span>
                                </div>
                                <a href="<?= $filePath; ?>" target="_blank" class="btn-launch">Buka File ↗</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<script>
function updateFileName(input) {
    const label = document.getElementById('dropzone-label');
    if (input.files && input.files[0]) {
        label.innerHTML = "File Siap: <strong>" + input.files[0].name + "</strong>";
    }
}
</script>

</body>
</html>