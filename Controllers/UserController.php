<?php
require_once __DIR__ . '/../config/database.php';
class UserController {
    private $db;

    public function __construct() {
        $this->db = connectDB(); 
    }

    public function loginUser($email, $password, $rememberMe) {
        
        // 1. Validasi Input
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => "Email and Password must be filled."];
        }

        // 2. Cari user berdasarkan Email
        $sql = "SELECT userid, userpassword, username, userrole FROM msuser WHERE useremail = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC); // Pastikan fetch pakai assoc
            $stmt->closeCursor(); 
        } catch (PDOException $e) {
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
            $_SESSION['UserRole'] = $user['userrole']; 
            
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
        
        // Hapus semua variabel sesi, cookie sesi, dan cookie 'Remember Me'
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        if (isset($_COOKIE['UserID'])) {
            setcookie('UserID', '', time() - 3600, "/");
        }

        session_destroy();
        
        // Redirect ke home
        header("Location: ../Views/guest/home.php"); 
        exit;
    }


    /**
     * Mengambil detail profil lengkap untuk User tertentu.
     */
    public function getUserProfile($user_id) {
        if (empty($user_id) || !is_numeric($user_id)) {
            return false;
        }

        // Mengambil semua kolom yang dibutuhkan View
        $sql = "SELECT userid, username, useremail, userrole
                FROM msuser 
                WHERE userid = ?";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([(int)$user_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("DB Error fetching user profile: " . $e->getMessage());
            return false;
        }
    }

    public function updateProfile($user_id, $data) {
        $sql = "UPDATE msuser SET 
                    username = ?, 
                    useremail = ?
                WHERE userid = ?";
                
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                trim($data['username']),
                trim($data['useremail']),
                (int)$user_id
            ]);
            
            // ... (Logika success/failure) ...
            if ($stmt->rowCount() > 0 || $this->getUserProfile($user_id)) {
                // ...
                return ['success' => true, 'message' => 'Profil berhasil diperbarui.'];
            }
            
        } catch (PDOException $e) {
            // ... (Error handling) ...
            error_log("DB Error updating profile: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan database saat update.'];
        }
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
        
        // 1. Logika Register
        if ($_GET['action'] == 'register') {
            $controller->registerUser($_POST); 

        // 2. Logika Login
        } elseif ($_GET['action'] == 'login') {
            $email = $_POST['email'] ?? '';     
            $password = $_POST['password'] ?? '';
            $rememberMe = isset($_POST['remember']); 

            $result = $controller->loginUser($email, $password, $rememberMe);
            
            if ($result['success']) {
                header("Location: ../Views/guest/home.php"); 
                exit;
            } else {
                $_SESSION['error_message'] = $result['message'];
                $_SESSION['input_email'] = $email;
                
                // Asumsi halaman login ada di View, bukan di root
                header("Location: ../Views/guest/login.php"); 
                exit;
            }
        
        // 3. Logika Update Profile
        } elseif ($_GET['action'] == 'update_profile') {
            
            // *PERBAIKAN KRITIS: Ambil User ID dari session*
            if (!isset($_SESSION['UserID'])) {
                 header("Location: ../Views/guest/login.php"); 
                 exit;
            }
            $user_id = $_SESSION['UserID'];

            $data_to_update = [
                'username' => $_POST['username'] ?? '',
                'useremail' => $_POST['useremail'] ?? '',
            ];
            
            $result = $controller->updateProfile($user_id, $data_to_update);
            
            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
                $_SESSION['old_input'] = $data_to_update; // Simpan input lama
            }
            
            // Redirect kembali ke halaman profile
            header("Location: ../Views/guest/profile.php");
            exit;
        }

    } elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        if ($_GET['action'] == 'logout') {
            $controller->logoutUser();
        }
    }
}
?>