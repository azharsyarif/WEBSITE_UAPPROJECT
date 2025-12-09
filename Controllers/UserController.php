<?php
// File: /controllers/UserController.php

// Pastikan jalur file koneksi database sudah benar
require_once __DIR__ . '/../config/database.php';

class UserController {
    private $db;

    public function __construct() {
        // Objek koneksi PDO disimpan ke dalam variabel $this->db
        $this->db = connectDB(); 
    }

    /**
     * Otentikasi pengguna untuk proses Login.
     */
    public function loginUser($email, $password, $rememberMe) {
        
        // 1. Validasi Input
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => "Email and Password must be filled."];
        }

        // 2. Cari user berdasarkan Email
        // Menggunakan huruf kecil (msuser) karena ini adalah konvensi PostgreSQL
        $sql = "SELECT userid, userpassword, username, userrole FROM msuser WHERE useremail = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            $stmt->closeCursor(); 
        } catch (PDOException $e) {
            // Ini akan menangkap error database saat mencari user
            return ['success' => false, 'message' => "Database error during login."];
        }

        // 3. Verifikasi Password
        if ($user && password_verify($password, $user['userpassword'])) {
            
            // Login Berhasil: Atur Sesi
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['UserID'] = $user['userid'];
            $_SESSION['UserName'] = $user['username'];
            $_SESSION['UserRole'] = $user['userrole']; // Penting untuk otorisasi
            
            // Atur Cookie 'Remember Me' (berlaku 1 minggu)
            if ($rememberMe) {
                setcookie('UserID', $user['userid'], time() + (7 * 24 * 3600), "/");
            }
            
            return ['success' => true];
            
        } else {
            // Kredensial tidak cocok
            return ['success' => false, 'message' => "Wrong email or password."];
        }
    }
    
    /**
     * Validasi kriteria data pendaftaran.
     */
    public function validateRegistrationData($data) {
        $errors = [];
        $name = trim($data['username']);
        $email = $data['email'];
        $password = $data['password'];

        // --- Validasi Nama ---
        if (empty($name)) {
            $errors['username'] = "Full Name must be filled.";
        } else if (strlen($name) < 3 || strlen($name) > 50) {
            $errors['username'] = "Full Name must be between 3 to 50 characters long.";
        } else if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
            $errors['username'] = "Full Name only contains letters and spaces.";
        }

        // --- Validasi Email ---
        if (empty($email)) {
            $errors['email'] = "Email must be filled.";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Email must be a valid email format.";
        } else {
            // Cek email unique menggunakan PDO
            $sql_check = "SELECT COUNT(*) FROM msuser WHERE useremail = ?";
            
            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->execute([$email]);
            $count = $stmt_check->fetchColumn(); 
            
            if ($count > 0) {
                $errors['email'] = "Email must be unique.";
            }
        }

        // --- Validasi Password ---
        if (empty($password)) {
            $errors['password'] = "Password must be filled.";
        } else if (strlen($password) < 8) {
            $errors['password'] = "Password must be at least 8 characters long.";
        // } else if (!preg_match('/[A-Z]/', $password)) {
        //     $errors['password'] = "Password must contain at least 1 uppercase letter.";
        // } else if (!preg_match('/[a-z]/', $password)) {
        // //     $errors['password'] = "Password must contain at least 1 lowercase letter.";
        // } else if (!preg_match('/[0-9]/', $password)) {
        //     $errors['password'] = "Password must contain at least 1 number.";
        // } else if (!preg_match('/[^a-zA-Z0-9\s]/', $password)) {
        //     // Cek karakter spesial (kebalikan dari huruf/angka/spasi)
        //     $errors['password'] = "Password must contain at least 1 special character (!, @, #, etc.).";
        }
        
        return $errors;
    }

    public function registerUser($data) {
        $errors = $this->validateRegistrationData($data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = "Registration failed. Please check the form.";
            $_SESSION['input_data'] = $data; 
            $_SESSION['validation_errors'] = $errors; 
            
            header("Location: ../Views/register.php"); 
            exit;
        }

        // --- Proses INSERT Data ke Database ---
        $name = trim($data['username']);
        $email = $data['email'];
        $password = $data['password'];
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $role = "member"; 

        $sql = "INSERT INTO msuser (username, useremail, userpassword, userrole) 
                VALUES (?, ?, ?, ?)";
                
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$name, $email, $hashedPassword, $role]); 

            $_SESSION['success_message'] = 'Registration successful! You can now sign in.'; 
        } catch (PDOException $e) {
            $_SESSION['error_message'] = 'Registration failed due to a database error: ' . $e->getMessage();
        }

        header("Location: ../Views/register.php"); 
        exit;
    }
    
    public function logoutUser() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Hapus semua variabel sesi
        $_SESSION = array();

        // Hapus cookie sesi
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Hapus cookie 'Remember Me' (Jika digunakan pada Login)
        if (isset($_COOKIE['UserID'])) {
            setcookie('UserID', '', time() - 3600, "/");
        }

        // Hancurkan sesi
        session_destroy();
        
        header("Location: ../Views/guest/home.php"); 
        exit;
    }

}

// ====================================================================
// --- MENANGANI PERMINTAAN HTTP (ROUTER) ---
// ====================================================================

// Pastikan session dimulai di awal file
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action'])) {
    $controller = new UserController();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        if ($_GET['action'] == 'register') {
            // Panggil registerUser
            $controller->registerUser($_POST); 

        } elseif ($_GET['action'] == 'login') {
            // Panggil loginUser
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $rememberMe = isset($_POST['remember']); 

            $result = $controller->loginUser($email, $password, $rememberMe);
            
            if ($result['success']) {
                // Redirect ke home page jika sukses
                header("Location: ../Views/guest/home.php"); // Ganti dengan jalur home yang benar
                exit;
            } else {
                // Simpan error message ke session dan redirect ke login
                $_SESSION['error_message'] = $result['message'];
                $_SESSION['input_email'] = $email;
                
                header("Location: ../Views/login.php"); 
                exit;
            }
        }

    } elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        if ($_GET['action'] == 'logout') {
            // Panggil logoutUser
            $controller->logoutUser();
        }
    }
}
?>