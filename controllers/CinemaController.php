<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Cinema.php';

class CinemaController extends Controller
{
    /**
     * Danh sách hệ thống rạp HiunxStar cho khách hàng
     */
    public function index(): void
    {
        $cinemaModel = new Cinema();
        $cinemas = $cinemaModel->getAll();

        // Lấy thêm thông tin phòng chiếu cho mỗi rạp
        foreach ($cinemas as &$cinema) {
            $cinema['Phongs'] = $cinemaModel->getRoomsByCinemaId((int) $cinema['MaRap']);
        }
        unset($cinema);

        $this->view('customer/cinemas', [
            'cinemas' => $cinemas
        ]);
    }
}
