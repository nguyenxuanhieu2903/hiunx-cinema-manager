<?php 
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$posters = [
    1 => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=800&auto=format&fit=crop',
    2 => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?q=80&w=800&auto=format&fit=crop',
    3 => 'https://images.unsplash.com/photo-1574267432553-4b4628081c31?q=80&w=800&auto=format&fit=crop',
    4 => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?q=80&w=800&auto=format&fit=crop',
    5 => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=800&auto=format&fit=crop',
];
?>

<!-- Hero Banner Section -->
<div class="container-fluid p-0 mb-5 position-relative">
    <div class="hero-image" style="background-image: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format&fit=crop'); height: 520px; background-size: cover; background-position: center; filter: brightness(0.35);"></div>
    <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
        <span class="badge bg-warning text-dark fs-6 px-3 py-2 mb-3 fw-bold letter-spacing-1">HIUNXSTAR CINEMAS</span>
        <h1 class="display-3 fw-bold text-warning mb-3">TRẢI NGHIỆM ĐIỆN ẢNH ĐỈNH CAO</h1>
        <p class="lead text-light mb-4">Âm thanh sống động - Màn hình chuẩn quốc tế - Đặt vé nhanh chóng</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="/movies" class="btn btn-warning btn-lg px-5 py-3 fw-bold text-dark shadow-lg">
                <i class="fa-solid fa-ticket me-2"></i>MUA VÉ NGAY
            </a>
            <a href="/showtimes" class="btn btn-outline-light btn-lg px-4 py-3 fw-bold">
                <i class="fa-solid fa-calendar-days me-2"></i>LỊCH CHIẾU
            </a>
        </div>
    </div>
</div>

<!-- Đang chiếu section -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="text-uppercase fw-bold text-light border-start border-warning border-5 ps-3 mb-0">
            Phim Đang Chiếu
        </h2>
        <a href="/movies" class="text-warning text-decoration-none fw-bold">
            Xem tất cả phim <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    <div class="row g-4">
        <?php foreach ($movies as $movie): ?>
            <?php 
            $poster = $movie['Poster'] ?? ($posters[$movie['MaPhim']] ?? 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=800&auto=format&fit=crop');
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card bg-dark text-light h-100 border-secondary movie-card shadow-sm">
                    <div class="position-relative">
                        <img src="<?= htmlspecialchars($poster) ?>" class="card-img-top" alt="<?= htmlspecialchars($movie['TenPhim']) ?>" style="height: 360px; object-fit: cover;">
                        <span class="movie-badge-age"><?= htmlspecialchars($movie['DoTuoi']) ?>+</span>
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <h5 class="card-title fw-bold text-truncate text-warning mb-2" title="<?= htmlspecialchars($movie['TenPhim']) ?>">
                            <?= htmlspecialchars($movie['TenPhim']) ?>
                        </h5>
                        <div class="card-text text-muted small mb-3">
                            <div class="mb-1"><i class="fa-solid fa-tags me-1 text-warning"></i> <?= htmlspecialchars($movie['TheLoai']) ?></div>
                            <div><i class="fa-regular fa-clock me-1 text-warning"></i> <?= htmlspecialchars($movie['ThoiLuong']) ?> phút</div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <a href="/movie-detail?id=<?= $movie['MaPhim'] ?>" class="btn btn-outline-warning w-50 btn-sm">
                                Chi tiết
                            </a>
                            <a href="/showtimes" class="btn btn-warning w-50 btn-sm text-dark fw-bold">
                                Đặt vé
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Features Section -->
<div class="container mb-5 py-4 border-top border-secondary">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 bg-dark rounded border border-secondary h-100">
                <i class="fa-solid fa-wand-magic-sparkles fa-3x text-warning mb-3"></i>
                <h5 class="text-light fw-bold">Trải Nghiệm Đỉnh Cao</h5>
                <p class="text-muted small mb-0">Hệ thống phòng chiếu chuẩn Laser và âm thanh Dolby Atmos đa chiều mang lại cảm giác chân thực nhất.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-dark rounded border border-secondary h-100">
                <i class="fa-solid fa-bolt fa-3x text-warning mb-3"></i>
                <h5 class="text-light fw-bold">Đặt Vé Nhanh Chóng</h5>
                <p class="text-muted small mb-0">Chỉ với 3 bước đơn giản: Chọn phim, chọn chỗ ngồi và nhận ngay vé điện tử tại rạp.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-dark rounded border border-secondary h-100">
                <i class="fa-solid fa-gift fa-3x text-warning mb-3"></i>
                <h5 class="text-light fw-bold">Ưu Đãi Hấp Dẫn</h5>
                <p class="text-muted small mb-0">Tích lũy điểm thưởng thành viên và nhận các chương trình giảm giá vé hấp dẫn hàng tuần.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
