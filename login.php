<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
include "db.php";

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username == "" || $password == "") {

        $response = [
            "success" => false,
            "message" => "Username dan Password wajib diisi."
        ];

        echo json_encode($response);
        exit;
    }

    // Satu akun hanya mempunyai satu role. Profil mahasiswa/dosen bersifat
    // opsional untuk admin, sehingga kedua tabel di-LEFT JOIN.
    $sql = "SELECT u.id, u.nama, u.username, u.password, u.role, u.status,
                   CASE WHEN u.role = 'mahasiswa' THEN m.nim END AS nim,
                   CASE WHEN u.role = 'dosen' THEN d.nidn END AS nidn
            FROM users u
            LEFT JOIN mahasiswa m ON m.user_id = u.id
            LEFT JOIN dosen d ON d.user_id = u.id
            WHERE u.username = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        $status = $user['status'] ?? 'aktif';

        if ($status != 'aktif') {

            $response = [
                "success" => false,
                "message" => "Akun dinonaktifkan."
            ];

            echo json_encode($response);
            exit;
        }

        if (password_verify($password, $user['password'])) {

            mysqli_query($conn, 'UPDATE users SET last_login = NOW() WHERE id = ' .
                (int) $user['id']);

            $response = [
                'success' => true,
                'message' => 'Login berhasil',
                'user' => [
                    'id' => (int) $user['id'],
                    'nama' => $user['nama'],
                    'username' => $user['username'],
                    'role' => strtolower($user['role']),
                    'nim' => $user['nim'],
                    'nidn' => $user['nidn'],
                ],
            ];
        } else {

            $response = [
                "success" => false,
                "message" => "Password salah."
            ];
        }
    } else {

        $response = [
            "success" => false,
            "message" => "Username tidak ditemukan."
        ];
    }

} else {

    $response = [
        "success" => false,
        "message" => "Metode request tidak valid."
    ];
}

if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

echo json_encode($response);
?>
