<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db.php";

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "ID tidak valid"
    ]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM jadwal WHERE id = ?");
$stmt->bind_param("i", $id);
$success = $stmt->execute();
$stmt->close();

echo json_encode([
    "success" => $success,
    "message" => $success
        ? "Data berhasil dihapus"
        : "Data gagal dihapus"
]);