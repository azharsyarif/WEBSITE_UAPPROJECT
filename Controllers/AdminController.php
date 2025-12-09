<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Controllers/UserController.php';

class AdminController {
    private $db;

    public function __construct() {
        // Objek koneksi PDO disimpan ke dalam variabel $this->db
        $this->db = connectDB(); 
    }

    public function getUsers($search_query = '', $page = 1) {
        $limit = 6;// 
        $offset = ($page - 1) * $limit;
        
        $where_clauses = [];
        $params = [];
        
        if (!empty($search_query)) {
            $where_clauses[] = "username ILIKE ?"; // ILIKE untuk case-insensitive di PostgreSQL
            $params[] = "%" . $search_query . "%";
        }
        
        $where_sql = count($where_clauses) > 0 ? ' WHERE ' . implode(' AND ', $where_clauses) : '';
        
        // 1. Ambil Total Data (untuk pagination)
        $sql_count = "SELECT COUNT(*) FROM msuser" . $where_sql;
        $stmt_count = $this->db->prepare($sql_count);
        $stmt_count->execute($params);
        $total_users = $stmt_count->fetchColumn();

        // 2. Ambil Data User (dengan limit dan offset)
        $sql_data = "SELECT userid, username, useremail, userrole 
                     FROM msuser" . $where_sql . " 
                     ORDER BY userid ASC LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;

        $stmt_data = $this->db->prepare($sql_data);
        // Bind parameter harus menangani tipe data string/integer
        $stmt_data->execute($params);
        $users = $stmt_data->fetchAll();
        
        $total_pages = ceil($total_users / $limit);

        return [
            'users' => $users,
            'total_users' => $total_users,
            'total_pages' => $total_pages,
            'current_page' => $page
        ];
    }


    public function getUserByID($user_id) {
    $sql = "SELECT userid, username, useremail, userrole FROM msuser WHERE userid = ?";
    
    try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetch(); // Mengembalikan satu baris data user
    } catch (PDOException $e) {
        return false;
    }
}


    public function deleteUser($userID_to_delete, $current_user_id) {
        if ($userID_to_delete == $current_user_id) {
            return ['success' => false, 'message' => "Cannot delete the current logged-in user."]; 
        }
        
        // SQL: DELETE FROM msuser WHERE userid = ?
        try {
            $stmt = $this->db->prepare("DELETE FROM msuser WHERE userid = ?");
            $stmt->execute([$userID_to_delete]);
            return ['success' => true, 'message' => "User deleted successfully."];
        } catch (PDOException $e) {
            // Tangani error jika user memiliki foreign key di tabel lain (misal di ms_transaction)
            return ['success' => false, 'message' => "Deletion failed. User has existing bookings."];
        }
    }
    public function updateUserRole($user_id, $new_role) {
        
        $valid_roles = ['admin', 'member'];
        if (!in_array(strtolower($new_role), $valid_roles)) {
            return ['success' => false, 'message' => "Invalid role selected."];
        }

        // SQL: UPDATE msuser SET userrole = ? WHERE userid = ?
        $sql = "UPDATE msuser SET userrole = ? WHERE userid = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([strtolower($new_role), $user_id]);
            
            // Cek apakah ada baris yang terpengaruh (untuk memastikan ID user ada)
            if ($stmt->rowCount() > 0) {
                 return ['success' => true, 'message' => "User role updated successfully."]; // Show success message [cite: 194]
            } else {
                 return ['success' => false, 'message' => "User ID not found or role unchanged."];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => "Database error during role update."];
        }
    }
}



// ====================================================================
// --- MENAMBAH LOGIKA ROUTER UNTUK MANAGE USERS ---
// ====================================================================

// ... (Router yang sudah ada di bagian bawah file) ...

if (isset($_GET['action'])) {
    
    // Inisialisasi controller di sini jika diperlukan, atau pindahkan inisialisasi ke dalam blok if/elseif
    
    // Asumsi AdminController yang menangani update/delete
    $adminController = new AdminController(); 
    
    // Asumsi UserController yang menangani umum
    $userController = new UserController();


    // --- 1. LOGIKA POST (Update Role) ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        // Cek jika action yang dipanggil adalah update role
        if ($_GET['action'] == 'updateUserRole') {
            
            $user_id = $_POST['user_id'];
            $new_role = $_POST['role'];

            // Panggil metode dari AdminController (atau controller tempat Anda meletakkan fungsi)
            $result = $adminController->updateUserRole($user_id, $new_role);
            
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            // Redirect kembali ke halaman Manage Users setelah update
            header("Location: ../Views/admin/manageUser.php");
            exit;
        }

        // ... Tambahkan logika POST lainnya di sini (Login, Register, dll.) ...

    } 
    
    // --- 2. LOGIKA GET (Logout, Delete User) ---
    elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        if ($_GET['action'] == 'logout') {
            $userController->logoutUser();
        }
        
        // Logika DELETE User
        if ($_GET['action'] == 'delete_user' && isset($_GET['id'])) {
            
            $current_admin_id = $_SESSION['UserID'] ?? null;
            $user_id_to_delete = $_GET['id'];
            
            if ($current_admin_id) {
                // Panggil deleteUser dari AdminController atau UserController (tergantung di mana Anda meletakkannya)
                $result = $adminController->deleteUser($user_id_to_delete, $current_admin_id);
                
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                if ($result['success']) {
                    $_SESSION['success_message'] = $result['message'];
                } else {
                    $_SESSION['error_message'] = $result['message'];
                }
                // Redirect kembali ke Manage Users
                header("Location: ../Views/admin/manageUser.php");
                exit;
            }
        }
    }
}

?>