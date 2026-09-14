<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/') ?: '/';
$currentUser = $_SESSION['user'] ?? null;
$userRole = strtoupper($currentUser['TenRole'] ?? $currentUser['Role'] ?? '');
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand text-warning fw-bold fs-3" href="/">
            <i class="fa-solid fa-film me-2"></i>HiunxStar
        </a>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="/">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPath, '/movies') === 0 ? 'active' : '' ?>" href="/movies">Phim Đang Chiếu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPath, '/showtimes') === 0 ? 'active' : '' ?>" href="/showtimes">Lịch Chiếu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPath, '/cinemas') === 0 ? 'active' : '' ?>" href="/cinemas">Cụm Rạp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPath, '/promotions') === 0 ? 'active' : '' ?>" href="/promotions">Khuyến Mãi</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <?php if ($currentUser): ?>
                    <div class="dropdown">
                        <a class="btn btn-outline-warning dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user me-2"></i><?= htmlspecialchars($currentUser['HoTen'] ?? $currentUser['TenDangNhap']) ?>
                            <span class="badge bg-warning text-dark ms-1"><?= htmlspecialchars($userRole) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary shadow-lg">
                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    Đăng nhập: <strong><?= htmlspecialchars($currentUser['TenDangNhap']) ?></strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider border-secondary"></li>

                            <?php if ($userRole === 'ADMIN'): ?>
                                <li>
                                    <a class="dropdown-item text-warning fw-bold" href="/admin">
                                        <i class="fa-solid fa-gauge-high me-2"></i>Trang Quản Trị
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if ($userRole === 'STAFF'): ?>
                                <li>
                                    <a class="dropdown-item text-info fw-bold" href="/staff">
                                        <i class="fa-solid fa-ticket-simple me-2"></i>Khu Vực Nhân Viên
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li>
                                <a class="dropdown-item" href="/history">
                                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch Sử Đặt Vé
                                </a>
                            </li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="/logout">
                                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/login" class="btn btn-outline-light me-2">
                        <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Đăng nhập
                    </a>
                    <a href="/register" class="btn btn-warning text-dark fw-bold">
                        <i class="fa-solid fa-user-plus me-1"></i>Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>