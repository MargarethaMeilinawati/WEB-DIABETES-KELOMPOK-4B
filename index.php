<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "register");

// Logout Logic
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header("location:index.php");
    exit();
}

// Login Logic
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Perhatikan penggunaan backtick ` untuk kolom dengan spasi
    $query = "SELECT * FROM register WHERE Username = '$username' AND Password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['status'] = "login";
        // Gunakan kunci array dengan spasi yang benar
        $_SESSION['user_name'] = $row['Nama Lengkap']; 
        header("location:index.php");
        exit();
    } else { 
        $error = "Username atau Password salah!"; 
    }
}

// Register Logic
if (isset($_POST['register'])) {
    $nama = $_POST['nama_reg'];
    $user = $_POST['user_reg'];
    $email = $_POST['email_reg'];
    $pass = $_POST['pass_reg'];
    
    // Gunakan backtick untuk nama kolom dengan spasi
    $query = "INSERT INTO register (`Nama Lengkap`, Username, Email, Password) VALUES ('$nama', '$user', '$email', '$pass')";
    
    if(mysqli_query($conn, $query)) { 
        $success_reg = "Registrasi Berhasil! Silakan Login."; 
    } else {
        $error = "Gagal registrasi: " . mysqli_error($conn);
    }
}

$is_login = isset($_SESSION['status']) && $_SESSION['status'] == "login";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diabetes | Politeknik Negeri Jember</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary: #006666;      /* Warna navbar & tema utama hijau */
            --primary-light: #f0f7f7;
            --secondary: #f4f7f6;    /* Warna background halaman utama putih/abu terang */
            --accent: #ff6b6b;       
            --text-dark: #2d3436;
            --text-muted: #636e72;
            --white: #ffffff;
            --border-color: #b3d9d9;
            --shadow-sm: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 24px rgba(0,102,102,0.08);
            --radius-md: 12px;
            --radius-lg: 20px;
        }

        /* Reset & Base Styles */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; 
        }
        
        body { 
            background-color: var(--secondary); 
            color: var(--text-dark); 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            line-height: 1.5; 
        }

        /* Navigation Bar */
        nav {
            background-color: var(--primary);
            padding: 1rem 4% 1rem 1.5%; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12); 
        }

        .logo {
            display: flex;
            align-items: center; 
            gap: 14px; 
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-right: auto; 
        }
        .logo:hover { transform: scale(1.02); }
        .logo img { 
            height: 42px; 
            width: auto; 
            display: block; 
        }
        
        .logo-text {
            color: var(--white);
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            white-space: nowrap; 
            margin-left: 2px;
            margin-right: 40px; 
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .nav-links { 
            list-style: none; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }
        .nav-links li { margin-left: 5px; }
        .nav-links a { 
            color: var(--white); 
            text-decoration: none; 
            font-weight: 500; 
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease; 
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 20px;
        }
        .nav-links a:hover, .nav-links a.active { 
            background: rgba(255, 255, 255, 0.15); 
            color: var(--white); 
        }

        .nav-links li a.logout-btn {
            background-color: var(--accent);
            color: var(--white);
            box-shadow: 0 2px 6px rgba(255, 107, 107, 0.3);
        }
        .nav-links li a.logout-btn:hover {
            background-color: #ff5252 !important;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.5);
            transform: translateY(-1px);
        }

        /* Banner Informasi Nama User */
        .user-welcome-badge {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            margin-right: 10px;
        }

        /* Form Login & Register Wrapper */
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 5%;
            background: linear-gradient(135deg, var(--primary-light) 0%, #e6f2f2 100%);
            min-height: calc(100vh - 74px);
        }
        .login-box {
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: 0 15px 35px rgba(0, 102, 102, 0.1);
            width: 100%;
            max-width: 450px;
            border: 1px solid var(--border-color);
            text-align: center;
        }
        .login-box h2 {
            color: var(--primary);
            font-size: 2.2rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .login-box p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 25px;
        }
        .login-form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .login-form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }
        .login-input-icon {
            position: relative;
        }
        .login-input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
        }
        .login-input-icon input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            outline: none;
        }
        .login-input-icon input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 102, 102, 0.1);
        }
        .login-btn {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 102, 102, 0.2);
            margin-top: 10px;
        }
        .login-btn:hover {
            background: #004d4d;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 102, 102, 0.3);
        }
        .switch-auth-text {
            margin-top: 20px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .switch-auth-text a {
            color: var(--primary);
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .switch-auth-text a:hover {
            text-decoration: none;
        }
        .login-error-msg {
            background: #ffeaea;
            color: #d63031;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            border-left: 4px solid #d63031;
        }
        .reg-success-msg {
            background: #e3faf3;
            color: #2ecc71;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
        }

        /* Hero Slideshow */
        .slideshow-container {
            max-width: 800px;
            position: relative;
            margin: 20px auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background-color: #ddd;
            height: 450px;
        }
        .mySlides { display: none; height: 100%; }
        .mySlides img { width: 100%; height: 100%; object-fit: cover; }
        .slide-text {
            position: absolute; bottom: 30px; left: 30px;
            background: rgba(0, 102, 102, 0.85); color: white;
            padding: 15px 25px; border-radius: 8px;
            font-size: 1.2rem; font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* Layout Main Containers */
        .tab-content { display: none; padding: 40px 5%; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .section-title {
            text-align: center;
            margin-bottom: 35px;
            color: var(--text-dark);
            font-size: 2rem;
        }

        .header-content {
            text-align: center;
            margin: 40px auto 20px auto;
            max-width: 800px;
            padding: 0 20px;
        }
        .header-content h1 { font-size: 2.2rem; margin-bottom: 20px; color: var(--text-dark); }
        .header-content h2 { color: var(--primary); margin-bottom: 10px; }
        .header-content p { color: #555; line-height: 1.6; text-align: center; font-size: 1.1rem; }

        /* Grid Komponen Home */
        .grid-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin: 30px auto 10px auto;
            max-width: 1200px;
        }

        .type-card {
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            border-top: 5px solid var(--primary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            width: 350px; 
            display: flex;
            flex-direction: column;
            text-align: justify;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .type-card:hover {
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(0, 102, 102, 0.15); 
        }
        .type-card h3 { text-align: center; margin-bottom: 15px; color: var(--primary); border: none; padding: 0; }

       
        .central-lock-container {
            max-width: 320px;
            margin: 40px auto;
            background: var(--white);
            border: 1px solid var(--border-color);
            padding: 25px;
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px rgba(0, 102, 102, 0.05);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .central-lock-icon {
            width: 50px;
            height: 50px;
            background-color: #ffeaea;
            color: #d63031;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 10px rgba(214, 48, 49, 0.1);
        }

        
        .central-readmore-btn {
            background-color: var(--primary);
            color: var(--white);
            padding: 11px 28px;
            border-radius: 25px;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 102, 102, 0.2);
            transition: all 0.3s ease;
        }
        .central-lock-container:hover .central-readmore-btn {
            background-color: #004d4d;
            box-shadow: 0 6px 18px rgba(0, 102, 102, 0.3);
            transform: translateY(-2px);
        }

        /* Tautan Selengkapnya Sesudah Login */
        .read-more-link {
            display: inline-block;
            margin-top: auto;
            padding-top: 20px;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }
        .type-card:hover .read-more-link { text-decoration: none; }

        /* Grid Layout Utama Halaman Lanjutan */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr); 
            gap: 25px;
            margin: 30px auto;
            max-width: 1200px;
        }

        /* Base Card Component Styling */
        .card { 
            background: var(--white); 
            padding: 25px; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0, 102, 102, 0.05); 
            text-align: justify;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            grid-column: span 2; 
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }

        .card.full-width {
            grid-column: span 6; 
            margin-bottom: 5px;
        }

        .card.type-bottom-card {
            grid-column: span 2;
        }
        .content-grid .type-bottom-card:nth-last-child(2) {
            grid-column: 2 / span 2; 
        }
        .content-grid .type-bottom-card:last-child {
            grid-column: 4 / span 2; 
        }

        .card.gestasional-bottom-card {
            grid-column: span 2;
        }

        .card h3 {
            color: var(--primary);
            margin-bottom: 15px; 
            font-size: 1.3rem;
            text-align: center;  
        }
        
        .card.full-width h3 {
            text-align: left;
            border-left: 4px solid var(--primary);
            padding-left: 10px;
        }

        .card p { margin-bottom: 8px; } 
        .card ul { margin-left: 20px; margin-bottom: 10px; }
        .card ul li { margin-bottom: 4px; } 

        .card a.read-more-btn {
            margin-top: auto;
            padding-top: 12px;
            display: inline-block;
            font-weight: 600;
            text-decoration: none;
            color: var(--primary);
            text-align: center; 
            transition: color 0.2s ease;
        }
        .card a.read-more-btn:hover { text-decoration: none; }

        /* Tabel Comparison Section */
        .table-section {
            max-width: 900px;
            margin: 40px auto;
            background: var(--white);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 102, 102, 0.05);
            overflow-x: auto;
            border: 1px solid var(--border-color);
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .comparison-table th, .comparison-table td {
            border: 1px solid var(--border-color);
            padding: 12px;
            text-align: left;
            font-size: 0.95rem;
        }
        .comparison-table th {
            background-color: var(--primary);
            color: var(--white);
            text-align: center;
        }
        .comparison-table tr:nth-child(even) { background-color: #f0f7f7; }

        /* Tim Pengembang Layout (Flip Card) */
        .dev-grid {
            display: flex;
            flex-direction: row;        
            justify-content: center;    
            align-items: stretch;       
            gap: 20px;                  
            margin-top: 30px;
            max-width: 1200px;          
            margin-left: auto;
            margin-right: auto;
        }

        .dev-card-wrapper {
            flex: 1;
            min-width: 260px;
            height: 350px; 
            perspective: 1000px; 
            cursor: pointer;
        }

        .dev-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s ease;
            transform-style: preserve-3d;
        }

        .dev-card-wrapper:hover .dev-card-inner {
            transform: rotateY(180deg);
        }

        .dev-card-front, .dev-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 20px rgba(0, 102, 102, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
        }

        .dev-card-front { background: var(--white); color: var(--text-dark); }
        .dev-card-back { background: #f0f7f7; color: var(--text-dark); transform: rotateY(180deg); justify-content: center; text-align: left; padding: 20px; }
        .dev-card-front img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid var(--primary); margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .dev-card-front h4 { color: var(--text-dark); margin-bottom: 5px; font-size: 1.05rem; }
        .dev-card-front p { color: #636e72; font-size: 0.9rem; margin-bottom: 15px; }

        .jobdesk-title { font-size: 1.1rem; color: var(--primary); font-weight: 700; margin-bottom: 15px; border-bottom: 2px solid var(--primary); width: 100%; padding-bottom: 5px; text-align: center; }
        .jobdesk-list { list-style: none; padding: 0; margin: 0; width: 100%; }
        .jobdesk-list li { font-size: 0.9rem; color: #333; margin-bottom: 10px; line-height: 1.4; position: relative; padding-left: 20px; }
        .jobdesk-list li::before { content: "✔"; position: absolute; left: 0; top: 0; color: var(--primary); font-weight: bold; }

        footer { background: var(--text-dark); color: white; text-align: center; padding: 30px; margin-top: auto; }
        a { color: var(--primary); } 

        .footer-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: left;
            padding: 20px 5%;
        }
        .footer-section h3 {
            color: #b3d9d9;
            font-size: 1.2rem;
            margin-bottom: 20px;
            border-left: 3px solid var(--primary);
            padding-left: 10px;
        }
        .footer-section p, .footer-section ul { font-size: 0.9rem; color: #d1d8e0; line-height: 1.8; }
        .footer-section ul { list-style: none; margin: 0; padding: 0; }
        .footer-section ul li { margin-bottom: 10px; }
        .footer-section ul li i { margin-right: 10px; color: #b3d9d9; width: 16px; text-align: center; }
        .footer-section ul li a { color: #d1d8e0; text-decoration: none; transition: color 0.3s ease; cursor: pointer; }
        .footer-section ul li a:hover { color: var(--white); text-decoration: none; }
        .footer-bottom { border-top: 1px solid #4b5563; margin-top: 30px; padding-top: 20px; font-size: 0.85rem; color: #a4b0be; }
        nav { background-color: #006666; padding: 1rem 4%; display: flex; justify-content: space-between; align-items: center; color: white; }
        .nav-links { display: flex; list-style: none; gap: 15px; }
        footer { background: #2d3436; color: white; text-align: center; padding: 30px; }
    </style>
</head>
<body>

    <nav>
        <div class="logo" onclick="location.reload()">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgCHqh261vtbwNZ8guc0SRwCb14hdFQnB_bVdhGN90fhPHY3m1pqYG4pFgpUaiJZDQ0liDoZbbnxylVLDRLXto-ptGzqSHUr60_W10b8E4B0T7AQVnkVkP1LF1Rcf6jb7_pJBhs55LTnRR86Zz7K80oO0yn2-st95qiQKYsKpEmAsW1as9yEvSUvDfJVw/s1583/Logo%20Politeknik%20Negeri%20Jember.png" alt="Logo Polije 1">
            <img src="https://polije.ac.id/wp-content/uploads/2021/11/Logo-branding.png" alt="Logo Polije 2">
        </div>    
        <ul class="nav-links">
            <li><a onclick="openTab('home', event)" id="defaultOpen">Home</a></li>
            
            <?php if ($is_login && isset($_SESSION['user_name'])): ?>
                <li><a onclick="openTab('tipe1', event)" id="nav-tipe1">Diabetes Tipe 1</a></li>
                <li><a onclick="openTab('tipe2', event)" id="nav-tipe2">Diabetes Tipe 2</a></li>
                <li><a onclick="openTab('gestasional', event)" id="nav-gestasional">Diabetes Gestasional</a></li>
                <li><a onclick="openTab('pengembang', event)" id="nav-pengembang">About Us</a></li>
                <li><div class="user-welcome-badge"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></div></li>
                <li><a href="?action=logout" class="logout-btn">Logout</a></li>
            <?php else: ?>
                <li><a onclick="openTab('login-section', event)" id="nav-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- TAB LOGIN & REGISTER -->
    <?php if (!$is_login): ?>
        <div id="login-section" class="tab-content">
            <div class="login-wrapper">
                
                <!-- FORM 1: LOGIN BOX -->
                <div class="login-box" id="box-login-form">
                    <h2>Diabetes</h2>
                    <p>Politeknik Negeri Jember</p>
                    
                    <?php if (isset($error)): ?>
                        <div class="login-error-msg"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if (isset($success_reg)): ?>
                        <div class="reg-success-msg"><?php echo $success_reg; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="login-form-group">
                            <label>Username</label>
                            <div class="login-input-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" name="username" placeholder="Masukkan Username" required>
                            </div>
                        </div>
                        <div class="login-form-group">
                            <label>Password</label>
                            <div class="login-input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="login-btn">LOGIN</button>
                    </form>
                    <div class="switch-auth-text">Belum punya akun? <a onclick="toggleAuthForm('register')">Daftar Sekarang</a></div>
                </div>

                <div class="login-box" id="box-register-form" style="display: none;">
    <h2>Registrasi</h2>
    <p>Buat Akun Diabetes Anda</p>

    <form action="" method="POST">
        <div class="login-form-group">
            <label>Nama Lengkap</label>
            <div class="login-input-icon">
                <i class="fas fa-id-card"></i>
                <input type="text" name="nama_reg" placeholder="Masukkan nama lengkap Anda" required>
            </div>
        </div>
        <div class="login-form-group">
            <label>Username Baru</label>
            <div class="login-input-icon">
                <i class="fas fa-user-plus"></i>
                <input type="text" name="user_reg" placeholder="Tentukan username baru" required>
            </div>
        </div>
        <div class="login-form-group">
            <label>Email</label>
            <div class="login-input-icon">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email_reg" placeholder="Masukkan email Anda" required>
            </div>
        </div>
        <div class="login-form-group">
            <label>Password Baru</label>
            <div class="login-input-icon">
                <i class="fas fa-key"></i>
                <input type="password" name="pass_reg" placeholder="Buat kata sandi" required>
            </div>
        </div>
        <div class="login-form-group">
            <label>Konfirmasi Password</label>
            <div class="login-input-icon">
                <i class="fas fa-key"></i>
                <input type="password" name="pass_reg" placeholder="Konfirmasi kata sandi" required>
            </div>
        </div>
        <button type="submit" name="register" class="login-btn">Buat Akun Baru</button>
    </form>
    <div class="switch-auth-text">Sudah punya akun? <a onclick="toggleAuthForm('login')">Login</a></div>
</div>

            </div>
        </div>
    <?php endif; ?>

    <!-- Tab HOME -->
    <div id="home" class="tab-content">
        <div class="slideshow-container">
            <div class="mySlides">
                <img src="https://d1bpj0tv6vfxyp.cloudfront.net/cekdiabetesmellitusdenganpemeriksaaninihalodoc.jpg" alt="Lab">
                <div class="slide-text">Kenali Gejala Diabetes</div>
            </div>
            <div class="mySlides">
                <img src="https://ugm.ac.id/galleries/crop/15084--730x420px.jpg" alt="Healthy Food">
                <div class="slide-text">Pola Makan Adalah Kunci</div>
            </div>
            <div class="mySlides">
                <img src="https://d1vbn70lmn1nqe.cloudfront.net/prod/wp-content/uploads/2021/06/15012412/kesehatan-olahraga.jpg" alt="Olahraga">
                <div class="slide-text">Aktivitas Fisik Mempengaruhi Kesehatan</div>
            </div>
        </div>

        <div class="header-content">
            <h2>SATU LANGKAH KECIL, UNTUK HIDUP LEBIH BERARTI</h2>
            <h3 style="margin-top: 15px;"><strong>Apa itu Diabetes?</strong></h3>
            <p>penyakit kronis yang mengganggu kemampuan tubuh dalam mengolah gula (glukosa) darah menjadi energi yang ditandai dengan tingginya kadar gula darah.</p>
        </div>

        <!-- AREA GRID KARTU UTAMA -->
        <div class="grid-container">
            
            <!-- KARTU 1 -->
            <div class="type-card">
                <h3><strong>Diabetes Tipe 1</strong></h3>
                <p>Diabetes tipe 1 adalah kondisi kadar gula darah yang tinggi akibat tubuh tidak menghasilkan cukup insulin. Diabetes tipe 1 tergolong penyakit autoimun yang biasanya terjadi pada anak-anak dan remaja.</p>
                <?php if ($is_login): ?>
                    <a class="read-more-link" onclick="navigateToTab('tipe1', 'nav-tipe1')">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>
            </div>

            <!-- KARTU 2 -->
            <div class="type-card">
                <h3><strong>Diabetes Tipe 2</strong></h3>
                <p>Diabetes tipe 2 adalah penyakit yang menyebabkan kadar gula darah meningkat akibat kelainan pada kemampuan tubuh untuk menggunakan hormon insulin. Diabetes tipe 2 merupakan jenis diabetes yang paling sering terjadi.</p>
                <?php if ($is_login): ?>
                    <a class="read-more-link" onclick="navigateToTab('tipe2', 'nav-tipe2')">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>
            </div>

            <!-- KARTU 3 -->
            <div class="type-card">
                <h3><strong>Diabetes Gestasional</strong></h3>
                <p>Diabetes melitus gestasional (DMG) merupakan suatu keadaan intoleransi glukosa pada ibu hamil yang sebelumnya belum pernah didiagnosis menderita diabetes melitus sehingga terjadi peningkatan kadar gula darah selama kehamilan.</p>
                <?php if ($is_login): ?>
                    <a class="read-more-link" onclick="navigateToTab('gestasional', 'nav-gestasional')">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>
            </div>

        </div>

        <!-- RENDER KOTAK GEMBOK MINIMALIS MODERN TUNGGAL (Hanya Aktif Sebelum Login) -->
        <?php if (!$is_login): ?>
            <div class="central-lock-container">
                <div class="central-lock-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <button class="central-readmore-btn" onclick="triggerLockAlert()">
                    Baca Selengkapnya 🔒
                </button>
            </div>
        <?php endif; ?>
        
        <!-- AREA TABEL -->
        <?php if ($is_login): ?>
            <div class="table-section">
                <h3 style="text-align: center; color: var(--primary); margin-bottom: 10px;">Perbedaan Tipe Diabetes</h3>
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>Aspek</th>
                            <th>Tipe 1</th>
                            <th>Tipe 2</th>
                            <th>Gestasional</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Penyebab</strong></td>
                            <td>Faktor Genetik & Lingkungan</td>
                            <td>Obesitas & Stres berkepanjangan</td>
                            <td>Perubahan Hormon Kehamilan</td>
                        </tr>
                        <tr>
                            <td><strong>Gejala</strong></td>
                            <td>Sering merasa haus & lapar</td>
                            <td>Sering buang air kecil & tubuh terasa lelah</td>
                            <td>Vertigo & Kelelahan</td>
                        </tr>
                        <tr>
                            <td><strong>Faktor Risiko</strong></td>
                            <td>ketidakmampuan pankreas untuk memproduksi cukup insulin</td>
                            <td>Tekanan darah tinggi</td>
                            <td>Peningkatan berat badan selama kehamilan tinggi</td>
                        </tr>
                        <tr>
                            <td><strong>Pencegahan</strong></td>
                            <td>Mengendalikan stres dengan baik</td>
                            <td>Berolahraga secara rutin</td>
                            <td>Mengonsumsi makanan tinggi protein</td>
                        </tr>
                        <tr>
                            <td><strong>Komplikasi</strong></td>
                            <td>Kerusakan Mata</td>
                            <td>Kerusakan mata (retinopati diabetik)</td>
                            <td>Meningkatkan risiko persalinan sesar</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- KUNCI SERVER-SIDE PHP MUTLAK -->
    <?php if ($is_login): ?>

        <!-- Halaman Diabetes Tipe 1 -->
        <div id="tipe1" class="tab-content">
            <h2 class="section-title">Diabetes Melitus Tipe 1</h2>
            <div class="content-grid">
                <div class="card full-width">
                    <h3>Pengertian</h3>
                    <p>Diabetes tipe 1 adalah kondisi kadar gula darah yang tinggi akibat tubuh tidak menghasilkan cukup insulin. Diabetes tipe 1 tergolong penyakit autoimun yang biasanya terjadi pada anak anak dan remaja.</p>
                    <p>Kadar gula darah dikontrol oleh hormon insulin yang dihasilkan oleh <a href="https://www.alodokter.com/fungsi-pankreas-dan-penanganan-gangguan-pankreas" target="_blank">pankreas</a>. Ketika makanan yang masuk ke dalam tubuh dicerna, insulin akan diproduksi agar gula darah dapat masuk ke dalam sel untuk diubah menjadi energi.</p>
                </div>
                <div class="card">
                    <h3>Penyebab</h3>
                    <p>Penyebab utama Diabetes Mellitus tipe 1 belum sepenuhnya dipahami.</p>
                    <ul style="margin-left: 20px;">
                        <li>Faktor Genetik meningkatkan risiko terkena penyakit ini</li>
                        <li>Faktor Lingkungan menjadi pemicu bagi mereka yang memiliki kecenderungan genetik</li>
                    </ul> 
                    <a href="https://ayosehat.kemkes.go.id/topik-penyakit/diabetes-penyakit-ginjal/diabetes-melitus-tipe-1" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card">
                    <h3>Gejala</h3>
                    <ul style="margin-left: 20px;">
                        <li>Sering buang air kecil <a href="https://www.alodokter.com/penyebab-anak-sering-buang-air-kecil-dan-cara-mengatasinya" target="_blank">(polyuria)</a></li>
                        <li>Sering merasa haus <a href="https://hellosehat.com/sehat/gejala-umum/polidipsia/" target="_blank">(polidipsia)</a></li>
                        <li>Sering merasa lapar <a href="https://hellosehat.com/nutrisi/tips-makan-sehat/apa-itu-polifagia/" target="_blank">(polyphagia)</a></li>
                        <li>Kelelahan terus menerus</li>
                        <li>Merasa kaku atau kesemutan pada kaki</li>
                    </ul>   
                    <a href="https://www.halodoc.com/kesehatan/diabetes-tipe-1" target="_blank" class="read-more-btn">Baca Selengkapnya</a> 
                </div>
                <div class="card">
                    <h3>Faktor Risiko</h3>
                    <p>Ketidakmampuan pankreas untuk memproduksi cukup insulin, sehingga glukosa di dalam darah tidak dapat masuk ke dalam sel. Gangguan pada pankreas ini diduga karena proses autoimun, yaitu ketika sistem kekebalan tubuh seseorang menyerang sel-sel tubuh yang sehat.</p> 
                    <a href="https://www.halodoc.com/kesehatan/diabetes-tipe-1" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card type-bottom-card">
                    <h3>Pencegahan</h3>
                    <ul style="margin-left: 20px;">
                        <li>Mengendalikan stres dengan baik</li>
                        <li>Menghentikan kebiasaan merokok</li>
                        <li>Mengonsumsi <a href="https://ayosehat.kemkes.go.id/isi-piringku-kebutuhan-gizi-harian-seimbang" target="blank">makanan sehat bergizi lengkap dan seimbang</a></li>
                        <li>Beristirahat dan tidur yang cukup</li>
                    </ul>    
                    <a href="https://www.alodokter.com/diabetes-tipe-1/pencegahan" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card type-bottom-card">
                    <h3>Komplikasi</h3>
                    <ul style="margin-left: 20px;">
                        <li>Kerusakan Mata</li>
                        <li>Hipoglikemia: kondisi kadar gula darah yang terlalu rendah.</li>
                        <li>Hiperglikemia: kondisi kadar gula yang terlalu tinggi.</li>
                    </ul>
                    <a href="https://www.alodokter.com/diabetes-tipe-1/komplikasi" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- Halaman Diabetes Tipe 2 -->
        <div id="tipe2" class="tab-content">
            <h2 class="section-title">Diabetes Melitus Tipe 2</h2>
            <div class="content-grid">
                <div class="card full-width">
                    <h3>Pengertian</h3>
                    <p>Diabetes tipe 2 adalah penyakit yang menyebabkan <strong>kadar gula darah meningkat</strong> akibat kelainan pada kemampuan tubuh untuk menggunakan hormon insulin. Diabetes tipe 2 merupakan jenis diabetes yang paling sering terjadi.</p>
                    <p>Insulin adalah hormon yang diproduksi oleh pankreas dan berfungsi membantu gula darah (glukosa) masuk ke dalam sel tubuh untuk diubah menjadi energi. Pada diabetes tipe 2, tingginya <a href="https://www.alodokter.com/berapa-kadar-gula-darah-normal-pada-tubuh" target="_blank">kadar gula darah</a> terjadi akibat resistensi insulin, yaitu kondisi sel ketika tubuh tidak dapat menggunakan <a href="https://www.alodokter.com/pentingnya-hormon-insulin-dalam-mengendalikan-gula-darah" target="_blank">hormon insulin dengan baik</a>.</p>
                </div>
                <div class="card">
                    <h3>Penyebab</h3>
                    <p>Penyebab terjadinya resistensi insulin masih dalam penelitian sampai saat ini. Namun, kondisi ini diduga dipicu oleh kombinasi faktor-faktor di bawah ini:</p>
                    <ul style="margin-left: 20px;">
                        <li>Berat brass berlebih atau obesitas</li>
                        <li><a href="https://www.alodokter.com/sindrom-metabolik" target="_blank">Sindrom metabolik</a></li>
                        <li>Stres berkepanjangan</li>
                        <li>Kebiasaan merokok</li>
                    </ul>
                    <a href="https://www.alodokter.com/diabetes-tipe-2/penyebab" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card">
                    <h3>Gejala</h3>
                    <p>Banyak pengidap tidak menyadari jika mereka terkana penyakit. Umumnya penyakit baru kamu sadari ketika sejumlah gejala berikut ini muncul:</p>
                    <ul style="margin-left: 20px;">   
                        <li>Mudah haus</li>
                        <li>Sering buang air kecil</li>
                        <li>Sering merasa lapar</li>
                        <li>Tubuh terasa lelah</li>
                    </ul> 
                    <a href="https://www.alodokter.com/diabetes-tipe-2/gejala/" target="_blank" class="read-more-btn">Baca Selengkapnya</a>   
                </div>
                <div class="card">
                    <h3>Faktor Risiko</h3>
                    <p>Beberapa faktor dapat meningkatkan risiko terkana diabetes melitus tipe 2, di antaranya:</p>
                    <ul style="margin-left: 20px;">
                        <li>Berat badan berlebih atau obesitas</li>
                        <li>Riwayat keluarga dengan diabetes</li>
                        <li>Tekanan darah tinggi</li>
                        <li>Kadar kolesterol abnormal</li>
                    </ul>
                    <a href="https://www.halodoc.com/kesehatan/diabetes-tipe-2#h-pengertian-diabetes-tipe-2" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card type-bottom-card">
                    <h3>Pencegahan</h3>
                    <ul style="margin-left: 20px;">
                        <li>Menjaga pola makan sehat</li>
                        <li>Berolahraga secara rutin</li>
                        <li>Mengelola stres dan tidur cukup</li>
                        <li>Menjaga berat badan ideal</li>
                        <li>Tidak merokok</li>
                    </ul>
                    <a href="https://www.alodokter.com/diabetes-tipe-2/pencegahan" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card type-bottom-card">
                    <h3>Komplikasi</h3>   
                    <p>Beberapa komplikasi yang dapat dialami, yaitu:</p> 
                    <ul style="margin-left: 20px;">
                        <li>Penyakit jantung dan pembuluh darah</li>
                        <li>Kerusakan saraf <a href="https://www.alodokter.com/neuropati-diabetik.html" target="_blank">(neuropati diabetik)</a></li>
                        <li>Kerusakan mata <a href="https://www.alodokter.com/retinopati-diabetik" target="_blank">(retinopati diabetik)</a></li>
                    </ul>
                    <a href="https://www.alodokter.com/diabetes-tipe-2/komplikasi" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- Halaman Diabetes Gestasional -->
        <div id="gestasional" class="tab-content">
            <h2 class="section-title">Diabetes Gestasional</h2>
            <div class="content-grid">
                <div class="card full-width">
                    <h3>Pengertian</h3>
                    <p>Diabetes melitus gestasional (DMG) merupakan suatu <strong>keadaan intoleransi glukosa pada ibu hamil</strong> yang sebelumnya belum pernah didiagnosis menderita diabetes melitus sehingga terjadi peningkatan kadar gula darahselama kehamilan.</p>
                </div>
                <div class="card">
                    <h3>Penyebab</h3>
                    <p>Belum diketahui secara pasti apa penyebab diabetes gestasional. Namun, peningkatan beberapa hormon kehamilan bisa menghambat kinerja insulin.</p>
                    <a href="https://hellosehat.com/kehamilan/kandungan/masalah-kehamilan/diabetes-gestasional/" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card">
                    <h3>Gejala</h3>
                    <ul style="margin-left: 20px;">  
                        <li>Haus berlebihan</li>
                        <li>Sering buang air kecil</li>
                        <li>Kelelahan</li>
                        <li><a href="https://www.halodoc.com/artikel/diabetes-gestasional-saat-hamil-bisa-sebabkan-vertigo" target="_blank">Vertigo</a></li>
                    </ul>
                    <a href="https://www.halodoc.com/kesehatan/diabetes-gestasional" target="_blank" class="read-more-btn">Baca Selengkapnya</a> 
                </div>
                <div class="card">
                    <h3>Faktor Risiko</h3>
                    <ul style="margin-left: 20px;">    
                        <li>Riwayat diabetes dalam keluarga</li>
                        <li>Hipertensi (tekanan darah tinggi)</li>
                        <li>Sedentary lifestyle (kurang aktivitas fisik)</li>
                    </ul>
                    <a href="https://www.klikdokter.com/penyakit/masalah-kehamilan/diabetes-gestasional" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card gestasional-bottom-card">
                    <h3>Pencegahan</h3>
                    <ul style="margin-left: 20px;">  
                        <li>Makan dengan teratur, tiga kali sehari.</li>
                        <li>Mengonsumsi makanan tinggi protein</li>
                    </ul>
                    <a href="https://prodiadigital.com/id/artikel/diabetes-gestasional-gejala-penyebab-dampak-dan-pencegahan" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card gestasional-bottom-card">
                    <h3>Komplikasi Bagi Ibu</h3>
                    <ul style="margin-left: 20px;">      
                        <li>Hipertensi / Preeklampsia</li>
                        <li>Meningkatkan risiko persalinan sesar</li>
                    </ul>
                    <a href="https://www.klikdokter.com/penyakit/masalah-kehamilan/diabetes-gestasional" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
                <div class="card gestasional-bottom-card">
                    <h3>Komplikasi Bagi Bayi</h3>
                    <ul style="margin-left: 20px;">      
                        <li>Bayi lahir dengan berat badan >4000 gram</li>
                        <li>Sindrom gangguan pernapasan</li>
                    </ul>
                    <a href="https://www.klikdokter.com/penyakit/masalah-kehamilan/diabetes-gestasional" target="_blank" class="read-more-btn">Baca Selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- About Us Section -->
        <div id="pengembang" class="tab-content">
            <h2 class="section-title" style="color: var(--primary);">Tim Pengembang Website</h2>
            <div class="dev-grid">
                <div class="dev-card-wrapper">
                    <div class="dev-card-inner">
                        <div class="dev-card-front">
                            <img src="https://i.ibb.co.com/DPS1X2Fs/IMG-Mufidah-JPG.jpg" alt="Mufidah">
                            <h4>Mufidah Khairunnisa</h4>
                            <p>NIM: G43250894</p>
                            <h3>Anggota</h3>
                        </div>
                        <div class="dev-card-back">
                            <div class="jobdesk-title">Jobdesk</div>
                            <ul class="jobdesk-list">
                                <li>Membuat desain tampilan website</li>
                                <li>Menentukan warna & font</li>
                                <li>Membantu merapikan tampilan website</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="dev-card-wrapper">
                    <div class="dev-card-inner">
                        <div class="dev-card-front">
                            <img src="https://i.ibb.co.com/pjCNW8PK/IMG-Via-JPG.jpg" alt="Via">
                            <h4>Sri Isni Viatin Maulida</h4>
                            <p>NIM: G43251027</p>
                            <h3>Anggota</h3>
                        </div>
                        <div class="dev-card-back">
                            <div class="jobdesk-title">Jobdesk</div>
                            <ul class="jobdesk-list">
                                <li>Membuat body website</li>
                                <li>Menambahkan gambar & artikel</li>
                                <li>Membantu merapikan tampilan website</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="dev-card-wrapper">
                    <div class="dev-card-inner">
                        <div class="dev-card-front">
                            <img src="https://i.ibb.co.com/2Yc3h7ZJ/IMG-Dila-JPG.jpg" alt="Dila">
                            <h4>Nur Fadilah Rosida</h4>
                            <p>NIM: G43251114</p>
                            <h3>Anggota</h3>
                        </div>
                        <div class="dev-card-back">
                            <div class="jobdesk-title">Jobdesk</div>
                            <ul class="jobdesk-list">
                                <li>Membuat fitur login & logout</li>
                                <li>Menghubungkan login dengan website</li>
                                <li>Membantu merapikan tampilan website</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="dev-card-wrapper">
                    <div class="dev-card-inner">
                        <div class="dev-card-front">
                            <img src="https://i.ibb.co.com/nd9VzZt/IMG-Margaretha-JPG.jpg" alt="Margaretha">
                            <h4>Margaretha Meilinawati</h4>
                            <p>NIM: G43251757</p>
                            <h3>Ketua</h3>
                        </div>
                        <div class="dev-card-back">
                            <div class="jobdesk-title">Jobdesk: Ketua Tim</div>
                            <ul class="jobdesk-list">
                                <li>Membuat header & menu navigasi website</li>
                                <li>Menyimpan database</li>
                                <li>Mendesain halaman home</li>
                                <li>Membuat footer website</li>
                                <li>Mengecek & memastikan website berjalan dengan baik</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>

<!-- FOOTER -->
    <footer>
        <div class="logo" onclick="location.reload()">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgCHqh261vtbwNZ8guc0SRwCb14hdFQnB_bVdhGN90fhPHY3m1pqYG4pFgpUaiJZDQ0liDoZbbnxylVLDRLXto-ptGzqSHUr60_W10b8E4B0T7AQVnkVkP1LF1Rcf6jb7_pJBhs55LTnRR86Zz7K80oO0yn2-st95qiQKYsKpEmAsW1as9yEvSUvDfJVw/s1583/Logo%20Politeknik%20Negeri%20Jember.png" alt="Logo Polije 1">
            <img src="https://polije.ac.id/wp-content/uploads/2021/11/Logo-branding.png" alt="Logo Polije 2">
            <span class="logo-text">Politeknik Negeri Jember</span>
        </div>

        <div class="footer-container">
            <div class="footer-section">
                <h3>Hubungi Kami</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:promkes4b25@gmail.com">promkes4b25@gmail.com</a></li>
                    <li><i class="fab fa-whatsapp"></i> <a href="https://wa.me/6285111200724" target="_blank">+62 851-1120-0724</a></li>
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Mastrip, POBOX 164, Jember, Jawa Timur, Indonesia</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Navigasi</h3>
                <ul>
                    <li><i class="fas fa-chevron-right"></i> <a onclick="openTab('home', event); window.scrollTo({top: 0, behavior: 'smooth'});">Home</a></li>
                    <li><i class="fas fa-chevron-right"></i> <a onclick="<?php echo $is_login ? "openTab('tipe1', event)" : "triggerLockAlert()"; ?>">Diabetes Tipe 1</a></li>
                    <li><i class="fas fa-chevron-right"></i> <a onclick="<?php echo $is_login ? "openTab('tipe2', event)" : "triggerLockAlert()"; ?>">Diabetes Tipe 2</a></li>
                    <li><i class="fas fa-chevron-right"></i> <a onclick="<?php echo $is_login ? "openTab('gestasional', event)" : "triggerLockAlert()"; ?>">Diabetes Gestasional</a></li>
                    <li><i class="fas fa-chevron-right"></i> <a onclick="<?php echo $is_login ? "openTab('pengembang', event)" : "triggerLockAlert()"; ?>">About Us</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Website Resmi</h3>
                <ul>
                    <li><i class="fas fa-globe"></i> <a href="https://polije.ac.id" target="_blank">Politeknik Negeri Jember</a></li>
                    <li><i class="fas fa-university"></i> <a href="https://kesehatan.polije.ac.id" target="_blank">Kesehatan</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Media Sosial</h3>
                <ul>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/humaspolije" target="_blank">Official Politeknik Negeri Jember</a></li>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/jurkespolije" target="_blank">Official Kesehatan Polije</a></li>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/__ffidah09?igsh=MW42a2NuNHRvdjZicg==" target="_blank">@__ffidah09</a></li>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/maulidaa_lmaoo?igsh=dWExdm9oNm85cDJ2&utm_source=qr" target="_blank">@maulidaa_lmaoo</a></li>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/_nfadilahr?igsh=Y3Z1ejJ3MnFyY3Jn" target="_blank">@_nfadilahr</a></li>
                    <li><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/mrgrth_mlnwt?igsh=MWtzbmt0ajRzNTE2bg%3D%3D&utm_source=qr" target="_blank">@mrgrth_mlnwt</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Promosi Kesehatan | Politeknik Negeri Jember. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        const globalIsLogin = <?php echo $is_login ? 'true' : 'false'; ?>;

        function openTab(tabName, event) {
            const protectedTabs = ['tipe1', 'tipe2', 'gestasional', 'pengembang'];
            
            if (protectedTabs.includes(tabName) && !globalIsLogin) {
                triggerLockAlert();
                return;
            }

            const contents = document.getElementsByClassName("tab-content");
            for (let content of contents) content.style.display = "none";
            const links = document.querySelectorAll(".nav-links a");
            for (let link of links) link.classList.remove("active");
            
            const targetTab = document.getElementById(tabName);
            if(targetTab) {
                targetTab.style.display = "block";
            }
            
            if (event && event.currentTarget) {
                event.currentTarget.classList.add("active");
            } else if (tabName === 'login-section') {
                const navLogin = document.getElementById('nav-login');
                if(navLogin) navLogin.classList.add('active');
            }
        }

        function toggleAuthForm(formType) {
            const loginBox = document.getElementById('box-login-form');
            const registerBox = document.getElementById('box-register-form');
            if(!loginBox || !registerBox) return;
            
            if(formType === 'register') {
                loginBox.style.display = 'none';
                registerBox.style.display = 'block';
            } else {
                loginBox.style.display = 'block';
                registerBox.style.display = 'none';
            }
        }

        function navigateToTab(tabName, navLinkId) {
            if (!globalIsLogin) {
                triggerLockAlert();
                return;
            }

            const targetElement = document.getElementById(tabName);
            if (targetElement) {
                const contents = document.getElementsByClassName("tab-content");
                for (let content of contents) content.style.display = "none";
                
                const links = document.querySelectorAll(".nav-links a");
                for (let link of links) link.classList.remove("active");
                
                targetElement.style.display = "block";
                const activeNavLink = document.getElementById(navLinkId);
                if(activeNavLink) activeNavLink.classList.add("active");
                
                window.scrollTo({top: 0, behavior: 'smooth'});
            } else {
                triggerLockAlert();
            }
        }

        function triggerLockAlert() {
            alert("Akses Terkunci! Silakan masuk sistem atau daftarkan akun baru terlebih dahulu melalui menu Login di navbar atas.");
            openTab('login-section');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        let slideIndex = 0;
        function showSlides() {
            let slides = document.getElementsByClassName("mySlides");
            for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
            slideIndex++;
            if (slideIndex > slides.length) slideIndex = 1;
            if (slides.length > 0) slides[slideIndex-1].style.display = "block";
            setTimeout(showSlides, 3500);
        }

        document.addEventListener("DOMContentLoaded", () => {
            showSlides(); 
            
            <?php if(isset($error) || isset($success_reg)): ?>
                openTab('login-section');
            <?php else: ?>
                openTab('home');
                const defOpen = document.getElementById("defaultOpen");
                if(defOpen) defOpen.classList.add("active");
            <?php endif; ?>
        });
    </script>
</body>
</html>