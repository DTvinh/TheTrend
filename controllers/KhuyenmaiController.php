<?php
class KhuyenmaiController
{
    public $modelKhuyenmai;
    public function __construct() {
        $this->modelKhuyenmai = new khuyenmai();
    }

    // khuyến mãi
    public function khuyenmai() {
        // Lấy dữ liệu từ model
        $khuyen_mais = $this->modelKhuyenmai->getAllKM();
        // var_dump($khuyen_mais); die($khuyen_mais);
        // Gửi dữ liệu đến view
        require_once 'khuyenmai.php';
    }
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }

        if (empty($_POST['voucher'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Chưa nhập mã voucher'
            ]);
            exit;
        }

        $ma_voucher = trim($_POST['voucher']);

        // require_once './models/Khuyenmai.php';
        // $model = new Khuyenmai();

        $voucher = $this->modelKhuyenmai->checkVoucher($ma_voucher);

        if (!$voucher) {
            echo json_encode([
                'success' => false,
                'message' => 'Voucher không tồn tại hoặc đã hết hạn'
            ]);
            exit;
        }

        echo json_encode([
            'success' => true,
            'phan_tram_giam' => $voucher['phan_tram_giam']
            // ',ten_khuyen_mai' => $voucher['ten_khuyen_mai']
        ]);
        exit;
    }
}
