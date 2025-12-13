<?php
require_once __DIR__ . '/../config/database.php';

class BookingController {
    private $db;

    public function __construct() {
        $this->db = connectDB(); 
    }

    /**
     * Mengambil detail properti berdasarkan ID.
     */
public function getUserBookings($user_id) {
    if (empty($user_id) || !is_numeric($user_id)) {
        return [];
    }
    $sql = "SELECT 
                mt.transactionid,
                mt.transactiondate,
                mt.checkindate,
                mt.checkoutdate,
                mt.totalprice,
                mp.propertyname,
                mp.propertylocation,
                mt.status_booking -- Asumsi ada kolom status booking
            FROM 
                mstransaction mt
            JOIN 
                msproperty mp ON mt.property_id = mp.property_id
            WHERE 
                mt.userid = ?
            ORDER BY 
                mt.transactiondate DESC";

    try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        error_log("DB Error fetching user bookings: " . $e->getMessage());
        return [];
    }
}
}

?>