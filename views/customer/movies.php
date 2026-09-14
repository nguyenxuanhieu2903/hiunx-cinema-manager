<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$selectedGenre = $selectedGenre ?? '';
$genres = ['Tất cả', 'Hành động', 'Khoa học viễn tưởng', 'Hoạt hình', 'Kinh dị', 'Tâm lý', 'Hài hước'];

// Fallback ảnh poster nếu cần
$posters = [
    1 => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=800&auto=format&fit=crop',
    2 => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?q=80&w=800&auto=format&fit=crop',
    3 => 'https://images.unsplash.com/photo-1574267432553-4b4628081c31?q=80&w=800&auto=format&fit=crop',
    4 => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?q=80&w=800&auto=format&fit=crop',
];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-film me-2"></i>Danh Sách Phim Đang Chiếu
            </h2>
            <p class="text-muted mb-0">Các bộ phim bom tấn điện ảnh hot nhất tại HiunxStar</p>
        </div>

        <!-- Bộ lọc thể loại -->
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($genres as $g): ?>
                <?php 
                $isActive = ($g === 'Tất cả' && $selectedGenre === '') || ($g === $selectedGenre);
                $url = $g === 'Tất cả' ? '/movies' : '/movies?genre=' . urlencode($g);
                ?>
                <a href="<?= $url ?>" class="btn btn-sm <?= $isActive ? 'btn-warning fw-bold text-dark' : 'btn-outline-secondary text-light' ?>">
                    <?= htmlspecialchars($g) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($movies)): ?>
        <div class="card bg-dark border-secondary p-5 text-center my-5">
            <i class="fa-solid fa-clapperboard fa-3x text-muted mb-3"></i>
            <h4 class="text-light">Không tìm thấy phim phù hợp</h4>
            <p class="text-muted">Vui lòng thử chọn thể loại khác hoặc quay lại danh sách toàn bộ phim.</p>
            <div>
                <a href="/movies" class="btn btn-warning fw-bold">Xem tất cả phim</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($movies as $movie): ?>
                <?php 
                $posterUrl = $posters[$movie['MaPhim']] ?? 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=800&auto=format&fit=crop';
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card bg-dark text-light h-100 border-secondary movie-card shadow-sm">
                        <div class="position-relative">
                            <img src="<?= htmlspecialchars($posterUrl) ?>" alt="<?= htmlspecialchars($movie['TenPhim']) ?>" class="card-img-top">
                            <span class="movie-badge-age"><?= htmlspecialchars($movie['DoTuoi']) ?>+</span>
                            <span class="badge bg-warning text-dark position-absolute bottom-0 start-0 m-2 fw-bold">
                                <?= htmlspecialchars($movie['TrangThaiPhim']) ?>
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <h5 class="card-title fw-bold text-truncate text-warning mb-2" title="<?= htmlspecialchars($movie['TenPhim']) ?>">
                                <?= htmlspecialchars($movie['TenPhim']) ?>
                            </h5>
                            
                            <div class="text-muted small mb-3">
                                <div class="mb-1"><i class="fa-solid fa-tags me-1 text-warning"></i> <?= htmlspecialchars($movie['TheLoai']) ?></div>
                                <div class="mb-1"><i class="fa-regular fa-clock me-1 text-warning"></i> <?= htmlspecialchars($movie['ThoiLuong']) ?> phút</div>
                                <div><i class="fa-solid fa-user-tie me-1 text-warning"></i> <?= htmlspecialchars($movie['DaoDien'] ?? 'Đang cập nhật') ?></div>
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
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>