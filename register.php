<?php
include 'koneksi.php';

// Logika pendaftaran
if (isset($_POST['register'])) {
    // Mengambil data dari form (name="..." di input)
    $nama     = $_POST['namalengkap'];
    $username = $_POST['user'];
    $email    = $_POST['email'];
    $password = $_POST['sandi'];

    $query = mysqli_query($koneksi, "INSERT INTO register (`Nama Lengkap`, Username, Email, Password) VALUES ('$nama', '$username', '$email', '$password')");

    if ($query) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Diabetes Polije</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            /* Background Hijau Gelap dengan Gradasi */
            background: linear-gradient(135deg, #0a1f0a 0%, #1a3c1a 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            /* Efek Kaca (Glassmorphism) */
            background: rgba(255, 255, 255, 0.03); 
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 380px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            text-align: center;
        }

        h2 { 
            color: #ffffff; 
            margin-bottom: 35px; 
            letter-spacing: 3px; 
            text-transform: uppercase;
            font-weight: 600;
        }

        .input-group {
            position: relative;
            margin-bottom: 30px;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.4);
            transition: 0.3s;
        }

        .input-group:focus-within {
            border-bottom: 1.5px solid #4ade80; /* Hijau terang saat diklik */
        }

        .input-group i {
            position: absolute;
            color: rgba(255, 255, 255, 0.8);
            left: 5px;
            top: 10px;
            font-size: 1.1rem;
        }

        .input-group input {
            width: 100%;
            padding: 10px 10px 10px 40px;
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff;
            font-size: 0.95rem;
        }

        .input-group input::placeholder { 
            color: rgba(255, 255, 255, 0.5); 
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1.5px solid #ffffff;
            color: #ffffff;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: 0.4s;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .btn-register:hover {
            background: #ffffff;
            color: #0a1f0a;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }

        .login-link {
            margin-top: 25px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .login-link a { 
            color: #4ade80; 
            text-decoration: none; 
            font-weight: 600; 
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Register</h2>
        <form action="" method="POST">
            <div class="input-group">
                <i class="fa fa-user-circle"></i>
                <input type="text" name="namalengkap" placeholder="Nama Lengkap" required>
            </div>
            <div class="input-group">
                <i class="fa fa-user"></i>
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
            <button type="submit" name="register" class="btn-register">Register</button>
        </form>

        <p class="login-link">Sudah punya akun? <a href="login.php">Login disini</a></p>
    </div>

</body>
</html>