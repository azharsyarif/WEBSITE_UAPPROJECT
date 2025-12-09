<?php

require_once __DIR__ . '/../Config/database.php';
class CategoryController {
    private $db;
    public function __construct() {
        $this->db = connectDB(); 
    }

    public function getAllCategories() {
        try {
            // Mengambil semua data kategori
            $stmt = $this->db->query("SELECT categoryid, categoryname FROM mscategory ORDER BY categoryname ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Mengembalikan array asosiatif
        } catch (PDOException $e) {
            // Jika ada error database
            return [];
        }
    }


    public function insertNewCategory($name) {
        if (empty(trim($name))) {
            return ['success' => false, 'message' => "Category Name must be filled."];
        }

        $sql = "INSERT INTO mscategory (categoryname) VALUES (?)";        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([trim($name)]); 
            
            return ['success' => true, 'message' => 'New category successfully created.']; 
        } catch (PDOException $e) {
            // TAMPILKAN PESAN ERROR ASLI DARI DATABASE
            // Hapus kode di bawah setelah Anda menemukan masalahnya!
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Menghapus kategori yang dipilih.
     */
    public function deleteCategory($category_id) {
        
        $sql = "DELETE FROM mscategory WHERE categoryid = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$category_id]);
            
            if ($stmt->rowCount() > 0) {
                 return ['success' => true, 'message' => "Category deleted successfully."];
            } else {
                 return ['success' => false, 'message' => "Category ID not found."];
            }
        } catch (PDOException $e) {
            // Error code 23503 di PostgreSQL adalah FK violation
            if ($e->getCode() == '23503') {
                 return ['success' => false, 'message' => "Cannot delete category. Properties are using this category."];
            }
            return ['success' => false, 'message' => "Database error during deletion."];
        }
    }
    
}

if (isset($_GET['action'])) {
    $controller = new CategoryController(); // Asumsi CategoryController sudah diinisialisasi
    
    // --- LOGIKA POST ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        // INSERT Kategori Baru
        if ($_GET['action'] == 'insert_category') {
            
            $category_name = $_POST['name'] ?? '';
            $result = $controller->insertNewCategory($category_name);
            
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            // Redirect kembali ke Manage Categories
            header("Location: ../Views/admin/manageCategory.php");
            exit;
        }

        // ... (Logika POST lainnya: insert_property, dll.) ...

    } 
    
    // --- LOGIKA GET ---
    elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        // DELETE Kategori
        if ($_GET['action'] == 'delete_category' && isset($_GET['id'])) {
            
            $category_id = $_GET['id'];
            $result = $controller->deleteCategory($category_id);
            
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            // Redirect kembali ke Manage Categories
            header("Location: ../Views/admin/manageCategory.php");
            exit;
        }

        // ... (Logika GET lainnya: delete_property, dll.) ...
    }
}
?>
?>