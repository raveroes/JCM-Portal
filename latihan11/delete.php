<?php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT file_path FROM multimedia WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch();

    if ($data) {
        deleteFromSupabase($data['file_path']);
        $delStmt = $pdo->prepare("DELETE FROM multimedia WHERE id = :id");
        $delStmt->execute([':id' => $id]);
    }
}

header("Location: list.php?t=" . time());
exit;
?>