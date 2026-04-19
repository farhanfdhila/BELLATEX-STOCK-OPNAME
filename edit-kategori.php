<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
    exit();
}

if (!isset($_GET['id'])) {
    echo '<script>alert("ID Kategori tidak ada"); window.location="data-kategori.php"</script>';
    exit();
}

$category_id = mysqli_real_escape_string($conn, $_GET['id']);

$kategori = mysqli_query($conn, "SELECT * FROM tb_category WHERE category_id = '" . $category_id . "' ");

if (mysqli_num_rows($kategori) == 0) {
    echo '<script>alert("Data Kategori tidak ditemukan"); window.location="data-kategori.php"</script>';
    exit();
}

$k = mysqli_fetch_object($kategori);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .box {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .input-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Penting agar padding tidak merusak layout */
        }
        .btn {
            background-color: #2c5e2e; /* Contoh warna hijau */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #4CAF50;
        }

    </style>
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <nav class="menu">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="profil.php">Profil</a></li>
                    <li><a href="data-kategori.php">Data Kategori</a></li>
                    <li><a href="data-produk.php">Data Produk</a></li>
                    <li><a href="keluar.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="navbar">
                <h1>Edit Kategori / Jenis</h1>
            </header>

            <section class="content-area">

                <div class="box">
                    <h3>Edit Data Kategori / Jenis</h3>
                    <form action="" method="POST">
                        <input type="text" name="nama" placeholder="Tambah Kategori / Jenis" class="input-control" value="<?php echo $k->category_name; ?>" required>
                        <input type="submit" name="submit" value="Submit" class="btn">
                    </form>
                    <?php
                    if (isset($_POST['submit'])) {

                        // 4. Amankan juga input dari form POST
                        $nama = ucwords(mysqli_real_escape_string($conn, $_POST['nama']));
                        $id_safe = $k->category_id; // Ambil ID dari objek $k yang sudah aman

                        $update = mysqli_query($conn, "UPDATE tb_category SET 
                                                           category_name = '" . $nama . "' 
                                                           WHERE category_id = '" . $id_safe . "' ");

                        if ($update) {
                            echo '<script>alert("Edit data berhasil")</script>';
                            echo '<script>window.location="data-kategori.php"</script>';
                        } else {
                            echo 'gagal ' . mysqli_error($conn);
                        }
                    }
                    ?>
                </div>
            </section>
        </main>
    </div>
</body>

</html>