    <?php

    header("Content-Type: application/json; charset=utf-8");
    header("Access-Control-Allow-Origin: *");

    require_once "db.php";

    $data = [];

    $sql = "
    SELECT
        id,
        nim,
        nama,
        mata_kuliah,
        semester,
        dosen,
        nilai,
        status
    FROM krs_pengajuan
    ORDER BY nama ASC
    ";

    $query = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);

    $conn->close();