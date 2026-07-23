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

$id = trim($_POST['id'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($id === '' || $nim === '' || $nama === '' || $jurusan === '' || $alamat === '') {
    echo json_encode(['success' => false, 'message' => 'Semua data wajib diisi']);
    exit;
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare('SELECT nim FROM mahasiswa WHERE id = ? FOR UPDATE');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $mahasiswa = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$mahasiswa) {
        throw new Exception('Data mahasiswa tidak ditemukan');
    }

    $nimLama = $mahasiswa['nim'];
    $stmt = $conn->prepare('UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, alamat = ? WHERE id = ?');
    $stmt->bind_param('ssssi', $nim, $nama, $jurusan, $alamat, $id);
    if (!$stmt->execute()) {
        throw new Exception('NIM sudah digunakan atau data gagal diupdate');
    }
    $stmt->close();

    $password = password_hash($nim, PASSWORD_DEFAULT);
    $role = 'mahasiswa';
    $stmt = $conn->prepare('UPDATE users SET nama = ?, username = ?, password = ? WHERE username = ? AND role = ?');
    $stmt->bind_param('sssss', $nama, $nim, $password, $nimLama, $role);
    if (!$stmt->execute()) {
        throw new Exception('Username NIM sudah digunakan');
    }
    $akunDiperbarui = $stmt->affected_rows;
    $stmt->close();

    // Mendukung data mahasiswa lama yang belum memiliki akun login.
    if ($akunDiperbarui === 0) {
        $stmt = $conn->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $nim, $password, $role);
        if (!$stmt->execute()) {
            throw new Exception('Username NIM sudah digunakan');
        }
        $stmt->close();
    }

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Data mahasiswa dan akun login berhasil diupdate']);
} catch (Throwable $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
