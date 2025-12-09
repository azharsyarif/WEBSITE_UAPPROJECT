<?php
// File: /config/database.php (Atau postgres_config.php)

function connectDB() {
    // 1. Definisikan Kredensial Koneksi
    $dbhost = 'localhost';
    $dbname = 'pfb_pr'; // PASTIKAN GANTI INI DENGAN NAMA DATABASE ANGINBNB ANDA
    $dbuser = 'postgres'; 
    $dbpass = '220202'; // GANTI DENGAN PASSWORD POSTGRES ANDA
    $dbport = '5432'; 

    $pdo = null; // Variabel koneksi

    try {
        // String Koneksi DSN untuk PostgreSQL
        $dsn = "pgsql:host=" . $dbhost . ";port=" . $dbport . ";dbname=" . $dbname;
        
        // Opsi Tambahan untuk PDO
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
            PDO::ATTR_EMULATE_PREPARES => false, // Direkomendasikan untuk keamanan
        ];

        $pdo = new PDO($dsn, $dbuser, $dbpass, $options);
        
        // Kembalikan objek PDO yang berhasil
        return $pdo;

    } catch (PDOException $e) {
        // Hentikan eksekusi jika koneksi gagal
        die("Koneksi PostgreSQL Gagal! Alasan: " . $e->getMessage());
    }
}
?>