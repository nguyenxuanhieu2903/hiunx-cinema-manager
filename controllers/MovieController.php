<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../models/Showtime.php';

class MovieController extends Controller
{
    /**
     * Trang chủ HiunxStar
     */
    public function index(): void
    {
        $movieModel = new Movie();
        $movies = $movieModel->getActive();
        if (empty($movies)) {
            $movies = $movieModel->getAll();
        }

        $this->view('customer/home', [
            'movies' => $movies
        ]);
    }

    /**
     * Danh sách tất cả các phim (Catalogue)
     */
    public function movies(): void
    {
        $movieModel = new Movie();
        $genre = isset($_GET['genre']) ? trim($_GET['genre']) : '';
        $movies = $movieModel->getAll();

        if ($genre !== '') {
            $movies = array_filter($movies, function($m) use ($genre) {
                return stripos($m['TheLoai'], $genre) !== false;
            });
        }

        $this->view('customer/movies', [
            'movies' => $movies,
            'selectedGenre' => $genre
        ]);
    }

    /**
     * Chi tiết phim kèm lịch chiếu của phim
     */
    public function detail(): void
    {
        $maPhim = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($maPhim <= 0) {
            http_response_code(400);
            echo "Mã phim không hợp lệ.";
            return;
        }

        $movieModel = new Movie();
        $movie = $movieModel->getById($maPhim);

        if ($movie === null) {
            http_response_code(404);
            echo "Không tìm thấy phim yêu cầu.";
            return;
        }

        // Lấy danh sách suất chiếu của phim này
        $showtimeModel = new Showtime();
        $showtimes = $showtimeModel->getByMovieId($maPhim);

        $this->view('customer/movie-detail', [
            'movie' => $movie,
            'showtimes' => $showtimes
        ]);
    }
}