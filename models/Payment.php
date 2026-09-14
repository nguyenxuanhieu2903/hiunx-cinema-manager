<?php

require_once __DIR__ . '/../core/Model.php';

class Payment extends Model
{
    /**
     * Thanh toán một đơn đặt vé
     * Gọi SP_T02_ThanhToan trong SQL Server
     */
    public function processPayment(
        int $maThanhToan,
        int $maDatVe,
        string $phuongThuc,
        ?string $maGiaoDich = null
    ): ?array {

        if ($maThanhToan <= 0) {
            throw new Exception('Mã thanh toán không hợp lệ.');
        }

        if ($maDatVe <= 0) {
            throw new Exception('Mã đặt vé không hợp lệ.');
        }

        if (trim($phuongThuc) === '') {
            throw new Exception('Phương thức thanh toán không được rỗng.');
        }

        $sql = "
            EXEC SP_T02_ThanhToan
                @MaThanhToan = :maThanhToan,
                @MaDatVe = :maDatVe,
                @PhuongThuc = :phuongThuc,
                @MaGiaoDich = :maGiaoDich
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':maThanhToan',
            $maThanhToan,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':maDatVe',
            $maDatVe,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':phuongThuc',
            $phuongThuc,
            PDO::PARAM_STR
        );

        if ($maGiaoDich === null || trim($maGiaoDich) === '') {
            $stmt->bindValue(
                ':maGiaoDich',
                null,
                PDO::PARAM_NULL
            );
        } else {
            $stmt->bindValue(
                ':maGiaoDich',
                $maGiaoDich,
                PDO::PARAM_STR
            );
        }

        $stmt->execute();

        $payment = $stmt->fetch();

        return $payment ?: null;
    }
}