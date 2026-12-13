<?php
include 'koneksi.php';

// Hapus aset jika ada parameter ?delete=<id>
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId > 0) {
        $findStmt = $pdo->prepare("SELECT file_name FROM assets WHERE id = :id");
        $findStmt->execute([':id' => $delId]);
        $target = $findStmt->fetch();

        if ($target) {
            deleteAssetFromSupabase($target['file_name']);
            $delStmt = $pdo->prepare("DELETE FROM assets WHERE id = :id");
            $delStmt->execute([':id' => $delId]);
        }
    }
    header("Location: index.php?status=deleted&t=" . time());
    exit;
}

// Logika unggah aset (Post-Redirect-Get agar bebas duplikasi & langsung tampil)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    $title = trim($_POST['title'] ?? '');
    $file  = $_FILES['media_file'];

    $fileName    = $file['name'] ?? '';
    $fileTmpName = $file['tmp_name'] ?? '';
    $fileSize    = (int)($file['size'] ?? 0);
    $fileError   = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    $mimeType    = $file['type'] ?? 'application/octet-stream';

    $allowedImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedAudio = ['mp3', 'wav', 'ogg'];
    $fileExt      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileError === UPLOAD_ERR_OK) {
        if (in_array($fileExt, array_merge($allowedImage, $allowedAudio))) {
            if ($fileSize <= 4.5 * 1024 * 1024) {
                $uploadResult = uploadAssetToSupabase($fileTmpName, $fileName, $mimeType);

                if ($uploadResult['success']) {
                    $stmt = $pdo->prepare("INSERT INTO assets (title, file_name, file_type, file_size) VALUES (:title, :file_name, :file_type, :file_size)");
                    $stmt->execute([
                        ':title'     => $title,
                        ':file_name' => $uploadResult['url'],
                        ':file_type' => $fileExt,
                        ':file_size' => $fileSize,
                    ]);
                    header("Location: index.php?status=ok&t=" . time());
                    exit;
                } else {
                    header("Location: index.php?status=err_storage&detail=" . urlencode($uploadResult['error']) . "&t=" . time());
                    exit;
                }
            } else {
                header("Location: index.php?status=err_size&t=" . time());
                exit;
            }
        } else {
            header("Location: index.php?status=err_fmt&t=" . time());
            exit;
        }
    } else {
        header("Location: index.php?status=err_unk&t=" . time());
        exit;
    }
}

// Pesan status dari redirect
$message = "";
$status  = $_GET['status'] ?? '';
if ($status === 'ok') {
    $message = "<div class='toast-banner toast-success'><span>[SYS_OK]</span> Aset multimedia berhasil diunggah ke Supabase Storage!</div>";
} elseif ($status === 'deleted') {
    $message = "<div class='toast-banner toast-success'><span>[SYS_DEL]</span> Aset multimedia berhasil dihapus dari pustaka.</div>";
} elseif ($status === 'err_size') {
    $message = "<div class='toast-banner toast-error'><span>[ERR_SIZE]</span> Ukuran file melebihi batas maksimal 4,5 MB di Vercel.</div>";
} elseif ($status === 'err_fmt') {
    $message = "<div class='toast-banner toast-error'><span>[ERR_FMT]</span> Format file tidak didukung! Gunakan JPG, PNG, GIF, WEBP, MP3, WAV, atau OGG.</div>";
} elseif ($status === 'err_storage') {
    $detail = htmlspecialchars($_GET['detail'] ?? 'Gagal mengunggah ke Storage.');
    $message = "<div class='toast-banner toast-error'><span>[ERR_500]</span> {$detail}</div>";
} elseif ($status === 'err_unk') {
    $message = "<div class='toast-banner toast-error'><span>[ERR_UNK]</span> Terjadi kesalahan sistem saat mengunggah berkas.</div>";
}

// Ambil data aset dari database
$stmt   = $pdo->query("SELECT * FROM assets ORDER BY id DESC");
$assets = $stmt->fetchAll();

// Hitung statistik ringkas
$totalAssets = count($assets);
$imageCount  = 0;
$audioCount  = 0;
foreach ($assets as $a) {
    if (in_array(strtolower($a['file_type']), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $imageCount++;
    } else {
        $audioCount++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Vault & Galeri — PeakPath</title>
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
        .asset-tile {
            background-color: #EFE8D2;
            border: 1px solid rgba(3, 17, 14, 0.16);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .asset-tile:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(3, 17, 14, 0.18);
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
        .toast-banner {
            padding: 14px 20px;
            border-radius: 16px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .toast-success {
            background-color: rgba(201, 244, 107, 0.14);
            color: #C9F46B;
            border: 1px solid rgba(201, 244, 107, 0.35);
        }
        .toast-error {
            background-color: rgba(239, 68, 68, 0.14);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.35);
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

    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <!-- Top Navigation Bar -->
        <header class="pt-8 pb-6 flex items-center justify-between border-b border-[#27272A]">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#C9F46B] shadow-[0_0_12px_#C9F46B]"></span>
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] tracking-wider uppercase text-white">
                    VAULT // MULTIMEDIA CONTROL CENTER
                </span>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#27272A] bg-[#03110E]/80">
                <span class="w-2 h-2 rounded-full bg-[#A7FFD0]"></span>
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] text-[#A7FFD0] uppercase">
                    ONLINE // SUPABASE
                </span>
            </div>
        </header>

        <!-- Hero Section (80px vertical rhythm) -->
        <section class="py-[80px] reveal">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#27272A] bg-[#03110E]/80 mb-6">
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] text-[#A7FFD0] uppercase">
                    Modul 01 // Jaringan Cerdas Multimedia
                </span>
            </div>
            <h1 class="font-mono-display text-4xl sm:text-5xl md:text-[64px] font-medium leading-[1.04] tracking-normal text-white max-w-4xl">
                Media Vault &amp; <span class="text-[#C9F46B]">Galeri.</span>
            </h1>
            <p class="font-serif-body text-xl sm:text-2xl text-[#A1A1AA] max-w-2xl mt-5 leading-relaxed">
                Terminal unggah terpadu dan pustaka aset gambar maupun audio berbasis cloud dalam satu ruang kerja atmosferik.
            </p>
        </section>

        <?= $message ?>

        <!-- Bento Workspace Grid -->
        <main class="pb-[80px] grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Panel: Upload Terminal & Stats -->
            <section class="peak-card lg:col-span-4 reveal">
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#03110E]/15">
                    <span class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#C9F46B]">
                        TERMINAL UNGGAH
                    </span>
                    <span class="font-mono-display text-[12px] font-semibold text-[#03110E]/65">
                        v2.0
                    </span>
                </div>

                <!-- Analytics Strip -->
                <div class="grid grid-cols-3 gap-2 mb-6">
                    <div class="bg-[#03110E] text-white rounded-[8px] p-3 text-center">
                        <div class="font-mono-display text-xl font-medium text-[#C9F46B]"><?= $totalAssets ?></div>
                        <div class="font-mono-display text-[10px] font-semibold uppercase text-[#A1A1AA] mt-1">TOTAL</div>
                    </div>
                    <div class="bg-[#03110E] text-white rounded-[8px] p-3 text-center">
                        <div class="font-mono-display text-xl font-medium text-[#A7FFD0]"><?= $imageCount ?></div>
                        <div class="font-mono-display text-[10px] font-semibold uppercase text-[#A1A1AA] mt-1">GAMBAR</div>
                    </div>
                    <div class="bg-[#03110E] text-white rounded-[8px] p-3 text-center">
                        <div class="font-mono-display text-xl font-medium text-white"><?= $audioCount ?></div>
                        <div class="font-mono-display text-[10px] font-semibold uppercase text-[#A1A1AA] mt-1">AUDIO</div>
                    </div>
                </div>

                <form id="vault-upload-form" action="index.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div>
                        <label for="title" class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                            Judul Aset
                        </label>
                        <input type="text" name="title" id="title" required placeholder="Contoh: BGM_Boss_Level"
                            class="w-full px-4 py-2.5 bg-white/85 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-serif-body text-lg focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]">
                    </div>

                    <div>
                        <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                            Berkas Media
                        </label>
                        <div class="relative border border-dashed border-[#03110E]/45 hover:border-[#03110E] bg-white/70 hover:bg-white rounded-[8px] p-5 text-center transition cursor-pointer">
                            <input type="file" name="media_file" id="media_file" required accept=".jpg,.jpeg,.png,.gif,.webp,.mp3,.wav,.ogg"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div id="dropzone-label" class="font-serif-body text-base text-[#03110E]/85">
                                <span class="font-mono-display text-[12px] font-semibold uppercase underline text-[#03110E]">Pilih Berkas</span> atau tarik ke sini
                                <div class="font-mono-display text-[11px] text-[#03110E]/60 mt-1.5">
                                    Maks 4,5 MB (JPG, PNG, WEBP, MP3, WAV)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-1">
                        <button id="vault-submit-btn" type="submit"
                            class="w-full py-3.5 px-6 btn-primary-pill uppercase cursor-pointer">
                            UNGGAH ASET &rarr;
                        </button>
                    </div>
                </form>
            </section>

            <!-- Right Panel: Media Vault Gallery -->
            <section class="peak-card lg:col-span-8 reveal" style="animation-delay: 110ms;">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-[#03110E]/15">
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#A7FFD0]">
                            PUSTAKA ASET SERVER
                        </span>
                    </div>
                    <span class="font-mono-display text-[12px] font-semibold text-[#03110E]/70">
                        [<?= $totalAssets ?> ITEM]
                    </span>
                </div>

                <?php if (empty($assets)): ?>
                    <div class="text-center py-14 px-6 rounded-[16px] border border-dashed border-[#03110E]/25 bg-white/45">
                        <span class="inline-block font-mono-display text-[12px] font-semibold uppercase px-3.5 py-1 rounded-full bg-[#03110E] text-[#A7FFD0] mb-3">
                            EMPTY VAULT // 0 ASSETS
                        </span>
                        <h2 class="font-mono-display text-xl sm:text-2xl font-medium text-[#03110E] mb-2">
                            Belum ada aset multimedia.
                        </h2>
                        <p class="font-serif-body text-lg text-[#03110E]/75 max-w-md mx-auto">
                            Unggah berkas gambar atau audio pertama Anda melalui panel Terminal Unggah di samping.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($assets as $asset): ?>
                            <?php
                                $ext      = strtolower($asset['file_type']);
                                $rawPath  = $asset['file_name'];
                                $filePath = (strpos($rawPath, 'http') === 0) ? $rawPath : 'uploads/' . $rawPath;
                                $safeUrl  = htmlspecialchars($filePath, ENT_QUOTES, 'UTF-8');
                                $safeTit  = htmlspecialchars($asset['title'], ENT_QUOTES, 'UTF-8');
                                $isAudio  = in_array($ext, ['mp3', 'wav', 'ogg']);
                            ?>
                            <article class="asset-tile">
                                <div class="h-44 bg-[#03110E] border-b border-[#27272A] flex items-center justify-center overflow-hidden relative">
                                    <?php if ($isAudio): ?>
                                        <div class="w-full px-5 py-6 flex flex-col items-center gap-2.5">
                                            <span class="font-mono-display text-[11px] font-semibold uppercase tracking-widest text-[#A7FFD0]">
                                                AUDIO STREAM // <?= strtoupper(htmlspecialchars($ext)) ?>
                                            </span>
                                            <audio class="w-full h-9" controls>
                                                <source src="<?= $safeUrl ?>" type="audio/<?= htmlspecialchars($ext) ?>">
                                            </audio>
                                        </div>
                                    <?php else: ?>
                                        <img src="<?= $safeUrl ?>" alt="<?= $safeTit ?>" loading="lazy" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>

                                <div class="p-4 flex flex-col flex-1 justify-between gap-3">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="font-mono-display text-[11px] font-semibold uppercase px-2.5 py-0.5 rounded-full bg-[#03110E] <?= $isAudio ? 'text-[#A7FFD0]' : 'text-[#C9F46B]' ?>">
                                                <?= strtoupper(htmlspecialchars($asset['file_type'])) ?>
                                            </span>
                                            <span class="font-mono-display text-[11px] text-[#03110E]/65">
                                                <?= number_format(((int)$asset['file_size']) / 1024, 1) ?> KB
                                            </span>
                                        </div>
                                        <h3 class="font-mono-display text-base font-medium text-[#03110E] truncate" title="<?= $safeTit ?>">
                                            <?= $safeTit ?>
                                        </h3>
                                    </div>

                                    <div class="pt-3 border-t border-[#03110E]/15 flex items-center gap-2">
                                        <a href="<?= $safeUrl ?>" target="_blank"
                                           class="flex-1 text-center font-mono-display text-[11px] font-semibold uppercase py-2 px-3 rounded-[8px] border border-[#03110E] text-[#03110E] hover:bg-[#03110E] hover:text-[#F6F0DD] transition">
                                            BUKA FILE &nearr;
                                        </a>
                                        <a href="index.php?delete=<?= (int)$asset['id'] ?>"
                                           onclick="return confirm('Hapus aset ini dari pustaka?')"
                                           class="font-mono-display text-[11px] font-semibold uppercase py-2 px-3 rounded-[8px] bg-[#03110E] text-[#C9F46B] hover:bg-red-950 hover:text-red-200 transition">
                                            HAPUS
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
        (function () {
            const fileInput = document.getElementById('media_file');
            const label     = document.getElementById('dropzone-label');
            const form      = document.getElementById('vault-upload-form');
            const btn       = document.getElementById('vault-submit-btn');
            let isSubmitting = false;

            fileInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const sizeMB = (this.files[0].size / (1024 * 1024)).toFixed(2);
                    label.innerHTML = "<span class='font-mono-display text-[12px] font-semibold text-[#03110E]'>SIAP: " +
                        this.files[0].name.replace(/</g, '&lt;') + "</span><div class='font-mono-display text-[11px] text-[#03110E]/65 mt-1'>" +
                        sizeMB + " MB</div>";
                }
            });

            form.addEventListener('submit', function (e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }
                if (fileInput.files.length > 0 && fileInput.files[0].size > 4.5 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Ukuran berkas melebihi batas maksimal 4,5 MB.');
                    return;
                }
                isSubmitting = true;
                btn.disabled = true;
                btn.textContent = 'MENGUNGGAH ASET...';
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });

            window.addEventListener('pageshow', function () {
                isSubmitting = false;
                btn.disabled = false;
                btn.innerHTML = 'UNGGAH ASET &rarr;';
                btn.classList.remove('opacity-60', 'cursor-not-allowed');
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