<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Seat.php';

class SeatController extends Controller
{
    public function index(): void
    {
        $maSuatChieu = isset($_GET['showtime_id'])
            ? (int) $_GET['showtime_id']
            : 0;

        if ($maSuatChieu <= 0) {
            http_response_code(400);
            echo "Mã suất chiếu không hợp lệ";
            return;
        }

        $seatModel = new Seat();

        $seats = $seatModel->getByShowtimeId($maSuatChieu);

        $this->view('customer/seats', [
            'seats' => $seats,
            'maSuatChieu' => $maSuatChieu
        ]);
    }
}