<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID KRS tidak ditemukan'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("
        UPDATE krs_pengajuan
        SET status='Disetujui'
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'KRS berhasil disetujui'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengubah status'
        ]);
    }
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();