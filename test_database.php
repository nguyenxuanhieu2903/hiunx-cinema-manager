<?php

require_once __DIR__ . '/core/Database.php';

try {
    $db = Database::getConnection();

    echo "DATABASE CLASS KET NOI THANH CONG!";
} catch (PDOException $e) {
    echo "KET NOI THAT BAI: " . $e->getMessage();
}