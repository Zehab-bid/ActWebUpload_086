<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$upload_dir = 'uploads/';
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$files = [];

if (is_dir($upload_dir)) {
    foreach (scandir($upload_dir) as $filename) {
        if ($filename === '.' || $filename === '..') continue;

        $filepath = $upload_dir . $filename;
        if (!is_file($filepath)) continue;

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext)) continue;

        $size_bytes = filesize($filepath);
        if ($size_bytes < 1024) {
            $size_str = $size_bytes . ' B';
        } elseif ($size_bytes < 1024 * 1024) {
            $size_str = number_format($size_bytes / 1024, 2) . ' KB';
        } else {
            $size_str = number_format($size_bytes / (1024 * 1024), 2) . ' MB';
        }

        $files[] = [
            'name'     => $filename,
            'type'     => strtoupper($ext),
            'size'     => $size_str,
            'url'      => $upload_dir . rawurlencode($filename),
        ];
    }
}

echo json_encode(['success' => true, 'files' => $files]);
?>
