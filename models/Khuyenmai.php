<?php
class Khuyenmai
{
    public $conn;
    public function __construct() {
        $this->conn = connectDB();
    }

    // khuyến mãi
    public function getAllKM() {
        try {
            $sql = "SELECT * FROM `khuyen_mais` ORDER BY `id` DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo 'Lỗi: ' . $e->getMessage();
            return [];
        }
    }

  public function checkVoucher($code)
    {
        $sql = "
            SELECT * FROM khuyen_mais
            WHERE ma_khuyen_mai = ?
              AND trang_thai = 0
              AND ngay_bat_dau <= NOW()
              AND ngay_ket_thuc >= NOW()
            LIMIT 1
        ";
        //         $sql = "
        //     SELECT * FROM khuyen_mais
        //     WHERE ma_khuyen_mai = ?
        //     LIMIT 1
        // ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$code]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}