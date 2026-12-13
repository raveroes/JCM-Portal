<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Multimedia — PeakPath</title>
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
    <div class="fixed inset-0 pointer-events-none bg-[radial-gradient(circle_at_top_right,rgba(167,255,208,0.12),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(201,244,107,0.10),transparent_45%)]"></div>

    <div class="relative z-10 w-full max-w-xl reveal">
        <div class="flex items-center justify-between mb-6">
            <a href="list.php" class="font-mono-display text-[12px] font-semibold uppercase text-[#A7FFD0] hover:text-[#C9F46B] transition">
                &larr; Kembali ke Daftar
            </a>
            <span class="font-mono-display text-[12px] text-[#A1A1AA]">NEW ENTRY</span>
        </div>

        <div class="bg-[#F6F0DD] text-[#03110E] rounded-[16px] p-[24px] sm:p-8 border border-[#C9F46B]/30 shadow-[0_24px_60px_rgba(0,0,0,0.65)]">
            <span class="inline-block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-[#03110E] text-[#C9F46B] mb-3">
                UPLOAD MEDIA
            </span>
            <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] leading-tight mb-2">
                Upload File Multimedia
            </h2>
            <p class="font-serif-body text-lg text-[#03110E]/80 mb-6">
                Lengkapi judul, deskripsi, dan pilih berkas multimedia dari perangkat Anda (maks. 4,5 MB).
            </p>

            <form id="upload-form" action="upload_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Judul
                    </label>
                    <input type="text" name="title" required placeholder="Masukkan judul file..."
                        class="w-full px-4 py-2.5 bg-white/80 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-serif-body text-lg focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]">
                </div>

                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="3" placeholder="Tambahkan deskripsi singkat..."
                        class="w-full px-4 py-2.5 bg-white/80 text-[#03110E] border border-[#03110E]/25 rounded-[8px] font-serif-body text-lg focus:outline-none focus:border-[#03110E] focus:ring-2 focus:ring-[#C9F46B]"></textarea>
                </div>

                <div>
                    <label class="block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase text-[#03110E] mb-2">
                        Pilih File
                    </label>
                    <input id="file-input" type="file" name="file" required
                        class="w-full text-sm font-mono-display text-[#03110E] bg-white/80 border border-[#03110E]/25 rounded-[8px] p-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-mono-display file:text-[12px] file:font-semibold file:bg-[#03110E] file:text-[#C9F46B] hover:file:bg-[#03110E]/85 cursor-pointer">
                </div>

                <div class="pt-2">
                    <button id="submit-btn" type="submit"
                        class="w-full py-3.5 px-6 bg-[#C9F46B] hover:bg-[#A7FFD0] text-[#000000] border border-[#03110E] font-mono-display text-[12px] font-semibold leading-[1.2] uppercase rounded-full shadow-sm transition cursor-pointer">
                        UPLOAD FILE
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('upload-form');
            const btn = document.getElementById('submit-btn');
            const fileInput = document.getElementById('file-input');
            let isSubmitting = false;

            form.addEventListener('submit', function (e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }
                if (fileInput.files.length > 0 && fileInput.files[0].size > 4.5 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Ukuran file melebihi batas maksimal 4,5 MB di Vercel.');
                    return;
                }
                isSubmitting = true;
                btn.disabled = true;
                btn.textContent = 'MENGUPLOAD FILE...';
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });

            window.addEventListener('pageshow', function () {
                isSubmitting = false;
                btn.disabled = false;
                btn.textContent = 'UPLOAD FILE';
                btn.classList.remove('opacity-60', 'cursor-not-allowed');
            });
        })();
    </script>
</body>
</html>