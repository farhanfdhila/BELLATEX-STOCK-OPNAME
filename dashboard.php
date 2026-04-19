<?php 
    session_start();
    if($_SESSION['status_login'] != true){
        echo '<script>window.location="login.php"</script>';
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BELLATEX</title>
    <link rel="stylesheet" href="dashboard.css"> 
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="store-name">
                BELLATEX
                </div>
            <nav class="menu">
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="profil.php">Profil</a></li>
                    <li><a href="data-kategori.php">Data Kategori</a></li>
                    <li><a href="data-produk.php">Data Produk</a></li>
                    <li><a href="keluar.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="navbar">
                <h1>Dashboard</h1>
                <div class="container">
                    <small>Copyright &copy; 2026 - BELLATEX</small>
                </div>
            </header>
            
            <section class="content-area">
                <h2>Selamat Datang <?php echo $_SESSION['a_global']->admin_name ?>!</h2>
                <!-- <p>Ini adalah area konten utama dashboard Anda. Anda bisa menambahkan widget, grafik, atau informasi penting lainnya di sini.</p> -->
                
                <!-- <div class="info-card">
                    <h3>Total Produk</h3>
                    <p>125</p>
                </div>
                <div class="info-card">
                    <h3>Kategori</h3>
                    <p>8</p>
                </div>
                <div class="info-card">
                    <h3>Penjualan Hari Ini</h3>
                    <p>Rp 5.000.000</p>
                </div> -->

                </footer>
            </section>
        </main>
    </div>
</body>
</html>