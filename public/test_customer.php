<?php

session_start();

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../models/Customer.php';

$customerModel = new Customer();

$customers = $customerModel->getAll();

echo "<h1>DANH SACH KHACH HANG</h1>";

echo "<pre>";
print_r($customers);
echo "</pre>";
