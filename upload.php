<?php
header('Content-Type: application/json');

$target_dir = "uploads/";

// Buat folder uploads jika belum ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

$original_name = basename($_FILES["fileToUpload"]["name"]);
$target_file   = $target_dir . $original_name;
$uploadOk      = 1;
$fileType      = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Validasi: hanya izinkan file gambar sungguhan (cek MIME dari konten)
$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
if ($check === false) {
    echo json_encode(['success' => false, 'message' => 'Berkas bukan gambar yang valid.']);
    exit;
}

// Validasi ekstensi
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
if (!in_array($fileType, $allowed_ext)) {
    echo json_encode(['success' => false, 'message' => 'Hanya berkas JPG, JPEG, PNG, GIF, dan WEBP yang diperbolehkan.']);
    exit;
}

// Periksa ukuran (maks 2 MB)
if ($_FILES["fileToUpload"]["size"] > 2 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Berkas terlalu besar. Maksimal 2 MB.']);
    exit;
}

// Jika nama file sudah ada, tambahkan angka di belakang
$base = pathinfo($original_name, PATHINFO_FILENAME);
$ext  = pathinfo($original_name, PATHINFO_EXTENSION);
$counter = 1;
while (file_exists($target_file)) {
    $target_file = $target_dir . $base . '_' . $counter . '.' . $ext;
    $counter++;
}
$saved_name = basename($target_file);

if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    $size_bytes = filesize($target_file);
    if ($size_bytes < 1024) $size_str = $size_bytes . ' B';
    elseif ($size_bytes < 1048576) $size_str = number_format($size_bytes / 1024, 2) . ' KB';
    else $size_str = number_format($size_bytes / 1048576, 2) . ' MB';

    echo json_encode([
        'success' => true,
        'message' => 'Berkas berhasil diunggah.',
        'file' => [
            'name' => $saved_name,
            'type' => strtoupper($ext),
            'size' => $size_str,
            'url'  => $target_dir . rawurlencode($saved_name),
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal memindahkan berkas ke server.']);
}
?>
