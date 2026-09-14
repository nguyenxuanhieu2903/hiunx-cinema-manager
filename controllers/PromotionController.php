<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Promotion.php';

class PromotionController extends Controller
{
    /**
     * Danh sách khuyến mãi HiunxStar cho khách hàng
     */
    public function index(): void
    {
        $promoModel = new Promotion();
        $promotions = $promoModel->getAll();

        $this->view('customer/promotions', [
            'promotions' => $promotions
        ]);
    }
}
