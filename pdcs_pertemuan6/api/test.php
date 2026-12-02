
<?php
require_once "../config.php";
require_once "../helpers/response.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {

    // GET berdasarkan ID
    if (isset($_GET['id'])) {

        $id = (int) $_GET['id'];

        $q = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id = ?");
        mysqli_stmt_bind_param($q, "i", $id);
        mysqli_stmt_execute($q);

        $r = mysqli_stmt_get_result($q);
        $data = mysqli_fetch_assoc($r);

        if (!$data) {
            sendResponse(false, "Data anggota tidak ditemukan", null, 404);
        }

        sendResponse(true, "Data anggota berhasil ditemukan", $data, 200);
    }

    // GET pencarian
    if (isset($_GET['search'])) {

        $search = "%" . $_GET['search'] . "%";

        $q = mysqli_prepare(
            $koneksi,
            "SELECT * FROM anggota
             WHERE nama_anggota LIKE ? OR kode_anggota LIKE ?"
        );

        mysqli_stmt_bind_param($q, "ss", $search, $search);
        mysqli_stmt_execute($q);

        $r = mysqli_stmt_get_result($q);
        $data = [];

        while ($row = mysqli_fetch_assoc($r)) {
            $data[] = $row;
        }

        sendResponse(true, "Pencarian anggota berhasil", $data, 200);
    }

    // GET pagination
    if (isset($_GET['page']) || isset($_GET['limit'])) {

        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, (int) $_GET['limit']) : 10;
        $offset = ($page - 1) * $limit;

        $q = mysqli_prepare(
            $koneksi,
            "SELECT * FROM anggota LIMIT ? OFFSET ?"
        );

        mysqli_stmt_bind_param($q, "ii", $limit, $offset);
        mysqli_stmt_execute($q);

        $r = mysqli_stmt_get_result($q);
        $data = [];

        while ($row = mysqli_fetch_assoc($r)) {
            $data[] = $row;
        }

        sendResponse(true, "Data anggota berhasil ditampilkan", $data, 200);
    }

    // GET semua data
    $q = mysqli_prepare($koneksi, "SELECT * FROM anggota");
    mysqli_stmt_execute($q);

    $r = mysqli_stmt_get_result($q);
    $data = [];

    while ($row = mysqli_fetch_assoc($r)) {
        $data[] = $row;
    }

    sendResponse(true, "Data anggota berhasil ditampilkan", $data, 200);

} else {

    sendResponse(false, "Method tidak diizinkan", null, 405);
}
