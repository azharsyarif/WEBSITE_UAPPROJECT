<?php
// File: /controllers/PropertyController.php

require_once __DIR__ . '/../Config/database.php'; 

class PropertyController {
    private $db;

    public function __construct() {
        $this->db = connectDB(); 
    }

    // --- READ OPERATIONS ---

    /**
     * Mengambil daftar semua kategori.
     */
    public function getAllCategories() {
        try {
            $stmt = $this->db->query("SELECT categoryid, categoryname FROM mscategory ORDER BY categoryname ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }


    

public function getAllProperties() {
    $page = $_GET['page'] ?? 1; // Ambil halaman saat ini dari URL, default ke 1
    $limit = 6; // Jumlah properti per halaman (bisa disesuaikan)
    $offset = ($page - 1) * $limit;
    
    try {
        // Query untuk menghitung total properti (untuk paginasi)
        $total_stmt = $this->db->query("SELECT COUNT(propertyid) FROM msproperty");
        $total_properties = $total_stmt->fetchColumn();
        $total_pages = ceil($total_properties / $limit);
        
        // Query untuk mengambil properti yang sebenarnya
        $sql = "SELECT propertyid, propertyname, propertylocation, propertyprice 
                FROM msproperty 
                ORDER BY propertyid DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // KEMBALIKAN HASIL DENGAN KUNCI YANG BENAR
        return [
            'properties' => $properties,       // Kunci 'properties' (array)
            'total_properties' => $total_properties,
            'total_pages' => $total_pages,
            'current_page' => $page
        ];
        
    } catch (PDOException $e) {
        // Tangani kegagalan (ini mencegah Warning Undefined Array Key 'properties')
        error_log("Error fetching all properties: " . $e->getMessage());
        return [
            'properties' => [], // PENTING: Jika gagal, kembalikan array kosong
            'total_properties' => 0,
            'total_pages' => 1,
            'current_page' => 1
        ];
    }
}

    /**
     * Mengambil daftar properti dengan dukungan pencarian dan pagination.
     * Kriteria: Show 5 properties in one page.
     */
    public function getPropertiesForManagement($search_query = '', $page = 1) {
        $limit = 5; // 5 properties in one page [cite: 159]
        $offset = ($page - 1) * $limit;
        
        $where_clauses = [];
        $params = [];
        
        // Kriteria: Search the property based on name and location. [cite: 160]
        if (!empty($search_query)) {
            $where_clauses[] = "(p.propertyname ILIKE ? OR p.propertylocation ILIKE ?)";
            $params[] = "%" . $search_query . "%";
            $params[] = "%" . $search_query . "%";
        }
        
        $where_sql = count($where_clauses) > 0 ? ' WHERE ' . implode(' AND ', $where_clauses) : '';
        
        // 1. Ambil Total Data
        $sql_count = "SELECT COUNT(*) FROM msproperty p" . $where_sql;
        $stmt_count = $this->db->prepare($sql_count);
        $stmt_count->execute($params);
        $total_properties = $stmt_count->fetchColumn();

        // 2. Ambil Data Properti (JOIN Category)
        $sql_data = "SELECT p.*, c.categoryname 
                     FROM msproperty p 
                     JOIN mscategory c ON p.categoryid = c.categoryid" 
                     . $where_sql . " 
                     ORDER BY p.propertyid ASC LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;

        $stmt_data = $this->db->prepare($sql_data);
        $stmt_data->execute($params);
        $properties = $stmt_data->fetchAll();
        
        $total_pages = ceil($total_properties / $limit);

        return [
            'properties' => $properties,
            'total_properties' => $total_properties,
            'total_pages' => $total_pages,
            'current_page' => $page
        ];
    }
        public function getPropertiesByCategory($category_id = null, $search_query = '', $page = 1) {
        $limit = 9; // Tampilkan 9 properti per halaman
        $offset = ($page - 1) * $limit;
        
        $where_clauses = [];
        $params = [];
        
        // 1. Filter berdasarkan Kategori (Jika ID Kategori ada)
        if (!empty($category_id)) {
            $where_clauses[] = "ms.categoryid = ?";
            $params[] = (int)$category_id;
        }
        
        // 2. Filter berdasarkan Pencarian (Nama Properti atau Lokasi)
        if (!empty($search_query)) {
            $search_term = "%" . $search_query . "%";
            $where_clauses[] = "(ms.propertyname ILIKE ? OR ms.propertylocation ILIKE ?)";
            $params[] = $search_term;
            $params[] = $search_term;
        }
        
        $where_sql = count($where_clauses) > 0 ? ' WHERE ' . implode(' AND ', $where_clauses) : '';
        
        try {
            // Query untuk menghitung total properti
            $sql_count = "SELECT COUNT(*) FROM msproperty ms" . $where_sql;
            $stmt_count = $this->db->prepare($sql_count);
            $stmt_count->execute($params);
            $total_properties = $stmt_count->fetchColumn();
            $total_pages = ceil($total_properties / $limit);
            
            // Query untuk mengambil data properti
            $sql_data = "SELECT ms.propertyid, ms.propertyname, ms.propertylocation, ms.propertyprice, mc.categoryname 
                        FROM msproperty ms
                        JOIN mscategory mc ON ms.categoryid = mc.categoryid" 
                        . $where_sql . " 
                        ORDER BY ms.propertyid DESC 
                        LIMIT :limit OFFSET :offset";
            
            // Tambahkan limit dan offset ke params
            $params_data = $params;
            $params_data[] = $limit;
            $params_data[] = $offset;

            $stmt_data = $this->db->prepare($sql_data);

            // Binding params (sedikit lebih kompleks karena ada tipe data campuran)
            // Kita gunakan execute dengan array params_data
            $stmt_data->execute($params_data);
            
            $properties = $stmt_data->fetchAll(PDO::FETCH_ASSOC);
            
            return [
                'properties' => $properties,
                'total_properties' => $total_properties,
                'total_pages' => $total_pages,
                'current_page' => $page
            ];
            
        } catch (PDOException $e) {
            error_log("DB Error fetching properties: " . $e->getMessage());
            return [
                'properties' => [],
                'total_properties' => 0,
                'total_pages' => 1,
                'current_page' => 1
            ];
        }
    }

    private function validatePropertyData($data) {
        $errors = [];
        
        // Name
        if (empty($data['name'])) {
            $errors['name'] = "Name must be filled.";
        } else if (strlen($data['name']) > 100) {
            $errors['name'] = "Name must be less than 100 characters.";
        } else if (!preg_match('/^[a-zA-Z\s]*$/', $data['name'])) {
            $errors['name'] = "Name must NOT contain numbers and special characters.";
        }

        // Location
        if (empty($data['location'])) {
            $errors['location'] = "Location must be filled.";
        } else if (strlen($data['location']) > 255) {
            $errors['location'] = "Location must be less than 255 characters.";
        }
        
        // Price
        $price = filter_var($data['price'], FILTER_VALIDATE_INT);
        if (empty($data['price'])) {
            $errors['price'] = "Price must be filled.";
        } else if ($price === false || $price < 1) {
            $errors['price'] = "Price must be numeric and at least 1.";
        }

        // Rating
        $rating = filter_var($data['rating'], FILTER_VALIDATE_FLOAT);
        if (empty($data['rating'])) {
            $errors['rating'] = "Rating must be filled.";
        } else if ($rating === false) {
            $errors['rating'] = "Rating must be numeric.";
        } else if ($rating < 0 || $rating > 10) {
            $errors['rating'] = "Rating must be between 0 and 10.";
        }

        // Category
        if (empty($data['categoryid'])) {
            $errors['categoryid'] = "Category must be chosen.";
        }

        // Description
        if (empty($data['description'])) {
            $errors['description'] = "Description must be filled.";
        } else if (strlen($data['description']) > 2000) {
            $errors['description'] = "Description must be less than 2000 characters.";
        }
        
        return $errors;
    }

    /**
     * Menyisipkan (Insert) properti baru. [cite: 163]
     */
    public function insertNewProperty($data) {
        $errors = $this->validatePropertyData($data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'message' => "Validation failed."];
        }

        $sql = "INSERT INTO msproperty (propertyname, propertylocation, propertyprice, propertydescription, propertyrating, categoryid) 
                VALUES (?, ?, ?, ?, ?, ?)";
                
        // ...
        try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            // PERBAIKAN: Gunakan kunci pendek yang SAMA dengan validation dan View
            trim($data['name']),            // <-- Perbaikan: Menggunakan 'name'
            trim($data['location']),        // <-- Perbaikan: Menggunakan 'location'
            $data['price'],                // <-- Perbaikan: Menggunakan 'price'
            trim($data['description']),
            $data['rating'],
            $data['categoryid']
        ]);
            
            return ['success' => true, 'message' => 'New place successfully inserted.']; 
        } catch (PDOException $e) {
            // GANTI PESAN INI SEMENTARA:
            // return ['success' => false, 'message' => 'Database error during insertion.'];
            
            // MENJADI INI:
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()]; 
        }
    }

public function getPropertyByID($property_id) {
    if (empty($property_id) || !is_numeric($property_id)) {
        return false;
    }

    // Query untuk mengambil semua detail properti, termasuk nama kategori.
    $sql = "SELECT ms.*, mc.categoryname 
            FROM msproperty ms
            JOIN mscategory mc ON ms.categoryid = mc.categoryid
            WHERE ms.propertyid = ?";

    try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$property_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        error_log("DB Error fetching property detail: " . $e->getMessage());
        return false;
    }
}

    public function updateProperty($property_id, $data) {
        $errors = $this->validatePropertyData($data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'message' => "Validation failed."];
        }

        $sql = "UPDATE msproperty 
                SET propertyname = ?, propertylocation = ?, propertyprice = ?, propertydescription = ?, propertyrating = ?, categoryid = ? 
                WHERE propertyid = ?";
                
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['name'],
                $data['location'],
                $data['price'],
                $data['description'],
                $data['rating'],
                $data['categoryid'],
                $property_id
            ]); 
            
            if ($stmt->rowCount() > 0) {
                 return ['success' => true, 'message' => "Property updated successfully."];
            } else {
                 return ['success' => false, 'message' => "Property ID not found or data unchanged."];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => "Database error during update."];
        }
    }

    /**
     */
    public function deleteProperty($property_id) {
        // Cek Foreign Key Constraint (Jika properti sudah ada di transaksi, DELETE akan gagal)
        
        $sql = "DELETE FROM msproperty WHERE propertyid = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$property_id]);
            
            if ($stmt->rowCount() > 0) {
                 return ['success' => true, 'message' => "Property deleted successfully."];
            } else {
                 return ['success' => false, 'message' => "Property ID not found."];
            }
        } catch (PDOException $e) {
            // Error code 23503 di PostgreSQL adalah FK violation
            if ($e->getCode() == '23503') {
                 return ['success' => false, 'message' => "Cannot delete property. It is currently booked or referenced in transactions."];
            }
            return ['success' => false, 'message' => "Database error during deletion."];
        }
    }
}
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action'])) {
    $controller = new PropertyController(); 

    // --- LOGIKA POST (Insert Property) ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        if ($_GET['action'] == 'insert_property') {
            
            $data = $_POST; // Ambil semua data dari form insert
            $result = $controller->insertNewProperty($data);
            
            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
                $_SESSION['validation_errors'] = $result['errors'] ?? []; // Simpan error validasi
                $_SESSION['input_data'] = $data; // Simpan input agar tidak hilang
            }
            
            // Redirect kembali ke Manage Properties
            header("Location: ../Views/admin/managePropertie.php");
            exit;
        }

    } 
    
    // --- LOGIKA GET (Delete Property) ---
    elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        if ($_GET['action'] == 'delete_property' && isset($_GET['id'])) {
            
            $property_id = $_GET['id'];
            $result = $controller->deleteProperty($property_id);
            
            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            
            // Redirect kembali ke Manage Properties
            header("Location: ../Views/admin/managePropertie.php");
            exit;
        }
    }
}
?>