<?php
include 'db.php';

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

$statusTitle   = "Gagal mengupload file.";
$statusMessage = "Berkas tidak ditemukan atau ukuran file melebihi batas server (maksimal 4,5 MB).";

if (isset($_FILES["file"]) && $_FILES["file"]["error"] === UPLOAD_ERR_OK) {
    $fileName = basename($_FILES["file"]["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $mimeType = $_FILES["file"]["type"] ?? 'application/octet-stream';

    // Cegah duplikasi jika request identik terkirim ganda dalam 10 detik terakhir
    $dupStmt = $pdo->prepare("SELECT id FROM multimedia WHERE title = :title AND COALESCE(description, '') = :description AND file_type = :file_type AND uploaded_at > NOW() - INTERVAL '10 seconds' LIMIT 1");
    $dupStmt->execute([
        ':title'       => $title,
        ':description' => $description,
        ':file_type'   => $fileType,
    ]);
    if ($dupStmt->fetch()) {
        header("Location: list.php?t=" . time());
        exit;
    }

    $uploadResult = uploadToSupabase($_FILES["file"]["tmp_name"], $fileName, $mimeType);

    if ($uploadResult['success']) {
        $publicUrl = $uploadResult['url'];
        try {
            $stmt = $pdo->prepare("INSERT INTO multimedia (title, description, file_path, file_type) VALUES (:title, :description, :file_path, :file_type)");
            $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':file_path'   => $publicUrl,
                ':file_type'   => $fileType,
            ]);
            header("Location: list.php?t=" . time());
            exit;
        } catch (PDOException $e) {
            $statusTitle   = "Database Error";
            $statusMessage = "Error: " . htmlspecialchars($e->getMessage());
        }
    } else {
        $statusTitle   = "Gagal mengupload ke Storage.";
        $statusMessage = htmlspecialchars($uploadResult['error']);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Upload — PeakPath</title>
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
    </style>
<link rel="icon" type="image/png" href="/favicon.png">
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative selection:bg-[#C9F46B] selection:text-black">
    <div class="relative z-10 w-full max-w-lg">
        <div class="bg-[#F6F0DD] text-[#03110E] rounded-[16px] p-[24px] sm:p-8 border border-[#C9F46B]/30 shadow-[0_24px_60px_rgba(0,0,0,0.65)]">
            <span class="inline-block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full bg-red-950 text-red-200 mb-4">
                UPLOAD // FAILED
            </span>

            <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] leading-tight mb-3">
                <?php echo $statusTitle; ?>
            </h2>

            <p class="font-serif-body text-xl text-[#03110E]/85 leading-[1.6] mb-8">
                <?php echo $statusMessage; ?>
            </p>

            <div class="flex flex-wrap items-center gap-3">
                <a href="list.php"
                   class="px-6 py-3.5 bg-[#C9F46B] hover:bg-[#A7FFD0] text-[#000000] border border-[#03110E] font-mono-display text-[12px] font-semibold leading-[1.2] uppercase rounded-full transition">
                    LIHAT DAFTAR FILE &rarr;
                </a>
                <a href="upload.php"
                   class="px-5 py-3.5 border border-[#03110E] text-[#03110E] hover:bg-[#03110E] hover:text-[#F6F0DD] font-mono-display text-[12px] font-semibold leading-[1.2] uppercase rounded-full transition">
                    + COBA LAGI
                </a>
            </div>
        </div>
    </div>
</body>
</html>