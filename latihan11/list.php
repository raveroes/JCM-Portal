<?php
include 'db.php';
$stmt = $pdo->query("SELECT * FROM multimedia ORDER BY uploaded_at DESC, id DESC");
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar File Multimedia — PeakPath</title>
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
        .peak-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 26px 60px rgba(167, 255, 208, 0.12);
        }
        .btn-primary-pill {
            background-color: var(--primary);
            color: var(--secondary);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            border-radius: 9999px;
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

    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <!-- Top Navigation Bar -->
        <header class="pt-8 pb-6 flex items-center justify-between border-b border-[#27272A]">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#C9F46B] shadow-[0_0_12px_#C9F46B]"></span>
                <span class="font-mono-display text-xs font-semibold tracking-wider uppercase text-white">
                    MULTIMEDIA // ARCHIVE
                </span>
            </div>
            <a href="upload.php" class="btn-primary-pill px-5 py-3 inline-flex items-center gap-2">
                <span>+ UPLOAD BARU</span>
            </a>
        </header>

        <!-- Hero Section (80px vertical rhythm) -->
        <section class="py-[80px] reveal">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#27272A] bg-[#03110E]/80 mb-6">
                <span class="font-mono-display text-[12px] font-semibold leading-[1.2] text-[#A7FFD0] uppercase">
                    Jaringan Cerdas Multimedia
                </span>
            </div>
            <h1 class="font-mono-display text-4xl sm:text-5xl md:text-[64px] font-medium leading-[1.04] tracking-normal text-white max-w-4xl">
                Daftar File <span class="text-[#C9F46B]">Multimedia.</span>
            </h1>
            <p class="font-serif-body text-xl sm:text-2xl text-[#A1A1AA] max-w-2xl mt-5 leading-relaxed">
                Repositori terkurasi untuk aset gambar, audio, video, dan dokumen interaktif dalam satu ruang kerja atmosferik.
            </p>
        </section>

        <!-- Content Section -->
        <main class="pb-[80px]">
            <?php if (count($rows) > 0) {
                $index = 0;
            ?>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <?php foreach ($rows as $row) {
                        $isFeatured = ($index === 0);
                        $colClass   = $isFeatured ? 'lg:col-span-12' : 'lg:col-span-6';
                        $ext        = strtolower($row['file_type']);
                        $filePath   = htmlspecialchars($row['file_path'], ENT_QUOTES, 'UTF-8');
                        $title      = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
                        $desc       = !empty($row['description']) ? htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8') : 'Tidak ada deskripsi tambahan.';
                        $uploadedAt = !empty($row['uploaded_at']) ? date('d M Y, H:i', strtotime($row['uploaded_at'])) : '-';
                    ?>
                        <article class="peak-card <?php echo $colClass; ?> reveal" style="animation-delay: <?php echo min($index * 90, 450); ?>ms;">
                            <div class="<?php echo $isFeatured ? 'grid grid-cols-1 lg:grid-cols-12 gap-6 items-center' : 'flex flex-col h-full'; ?>">
                                <!-- Media Preview Stage -->
                                <div class="<?php echo $isFeatured ? 'lg:col-span-7 h-72 sm:h-80' : 'h-56 mb-5'; ?> w-full rounded-[8px] bg-[#03110E] border border-[#27272A] overflow-hidden flex items-center justify-center relative">
                                    <?php
                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'])) {
                                        echo "<img src='{$filePath}' alt='{$title}' class='w-full h-full object-cover'>";
                                    } elseif (in_array($ext, ['mp4', 'webm'])) {
                                        echo "<video class='w-full h-full object-contain' controls><source src='{$filePath}' type='video/{$ext}'></video>";
                                    } elseif (in_array($ext, ['mp3', 'wav'])) {
                                        echo "<div class='w-full px-6 py-8 flex flex-col items-center gap-3'>
                                                <span class='font-mono-display text-xs uppercase tracking-widest text-[#A7FFD0]'>AUDIO STREAM</span>
                                                <audio class='w-full' controls><source src='{$filePath}' type='audio/{$ext}'></audio>
                                              </div>";
                                    } else {
                                        echo "<a href='{$filePath}' target='_blank' class='btn-primary-pill px-5 py-2.5'>DOWNLOAD FILE (." . strtoupper(htmlspecialchars($ext)) . ")</a>";
                                    }
                                    ?>
                                </div>

                                <!-- Metadata & Actions -->
                                <div class="<?php echo $isFeatured ? 'lg:col-span-5 flex flex-col justify-between h-full' : 'flex-1 flex flex-col justify-between'; ?>">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#C9F46B]">
                                                <?php echo $isFeatured ? 'LATEST // ' . htmlspecialchars($row['file_type']) : htmlspecialchars($row['file_type']); ?>
                                            </span>
                                            <span class="font-mono-display text-[12px] text-[#03110E]/70">
                                                <?php echo $uploadedAt; ?>
                                            </span>
                                        </div>

                                        <h2 class="font-mono-display <?php echo $isFeatured ? 'text-2xl sm:text-3xl' : 'text-xl'; ?> font-medium text-[#03110E] leading-tight mb-3">
                                            <?php echo $title; ?>
                                        </h2>

                                        <p class="font-serif-body text-lg text-[#03110E]/85 leading-[1.6] mb-6">
                                            <?php echo $desc; ?>
                                        </p>
                                    </div>

                                    <div class="pt-4 border-t border-[#03110E]/15 flex items-center justify-between gap-3">
                                        <span class="font-mono-display text-[12px] font-semibold text-[#03110E]/60">
                                            ID #<?php echo (int)$row['id']; ?>
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <a href="edit.php?id=<?php echo (int)$row['id']; ?>"
                                               class="font-mono-display text-[12px] font-semibold leading-[1.2] px-4 py-2 rounded-[8px] border border-[#03110E] text-[#03110E] hover:bg-[#03110E] hover:text-[#F6F0DD] transition">
                                                EDIT
                                            </a>
                                            <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                                               onclick="return confirm('Yakin ingin menghapus file ini?')"
                                               class="font-mono-display text-[12px] font-semibold leading-[1.2] px-4 py-2 rounded-[8px] bg-[#03110E] text-[#C9F46B] hover:bg-red-950 hover:text-red-200 transition">
                                                DELETE
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php
                        $index++;
                    } ?>
                </div>
            <?php } else { ?>
                <div class="peak-card text-center py-16 px-6 reveal">
                    <span class="inline-block font-mono-display text-[12px] font-semibold uppercase px-3.5 py-1 rounded-full bg-[#03110E] text-[#A7FFD0] mb-4">
                        EMPTY STATE // 0 FILES
                    </span>
                    <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] mb-2">
                        Belum ada file multimedia.
                    </h2>
                    <p class="font-serif-body text-xl text-[#03110E]/80 max-w-md mx-auto mb-8">
                        Unggah gambar, audio, video, atau berkas dokumen pertama Anda untuk mulai mengisi galeri ini.
                    </p>
                    <a href="upload.php" class="btn-primary-pill px-6 py-3.5 inline-block border border-[#03110E]">
                        + UPLOAD FILE PERTAMA
                    </a>
                </div>
            <?php } ?>
        </main>
    </div>

    <script>
        (function () {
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