<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BELLATEX</title>
    <link rel="stylesheet" href="datkat.css">
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="store-name">
                BELLATEX
            </div>
            <nav class="menu">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="profil.php">Profil</a></li>
                    <li><a href="data-kategori.php">Data Kategori</a></li>
                    <li><a href="data-produk.php" class="active">Data Produk</a></li>
                    <li><a href="keluar.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="navbar">
                <h1>Data Produk</h1>
            </header>

            <section class="content-area">
                <div class="box">
                    <table border="1" cellspacing="0" class="table">
                        <h2>Table Data Produk</h2>
                        <a href="tambah-produk.php" class="btn-tambah" style="margin-bottom: 10px; display: inline-block;">Tambah Data</a>
                        <thead>
                            <tr>
                                <th width="60px">No</th>
                                <th>Kategori</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Deskripsi</th>
                                <th>Gambar</th>
                                <th>Status</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $produk = mysqli_query($conn, "SELECT * FROM tb_product LEFT JOIN tb_category USING (category_id) ORDER BY product_id DESC");
                            // Periksa jika data ada
                            if (mysqli_num_rows($produk) > 0) {
                                while ($row = mysqli_fetch_array($produk)) {
                            ?>
                                    <tr>
                                        <td><?php echo $no++ ?> </td>
                                        <td><?php echo $row['category_name'] ?></td>
                                        <td><?php echo $row['product_name'] ?></td>
                                        <td>Rp. <?php echo number_format ($row['product_price'])  ?></td>
                                        <td><?php echo $row['product_description'] ?></td>
                                        <td><img src="produk/<?php echo $row['product_image'] ?>" width="50px"></td>
                                        <td><?php echo ( $row['product_status'] == 0)? 'Tidak Aktif' : 'Aktif'?></td>
                                        <td>
                                            <a href="edit-produk.php?id=<?php echo $row['product_id'] ?>" class="btn-edit">Edit </a>
                                            <a href="proses-hapus.php?idp=<?php echo $row['product_id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin hapus ?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="3">Tidak ada data</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>

</html>