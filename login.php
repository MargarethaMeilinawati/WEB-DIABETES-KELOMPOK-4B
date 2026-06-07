<?php
include 'koneksi.php';
session_start();

// --- LOGIKA LOGIN ---
if (isset($_POST['proses_login'])) {
    $username = $_POST['user'];
    $password = $_POST['sandi'];
    
    // Sesuaikan Username & Password dengan huruf kapital di database
    $query = mysqli_query($koneksi, "SELECT * FROM register WHERE Username='$username' AND Password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['status'] = "login";
        header("location:index.php");
        exit();
    } else {
        echo "<script>alert('Gagal masuk! Periksa username/password.');</script>";
    }
}

// --- LOGIKA REGISTER ---
if (isset($_POST['proses_register'])) {
    $nama     = $_POST['namalengkap'];
    $username = $_POST['user'];
    $email    = $_POST['email'];
    $password = $_POST['sandi'];


    $sql = "INSERT INTO register (`Nama Lengkap`, Username, Email, Password) VALUES ('$nama', '$username', '$email', '$password')";
$query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login.');</script>";
    } else {
        echo "<script>alert('Gagal daftar: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabetes Polije | Auth</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            /* Background Hijau Gelap sesuai permintaan */
            background: #006666; 
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            overflow: hidden;
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 380px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 2px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .form-wrapper { display: none; }
        .form-wrapper.active { display: block; }

        /* Styling Input Group sesuai gambar referensi */
        .input-group {
            position: relative;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
        }

        .input-group i {
            position: absolute;
            left: 5px;
            top: 10px;
            font-size: 1.1rem;
            color: white;
        }

        .input-group input {
            width: 100%;
            padding: 10px 10px 10px 40px;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            font-size: 1rem;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        /* Button Border Putih */
        .btn-action {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid white;
            color: white;
            border-radius: 30px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 10px;
            transition: 0.3s;
            text-transform: capitalize;
        }

        .btn-action:hover {
            background: white;
            color: #0a1f0a;
        }

        .switch-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .switch-link span {
            color: #4ade80; /* Hijau cerah untuk link */
            cursor: pointer;
            font-weight: 600;
        }

        .switch-link span:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div id="login-section" class="form-wrapper active">
        <h2>LOGIN</h2>
        <form action="" method="POST">
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="user" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="sandi" placeholder="Password" required>
            </div>
            <button type="submit" name="proses_login" class="btn-action">Login</button>
        </form>
        <div class="switch-link">
            Belum punya akun? <span onclick="toggleForm('register-section')">Daftar disini</span>
        </div>
    </div>

    <div id="register-section" class="form-wrapper">
        <h2>REGISTER</h2>
        <form action="" method="POST">
            <div class="input-group">
                <i class="fa fa-user-circle"></i>
                <input type="text" name="namalengkap" placeholder="Full Name" required>
            </div>
            <div class="input-group">
                <i class="fa fa-address-book"></i>
                <input type="text" name="user" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="sandi" placeholder="Password" required>
            </div>
            <button type="submit" name="proses_register" class="btn-action">Register</button>
        </form>
        <div class="switch-link">
            Sudah punya akun? <span onclick="toggleForm('login-section')">Login disini</span>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk pindah tampilan form tanpa pindah file
    function toggleForm(id) {
        document.querySelectorAll('.form-wrapper').forEach(form => {
            form.classList.remove('active');
        });
        document.getElementById(id).classList.add('active');
    }
</script>

</body>
</html>