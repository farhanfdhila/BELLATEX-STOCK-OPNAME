<?php
session_start();
include 'db.php';

if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
    exit();
}

if (isset($_GET['id'])) {
    $id_kategori = mysqli_real_escape_string($conn, $_GET['id']);

    $delete = mysqli_query($conn, "DELETE FROM tb_category WHERE category_id = '" . $id_kategori . "' ");

    if ($delete) {
        echo '<script>alert("Data berhasil dihapus")</script>';
        echo '<script>window.location="data-kategori.php"</script>';
    } else {
        echo 'gagal ' . mysqli_error($conn);
    }
} else {
    echo '<script>window.location="data-kategori.php"</script>';
}