<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Showtime.php';
require_once __DIR__ . '/../core/Auth.php';

class ShowtimeController extends Controller
{
    public function index(): void
    {
        $showtimeModel = new Showtime();

        $showtimes = $showtimeModel->getAll();

        $this->view('customer/showtimes', [
            'showtimes' => $showtimes
        ]);
    }

    public function admin(): void
    {
        Auth::requireRole('ADMIN');

        $this->view('admin/showtimes');
    }

    public function create(): void
    {
        Auth::requireRole('ADMIN');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            return;
        }

        try {
            $maSuatChieu = isset($_POST['ma_suat_chieu'])
                ? (int) $_POST['ma_suat_chieu']
                : 0;

            $maPhim = isset($_POST['ma_phim'])
                ? (int) $_POST['ma_phim']
                : 0;

            $maPhong = isset($_POST['ma_phong'])
                ? (int) $_POST['ma_phong']
                : 0;

            $ngayChieu = trim($_POST['ngay_chieu'] ?? '');
            $gioBatDau = trim($_POST['gio_bat_dau'] ?? '');
            $gioKetThuc = trim($_POST['gio_ket_thuc'] ?? '');

            $showtimeModel = new Showtime();

            $result = $showtimeModel->createShowtime(
                $maSuatChieu,
                $maPhim,
                $maPhong,
                $ngayChieu,
                $gioBatDau,
                $gioKetThuc
            );

            if (!$result) {
                throw new Exception(
                    'Không nhận được kết quả tạo suất chiếu.'
                );
            }

            $this->view('admin/showtimes', [
                'success' => 'Tạo suất chiếu thành công.',
                'result' => $result
            ]);

        } catch (Throwable $e) {
            http_response_code(400);

            $this->view('admin/showtimes', [
                'error' => $e->getMessage()
            ]);
        }
    }
}