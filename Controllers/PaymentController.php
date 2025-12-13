<?php
// File: /controllers/PaymentController.php

require_once __DIR__ . '/../config/database.php'; 

class PaymentController {
    private $db;

    public function __construct() {
        $this->db = connectDB(); 
    }

    /**
     * Mengambil daftar semua tipe pembayaran.
     */
// --- Di dalam PropertyController.php ---

// --- Di dalam PropertyController.php ---

    public function getAllCategories() {
        try {
            // Pastikan nama kolom di SELECT query sesuai
            $stmt = $this->db->query("SELECT categoryid, categoryname,  FROM mscategory ORDER BY categoryname ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            // Selalu kembalikan array kosong jika gagal, agar View tidak error
            error_log("Error fetching categories: " . $e->getMessage());
            return [];
        }
    }

    

    public function getAllPaymentTypes() {
    $sql = "SELECT paymenttypeid, paymenttypename
            FROM mspaymenttype
            ORDER BY paymenttypeid ASC";

    try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("DB Error fetching payment types: " . $e->getMessage());
        return [];
    }
}


    public function insertNewPaymentType($name) {
        if (empty(trim($name))) {
            return ['success' => false, 'message' => "Payment Type Name must be filled."];
        }

        $sql = "INSERT INTO mspaymenttype (paymenttypename) VALUES (?)";        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([trim($name)]); 
            
            return ['success' => true, 'message' => 'New payment type successfully created.']; 
        } catch (PDOException $e) {
            // Dalam kasus Not Null violation pada ID, pastikan kolom mspaymenttype.paymenttypeid adalah SERIAL
            return ['success' => false, 'message' => 'Database error during insertion.'];
        }
    }

    /**
     * Menghapus tipe pembayaran yang dipilih.
     */
    public function deletePaymentType($payment_type_id) {
        $sql = "DELETE FROM mspaymenttype WHERE paymenttypeid = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$payment_type_id]);
            
            if ($stmt->rowCount() > 0) {
                 return ['success' => true, 'message' => "Payment Type deleted successfully."];
            } else {
                 return ['success' => false, 'message' => "Payment Type ID not found."];
            }
        } catch (PDOException $e) {
            if ($e->getCode() == '23503') {
                 return ['success' => false, 'message' => "Cannot delete payment type. It is currently linked to transactions."];
            }
            return ['success' => false, 'message' => "Database error during deletion."];
        }
    }
}
if (isset($_GET['action'])) {
    
    // Inisialisasi controller baru
    $controller = new PaymentController(); 
    
    // Pastikan session dimulai untuk manajemen pesan
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // --- LOGIKA POST (Insert) ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        if ($_GET['action'] == 'insert_payment_type') {
            
            $name = $_POST['name'] ?? '';
            $result = $controller->insertNewPaymentType($name);
            
            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            
            header("Location: ../Views/admin/managePayment.php");
            exit;
        }

    } 
    
    elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

        if ($_GET['action'] == 'delete_payment_type' && isset($_GET['id'])) {
            
            $id = $_GET['id'];
            $result = $controller->deletePaymentType($id);
            
            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                $_SESSION['error_message'] = $result['message'];
            }
            
            header("Location: ../Views/admin/managePayment.php");
            exit;
        }
    }
}
?>