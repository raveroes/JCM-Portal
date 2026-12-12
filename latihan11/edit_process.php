<?php
include 'db.php';

$id          = (int)($_POST['id'] ?? 0);
$title       = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM multimedia WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

$oldFile = $data['file_path'] ?? '';

$isSuccess     = false;
$statusTitle   = "";
$statusMessage = "";
$hasNewFile    = !empty($_FILES["file"]["name"]) && $_FILES["file"]["error"] === UPLOAD_ERR_OK;

try {
    if ($hasNewFile) {
        $fileName     = basename($_FILES["file"]["name"]);
        $fileType     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $mimeType     = $_FILES["file"]["type"] ?? 'application/octet-stream';
        $uploadResult = uploadToSupabase($_FILES["file"]["tmp_name"], $fileName, $mimeType);

        if ($uploadResult['success']) {
            deleteFromSupabase($oldFile);
            $newUrl = $uploadResult['url'];

            $updateStmt = $pdo->prepare("UPDATE multimedia SET title = :title, description = :description, file_path = :file_path, file_type = :file_type WHERE id = :id");
            $updateStmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':file_path'   => $newUrl,
                ':file_type'   => $fileType,
                ':id'          => $id,
            ]);
            $isSuccess     = true;
            $statusTitle   = "Data berhasil diupdate.";
            $statusMessage = "Perubahan metadata dan penggantian berkas baru telah disimpan.";
        } else {
            $statusTitle   = "Gagal mengupload file baru.";
            $statusMessage = htmlspecialchars($uploadResult['error']);
        }
    } else {
        $updateStmt = $pdo->prepare("UPDATE multimedia SET title = :title, description = :description WHERE id = :id");
        $updateStmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':id'          => $id,
        ]);
        $isSuccess     = true;
        $statusTitle   = "Data berhasil diupdate.";
        $statusMessage = "Perubahan metadata telah disimpan.";
    }
} catch (PDOException $e) {
    $statusTitle   = "Gagal mengupdate data.";
    $statusMessage = "Error: " . htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Update — PeakPath</title>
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
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative selection:bg-[#C9F46B] selection:text-black">
    <div class="fixed inset-0 pointer-events-none bg-[radial-gradient(circle_at_top_left,rgba(201,244,107,0.12),transparent_45%),radial-gradient(circle_at_bottom_right,rgba(167,255,208,0.10),transparent_45%)]"></div>

    <div class="relative z-10 w-full max-w-lg reveal">
        <div class="bg-[#F6F0DD] text-[#03110E] rounded-[16px] p-[24px] sm:p-8 border border-[#C9F46B]/30 shadow-[0_24px_60px_rgba(0,0,0,0.65)]">
            <span class="inline-block font-mono-display text-[12px] font-semibold leading-[1.2] uppercase px-3 py-1 rounded-full <?php echo $isSuccess ? 'bg-[#03110E] text-[#A7FFD0]' : 'bg-red-950 text-red-200'; ?> mb-4">
                <?php echo $isSuccess ? 'UPDATE // RECORD #' . htmlspecialchars((string)$id) : 'UPDATE // FAILED'; ?>
            </span>

            <h2 class="font-mono-display text-2xl sm:text-3xl font-medium text-[#03110E] leading-tight mb-3">
                <?php echo $statusTitle; ?>
            </h2>

            <p class="font-serif-body text-xl text-[#03110E]/85 leading-[1.6] mb-8">
                <?php echo $statusMessage; ?>
            </p>

            <a href="list.php"
               class="inline-block px-6 py-3.5 bg-[#C9F46B] hover:bg-[#A7FFD0] text-[#000000] border border-[#03110E] font-mono-display text-[12px] font-semibold leading-[1.2] uppercase rounded-full transition">
                KEMBALI KE DAFTAR &rarr;
            </a>
        </div>
    </div>
</body>
</html>