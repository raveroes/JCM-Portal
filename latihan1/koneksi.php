<?php
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function getEnvVar($key, $default = '') {
    $val = getenv($key);
    if ($val !== false && $val !== '') return $val;
    if (!empty($_ENV[$key])) return $_ENV[$key];
    if (!empty($_SERVER[$key])) return $_SERVER[$key];
    return $default;
}

$host = getEnvVar('DB_HOST', 'aws-1-ap-south-1.pooler.supabase.com');
$port = getEnvVar('DB_PORT', '6543');
$db   = getEnvVar('DB_NAME', 'postgres');
$user = getEnvVar('DB_USER', 'postgres.mmyuorhsnzuvkpblimws');
$pass = getEnvVar('DB_PASS');

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => true,
    ]);

    // Buat tabel assets otomatis di PostgreSQL jika belum ada
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS assets (
            id SERIAL PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            file_name TEXT NOT NULL,
            file_type VARCHAR(20) NOT NULL,
            file_size BIGINT NOT NULL DEFAULT 0,
            created_at TIMESTAMPTZ DEFAULT NOW()
        )
    ");
} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

function detectAssetMime($fileName, $fallbackMime = '') {
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $map = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'mp3'  => 'audio/mpeg',
        'wav'  => 'audio/wav',
        'ogg'  => 'audio/ogg',
    ];
    if (isset($map[$ext])) return $map[$ext];
    return !empty($fallbackMime) ? $fallbackMime : 'application/octet-stream';
}

function uploadAssetToSupabase($tmpFilePath, $originalFileName, $mimeType) {
    $supabaseUrl = rtrim(getEnvVar('SUPABASE_URL'), '/');
    $secretKey   = getEnvVar('SUPABASE_SECRET_KEY');
    $bucket      = 'multimedia';

    if (empty($supabaseUrl) || empty($secretKey)) {
        return ['success' => false, 'error' => 'Variabel SUPABASE_URL atau SUPABASE_SECRET_KEY belum diatur di Vercel.'];
    }

    $safeName        = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($originalFileName));
    $storageFileName = uniqid('media_', true) . '_' . $safeName;
    $uploadUrl       = $supabaseUrl . '/storage/v1/object/' . $bucket . '/latihan1/' . rawurlencode($storageFileName);
    $resolvedMime    = detectAssetMime($originalFileName, $mimeType);

    $fileData = file_get_contents($tmpFilePath);
    if ($fileData === false) {
        return ['success' => false, 'error' => 'Gagal membaca berkas sementara dari server.'];
    }

    $headers = [
        'apikey: ' . $secretKey,
        'Content-Type: ' . $resolvedMime,
        'x-upsert: true',
    ];
    if (strpos($secretKey, 'eyJ') === 0) {
        $headers[] = 'Authorization: Bearer ' . $secretKey;
    }

    $ch = curl_init($uploadUrl);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fileData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_USERAGENT, 'PHP-Vercel-Backend/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        $publicUrl = $supabaseUrl . '/storage/v1/object/public/' . $bucket . '/latihan1/' . rawurlencode($storageFileName);
        return ['success' => true, 'url' => $publicUrl];
    }

    return [
        'success' => false,
        'error'   => "Supabase Storage Error ($httpCode): " . ($curlErr ?: $response),
    ];
}

function deleteAssetFromSupabase($fileUrl) {
    $supabaseUrl = rtrim(getEnvVar('SUPABASE_URL'), '/');
    $secretKey   = getEnvVar('SUPABASE_SECRET_KEY');
    $bucket      = 'multimedia';
    $prefix      = $supabaseUrl . '/storage/v1/object/public/' . $bucket . '/';

    if (empty($fileUrl) || strpos($fileUrl, $prefix) !== 0) {
        return false;
    }

    $objectPath = substr($fileUrl, strlen($prefix));
    $deleteUrl  = $supabaseUrl . '/storage/v1/object/' . $bucket . '/' . $objectPath;

    $headers = ['apikey: ' . $secretKey];
    if (strpos($secretKey, 'eyJ') === 0) {
        $headers[] = 'Authorization: Bearer ' . $secretKey;
    }

    $ch = curl_init($deleteUrl);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_USERAGENT, 'PHP-Vercel-Backend/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($httpCode >= 200 && $httpCode < 300);
}
?>