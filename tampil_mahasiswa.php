<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/db.php';

$nim = isset($_GET['nim']) ? trim($_GET['nim']) : '';

if ($nim !== '') {
    $stmt = $conn->prepare('SELECT * FROM mahasiswa WHERE nim = ?');
    $stmt->bind_param('s', $nim);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $row ?: null]);
    $stmt->close();
} else {
    $result = $conn->query('SELECT * FROM mahasiswa ORDER BY id DESC');
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $rows]);
}

$conn->close();
