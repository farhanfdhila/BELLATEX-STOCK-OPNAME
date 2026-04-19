<?php 
    session_start();
    include 'db.php'; // Pastikan Anda memiliki file koneksi db.php
    if($_SESSION['status_login'] != true){
        echo '<script>window.location="login.php"</script>';
    }

    $quey = mysqli_query($conn, "SELECT * FROM tb_admin WHERE admin_id = '".$_SESSION['id']."' ");;
    $d = mysqli_fetch_object($quey);

    // --- LOGIC UNTUK UPDATE PROFIL ---
    if(isset($_POST['submit'])){

        // Ambil data dari form, amankan dengan mysqli_real_escape_string
        $nama   = mysqli_real_escape_string($conn, ucwords($_POST['nama']));
        $user   = mysqli_real_escape_string($conn, $_POST['user']);
        $hp     = mysqli_real_escape_string($conn, $_POST['hp']);
        $email  = mysqli_real_escape_string($conn, $_POST['email']);
        $alamat = mysqli_real_escape_string($conn, ucwords($_POST['alamat']));

        // Query update
        $update = mysqli_query($conn, "UPDATE tb_admin SET 
                                admin_name = '".$nama."',
                                username = '".$user."',
                                admin_telp = '".$hp."',
                                admin_email = '".$email."',
                                admin_addres = '".$alamat."'
                                WHERE admin_id = '".$_SESSION['id']."' ");
        
        if($update){
            echo '<script>alert("Ubah data berhasil")</script>';
            // Update data session agar langsung berubah
            $d = mysqli_query($conn, "SELECT * FROM tb_admin WHERE admin_id = '".$_SESSION['id']."' ");
            $_SESSION['a_global'] = mysqli_fetch_object($d);
            echo '<script>window.location="profil.php"</script>';
        } else {
            echo 'gagal '.mysqli_error($conn);
        }
    }

    // --- LOGIC UNTUK UBAH PASSWORD ---
    if(isset($_POST['ubah_password'])){

        $pass1  = mysqli_real_escape_string($conn, $_POST['pass1']);
        $pass2  = mysqli_real_escape_string($conn, $_POST['pass2']);

        if($pass2 != $pass1){
            echo '<script>alert("Konfirmasi Password Baru tidak sesuai")</script>';
        } else {
            // Ganti password (disarankan menggunakan hashing yang lebih kuat seperti password_hash)
            // Di sini saya gunakan MD5 asumsi dari kode Anda sebelumnya
            $update_pass = mysqli_query($conn, "UPDATE tb_admin SET 
                                    password = '".MD5($pass1)."'
                                    WHERE admin_id = '".$_SESSION['id']."' ");
            if($update_pass){
                echo '<script>alert("Ubah password berhasil")</script>';
                echo '<script>window.location="profil.php"</script>';
            } else {
                echo 'gagal '.mysqli_error($conn);
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | Bellatex</title>
    <link rel="stylesheet" href="dashboard.css"> 
    <style>
        /* Tambahan CSS kecil untuk form, Anda bisa pindahkan ke dashboard.css */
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
            <div class="store-name">
                BELLATEX
            </div>
            <nav class="menu">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li> 
                    <li><a href="profil.php" class="active">Profil</a></li> 
                    <li><a href="data-kategori.php">Data Kategori</a></li>
                    <li><a href="data-produk.php">Data Produk</a></li>
                    <li><a href="keluar.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="navbar">
                <h1>Profil</h1>
            </header>

            <section class="content-area">
                
                <div class="box">
                    <h3>Ubah Profil</h3>
                    <form action="" method="POST">
                        <input type="text" name="nama" placeholder="Nama Lengkap" class="input-control" value="<?php echo $d->admin_name ?>" required>
                        <input type="text" name="user" placeholder="Username" class="input-control" value="<?php echo $d->username ?>" required>
                        <input type="text" name="hp" placeholder="No Hp" class="input-control" value="<?php echo $d->admin_telp ?>" required>
                        <input type="email" name="email" placeholder="Email" class="input-control" value="<?php echo $d->admin_email ?>" required>
                        <input type="text" name="alamat" placeholder="Alamat" class="input-control" value="<?php echo $d->admin_addres ?>" required>
                        <input type="submit" name="submit" value="Ubah Profil" class="btn">
                    </form>
                </div>

                <div class="box">
                    <h3>Ubah Password</h3>
                    <form action="" method="POST">
                        <input type="password" name="pass1" placeholder="Password Baru" class="input-control" required>
                        <input type="password" name="pass2" placeholder="Konfirmasi Password Baru" class="input-control" required>
                        <input type="submit" name="ubah_password" value="Ubah Password" class="btn">
                    </form>
                </div>

            </section>
        </main>
    </div>
</body>
</html>