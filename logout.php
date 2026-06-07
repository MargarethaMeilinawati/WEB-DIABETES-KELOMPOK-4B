<?php 
// Memulai session agar bisa dihapus
session_start();

// Menghapus semua data session yang ada
session_destroy();

// Mengalihkan halaman kembali ke login.php sambil memberi pesan
header("location:login.php?pesan=logout");
?>