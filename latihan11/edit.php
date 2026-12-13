<?php
include 'db.php';
$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM multimedia WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit File Multimedia — PeakPath</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #03110E;
            color: #FFFFFF;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 16px;
            line-height: 1.6;
        }
        .font-mono-display { font-family: 'IBM Plex Mono', monospace; }
        .font-serif-body { font-family: 'Instrument Serif', Georgia, serif; }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal { animation: fadeSlideUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative selection:bg-[#C9F46B] selection:text-black">
    <div class="fixed inset-0 pointer-events-none bg-[radial-gradient(circle_at_top_left,rgba(201,244,107,0.12),transparent_45%),radial-gradient(circle_at_bottom_right,rgba(167,255,208,0.10),transparent_45%)]"></div>

    <div class="relative z-10 w-full max-w-xl reveal">
        <div class="flex items-center justify-between mb-6">
            <a href="list.php" class="font-mono-display text-[12px] font-semibold uppercase text-[#A7FFD0] hover:text-[#C9F46B] transition">
                &larr; Kembali ke Daftar
            </a>
            <span class="font-mono-display text-[12px] text-[#A1A1AA]">RECORD #<?php echo (int)$data['id']; ?></span>
        </div>

        <div class="bg-[#F6F0DD] text-[#03110E] rounded-[16px] p-[24px] sm:p-8 border border-[#C9F46B]/30 shadow-[0_24px_60px_rgba(0,0,0,0.65)]">
            <span class="inline-block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#A7FFD0] mb-3">
                EDIT MEDIA
            </span>
            <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] leading-tight mb-2">
                Edit File Multimedia
            </h2>
            <p class="font-serif-body text-lg text-[#03110E]/80 mb-6">
                Perbarui informasi metadata atau unggah berkas baru untuk menggantikan file lama.
            </p>

            <form id="edit-form" action="edit_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>">

                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Judul
                    </label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?>" required
                        class="w-full px-4 py-2.5 bg-white/80 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-serif-body text-lg focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]">
                </div>

                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2.5 bg-white/80 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-serif-body text-lg focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]"><?php echo htmlspecialchars($data['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="p-4 bg-[#03110E] text-white rounded-[8px] border border-[#27272A]">
                    <span class="block font-mono-display text-[12px] font-semibold uppercase text-[#A1A1AA] mb-1">
                        File Lama Tersimpan
                    </span>
                    <a href="<?php echo htmlspecialchars($data['file_path'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="font-mono-display text-xs text-[#C9F46B] hover:text-[#A7FFD0] underline break-all">
                        <?php echo htmlspecialchars($data['file_path'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>

                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Ganti File (Opsional)
                    </label>
                    <input type="file" name="file"
                        class="w-full text-sm font-mono-display text-[#03110E] bg-white/80 border border-[#03110E]/25 rounded-[8px] p-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-mono-display file:text-[12px] file:font-semibold file:bg-[#03110E] file:text-[#A7FFD0] hover:file:bg-[#03110E]/85 cursor-pointer">
                </div>

                <div class="pt-2">
                    <button id="edit-btn" type="submit"
                        class="w-full py-3.5 px-6 bg-[#C9F46B] hover:bg-[#A7FFD0] text-[#000000] border border-[#03110E] font-mono-display text-[12px] font-semibold leading-[1.2] uppercase rounded-full shadow-sm transition cursor-pointer">
                        UPDATE DATA
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('edit-form');
            const btn = document.getElementById('edit-btn');
            let isSubmitting = false;

            form.addEventListener('submit', function (e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }
                isSubmitting = true;
                btn.disabled = true;
                btn.textContent = 'MENYIMPAN PERUBAHAN...';
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        })();
    </script>
</body>
</html>