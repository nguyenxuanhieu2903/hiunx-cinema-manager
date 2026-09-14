<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Booking.php';

class PaymentController extends Controller
{
    /**
     * Hiển thị trang thanh toán
     */
    public function index(): void
    {
        Auth::requireRole('STAFF');

        $maDatVe = isset($_GET['booking_id'])
            ? (int) $_GET['booking_id']
            : 0;

        if ($maDatVe <= 0) {
            http_response_code(400);
            echo "Mã đặt vé không hợp lệ.";
            return;
        }

        $this->view('employee/payment', [
            'maDatVe' => $maDatVe
        ]);
    }

    /**
     * Xử lý thanh toán
     */
    public function store(): void
    {
        Auth::requireRole('STAFF');

        try {

            $maDatVe = isset($_POST['booking_id'])
                ? (int) $_POST['booking_id']
                : 0;

            $phuongThuc = trim(
                $_POST['payment_method'] ?? ''
            );

            $maGiaoDich = trim(
                $_POST['transaction_code'] ?? ''
            );

            if ($maDatVe <= 0) {
                throw new Exception(
                    'Mã đặt vé không hợp lệ.'
                );
            }

            if ($phuongThuc === '') {
                throw new Exception(
                    'Vui lòng chọn phương thức thanh toán.'
                );
            }

            /*
             * Sinh mã thanh toán mới.
             *
             * Đây chỉ là bước tạo mã.
             * Transaction nghiệp vụ vẫn nằm trong
             * SP_T02_ThanhToan.
             */
            $db = \Database::getConnection();

            $stmt = $db->query("
                SELECT ISNULL(MAX(MaThanhToan), 0) + 1
                AS MaThanhToanMoi
                FROM THANH_TOAN
            ");

            $row = $stmt->fetch();

            $maThanhToan = (int) $row['MaThanhToanMoi'];

            $paymentModel = new Payment();

            $result = $paymentModel->processPayment(
                $maThanhToan,
                $maDatVe,
                $phuongThuc,
                $maGiaoDich !== ''
                    ? $maGiaoDich
                    : null
            );

            if (!$result) {
                throw new Exception(
                    'Không nhận được kết quả thanh toán.'
                );
            }

            $this->view('employee/payment-success', [
                'payment' => $result
            ]);

        } catch (Throwable $e) {

            http_response_code(400);

            $this->view('employee/payment', [
                'maDatVe' => $_POST['booking_id'] ?? 0,
                'error' => $e->getMessage()
            ]);
        }
    }
}