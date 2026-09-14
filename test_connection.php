<?php

$serverName = "localhost,1433";
$database = "QL_RAP_CHIEU_PHIM";
$username = "sa";
$password = "Hieu29032006@";

try {
    $dsn = "sqlsrv:Server=$serverName;Database=$database";

    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "KET NOI SQL SERVER THANH CONG!";
} catch (PDOException $e) {
    echo "KET NOI THAT BAI: " . $e->getMessage();
}