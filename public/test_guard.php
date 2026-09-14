<?php

session_start();

require_once __DIR__ . '/../core/Auth.php';

echo "<h1>TEST ROLE GUARD</h1>";

Auth::requireRole('ADMIN');

echo "Bạn được phép truy cập khu vực ADMIN.";