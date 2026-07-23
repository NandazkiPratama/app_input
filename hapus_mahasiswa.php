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

if ($id === '' && $nim === '') {
    echo json_encode(['success' => false, 'message' => 'ID atau NIM wajib diisi']);
    exit;
}

$conn->begin_transaction();

try {
    if ($id !== '') {
        $stmt = $conn->prepare('SELECT nim FROM mahasiswa WHERE id = ? FOR UPDATE');
        $stmt->bind_param('i', $id);
    } else {
        $stmt = $conn->prepare('SELECT nim FROM mahasiswa WHERE nim = ? FOR UPDATE');
        $stmt->bind_param('s', $nim);
    }
    $stmt->execute();
    $mahasiswa = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$mahasiswa) {
        throw new Exception('Data mahasiswa tidak ditemukan');
    }

    $nim = $mahasiswa['nim'];
    $stmt = $conn->prepare('DELETE FROM mahasiswa WHERE nim = ?');
    $stmt->bind_param('s', $nim);
    if (!$stmt->execute()) {
        throw new Exception('Data mahasiswa gagal dihapus');
    }
    $stmt->close();

    $role = 'mahasiswa';
    $stmt = $conn->prepare('DELETE FROM users WHERE username = ? AND role = ?');
    $stmt->bind_param('ss', $nim, $role);
    if (!$stmt->execute()) {
        throw new Exception('Akun login mahasiswa gagal dihapus');
    }
    $stmt->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Data mahasiswa dan akun login berhasil dihapus']);
} catch (Throwable $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
