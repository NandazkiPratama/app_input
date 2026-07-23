<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nim === '' || $nama === '' || $jurusan === '' || $alamat === '') {
    echo json_encode(['success' => false, 'message' => 'Semua data wajib diisi']);
    exit;
}

$conn->begin_transaction();

try {
    // Setiap mahasiswa memperoleh akun login saat datanya diinput admin.
    $password = password_hash($nim, PASSWORD_DEFAULT);
    $role = 'mahasiswa';
    $stmt = $conn->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $nama, $nim, $password, $role);
    if (!$stmt->execute()) {
        throw new Exception('NIM sudah digunakan sebagai username');
    }
    $userId = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare('INSERT INTO mahasiswa (user_id, nim, nama, jurusan, alamat) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('issss', $userId, $nim, $nama, $jurusan, $alamat);
    if (!$stmt->execute()) {
        throw new Exception('NIM sudah digunakan atau data mahasiswa tidak valid');
    }
    $stmt->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Data mahasiswa dan akun login berhasil disimpan']);
} catch (Throwable $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
