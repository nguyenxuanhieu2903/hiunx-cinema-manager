<?php

require_once __DIR__ . '/../core/Model.php';

class Promotion extends Model
{
    /**
     * Lấy toàn bộ danh sách khuyến mãi
     */
    public function getAll(): array
    {
        $sql = "
            SELECT 
                MaKhuyenMai,
                TenKhuyenMai,
                PhanTramGiam,
                NgayBatDau,
                NgayKetThuc,
                CASE 
                    WHEN CAST(GETDATE() AS DATE) BETWEEN NgayBatDau AND NgayKetThuc THEN N'Đang áp dụng'
                    WHEN CAST(GETDATE() AS DATE) < NgayBatDau THEN N'Sắp diễn ra'
                    ELSE N'Đã kết thúc'
                END AS TrangThai
            FROM KHUYEN_MAI
            ORDER BY NgayBatDau DESC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách khuyến mãi đang còn hiệu lực
     */
    public function getActive(): array
    {
        $sql = "
            SELECT 
                MaKhuyenMai,
                TenKhuyenMai,
                PhanTramGiam,
                NgayBatDau,
                NgayKetThuc
            FROM KHUYEN_MAI
            WHERE CAST(GETDATE() AS DATE) BETWEEN NgayBatDau AND NgayKetThuc
            ORDER BY PhanTramGiam DESC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin một khuyến mãi
     */
    public function getById(int $maKhuyenMai): ?array
    {
        $sql = "
            SELECT 
                MaKhuyenMai,
                TenKhuyenMai,
                PhanTramGiam,
                NgayBatDau,
                NgayKetThuc
            FROM KHUYEN_MAI
            WHERE MaKhuyenMai = :maKhuyenMai
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maKhuyenMai' => $maKhuyenMai]);
        $promo = $stmt->fetch();

        return $promo ?: null;
    }

    /**
     * Tạo mới khuyến mãi
     */
    public function create(
        int $maKhuyenMai,
        string $tenKhuyenMai,
        float $phanTramGiam,
        string $ngayBatDau,
        string $ngayKetThuc
    ): bool {
        $sql = "
            INSERT INTO KHUYEN_MAI (MaKhuyenMai, TenKhuyenMai, PhanTramGiam, NgayBatDau, NgayKetThuc)
            VALUES (:maKhuyenMai, :tenKhuyenMai, :phanTramGiam, :ngayBatDau, :ngayKetThuc)
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':maKhuyenMai' => $maKhuyenMai,
            ':tenKhuyenMai' => $tenKhuyenMai,
            ':phanTramGiam' => $phanTramGiam,
            ':ngayBatDau'   => $ngayBatDau,
            ':ngayKetThuc'  => $ngayKetThuc
        ]);
    }

    /**
     * Lấy mã khuyến mãi tiếp theo (MAX + 1)
     */
    public function getNextId(): int
    {
        $stmt = $this->db->query("SELECT ISNULL(MAX(MaKhuyenMai), 0) + 1 AS NextId FROM KHUYEN_MAI");
        $row = $stmt->fetch();
        return (int) $row['NextId'];
    }
}
