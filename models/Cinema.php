<?php

require_once __DIR__ . '/../core/Model.php';

class Cinema extends Model
{
    /**
     * Lấy danh sách tất cả các rạp chiếu
     */
    public function getAll(): array
    {
        $sql = "
            SELECT 
                R.MaRap,
                R.TenRap,
                R.DiaChi,
                R.Hotline,
                COUNT(PC.MaPhong) AS SoPhongChieu
            FROM RAP R
            LEFT JOIN PHONG_CHIEU PC ON PC.MaRap = R.MaRap
            GROUP BY R.MaRap, R.TenRap, R.DiaChi, R.Hotline
            ORDER BY R.MaRap ASC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin rạp theo mã
     */
    public function getById(int $maRap): ?array
    {
        $sql = "
            SELECT MaRap, TenRap, DiaChi, Hotline
            FROM RAP
            WHERE MaRap = :maRap
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maRap' => $maRap]);
        $cinema = $stmt->fetch();

        return $cinema ?: null;
    }

    /**
     * Lấy danh sách phòng chiếu thuộc về rạp
     */
    public function getRoomsByCinemaId(int $maRap): array
    {
        $sql = "
            SELECT MaPhong, MaRap, TenPhong, TongSoGhe
            FROM PHONG_CHIEU
            WHERE MaRap = :maRap
            ORDER BY MaPhong ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maRap' => $maRap]);

        return $stmt->fetchAll();
    }

    /**
     * Thêm mới rạp chiếu
     */
    public function create(int $maRap, string $tenRap, string $diaChi, string $hotline): bool
    {
        $sql = "
            INSERT INTO RAP (MaRap, TenRap, DiaChi, Hotline)
            VALUES (:maRap, :tenRap, :diaChi, :hotline)
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':maRap' => $maRap,
            ':tenRap' => $tenRap,
            ':diaChi' => $diaChi,
            ':hotline' => $hotline
        ]);
    }

    /**
     * Lấy mã rạp tiếp theo (MAX + 1)
     */
    public function getNextId(): int
    {
        $stmt = $this->db->query("SELECT ISNULL(MAX(MaRap), 0) + 1 AS NextId FROM RAP");
        $row = $stmt->fetch();
        return (int) $row['NextId'];
    }
}
