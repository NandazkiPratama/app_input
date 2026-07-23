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

$nidn = trim($_POST['nidn'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$noHp = trim($_POST['no_hp'] ?? '');

if ($nidn === '' || $nama === '' || $email === '' || $noHp === '') {
    echo json_encode(['success' => false, 'message' => 'Semua data wajib diisi']);
    exit;
}

$conn->begin_transaction();

try {
    // Setiap dosen memperoleh akun login saat datanya diinput admin.
    $password = password_hash($nidn, PASSWORD_DEFAULT);
    $role = 'dosen';
    $stmt = $conn->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $nama, $nidn, $password, $role);
    if (!$stmt->execute()) {
        throw new Exception('NIDN sudah digunakan sebagai username');
    }
    $userId = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare('INSERT INTO dosen (user_id, nidn, nama, email, no_hp) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('issss', $userId, $nidn, $nama, $email, $noHp);
    if (!$stmt->execute()) {
        throw new Exception('NIDN sudah digunakan atau data dosen tidak valid');
    }
    $stmt->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Data dosen dan akun login berhasil disimpan']);
} catch (Throwable $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
