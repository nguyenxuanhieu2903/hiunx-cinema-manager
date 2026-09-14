<?php

require_once __DIR__ . '/../core/Model.php';

class Room extends Model
{
    /**
     * Lấy toàn bộ danh sách phòng chiếu kèm thông tin rạp
     */
    public function getAll(): array
    {
        $sql = "
            SELECT 
                PC.MaPhong,
                PC.MaRap,
                R.TenRap,
                PC.TenPhong,
                PC.TongSoGhe
            FROM PHONG_CHIEU PC
            INNER JOIN RAP R ON R.MaRap = PC.MaRap
            ORDER BY PC.MaRap ASC, PC.MaPhong ASC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Lấy phòng chiếu theo mã
     */
    public function getById(int $maPhong): ?array
    {
        $sql = "
            SELECT 
                PC.MaPhong,
                PC.MaRap,
                R.TenRap,
                PC.TenPhong,
                PC.TongSoGhe
            FROM PHONG_CHIEU PC
            INNER JOIN RAP R ON R.MaRap = PC.MaRap
            WHERE PC.MaPhong = :maPhong
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maPhong' => $maPhong]);
        $room = $stmt->fetch();

        return $room ?: null;
    }

    /**
     * Lấy danh sách phòng theo mã rạp
     */
    public function getByCinemaId(int $maRap): array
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
     * Lấy danh sách ghế của phòng chiếu kèm loại ghế
     */
    public function getSeatsByRoomId(int $maPhong): array
    {
        $sql = "
            SELECT 
                G.MaGhe,
                G.MaPhong,
                G.MaLoaiGhe,
                LG.TenLoaiGhe,
                LG.PhuThu,
                G.SoGhe,
                G.HangGhe,
                G.TrangThaiVatLy
            FROM GHE G
            INNER JOIN LOAI_GHE LG ON LG.MaLoaiGhe = G.MaLoaiGhe
            WHERE G.MaPhong = :maPhong
            ORDER BY G.HangGhe ASC, G.SoGhe ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maPhong' => $maPhong]);

        return $stmt->fetchAll();
    }

    /**
     * Thêm mới phòng chiếu
     */
    public function create(int $maPhong, int $maRap, string $tenPhong, int $tongSoGhe): bool
    {
        $sql = "
            INSERT INTO PHONG_CHIEU (MaPhong, MaRap, TenPhong, TongSoGhe)
            VALUES (:maPhong, :maRap, :tenPhong, :tongSoGhe)
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':maPhong' => $maPhong,
            ':maRap' => $maRap,
            ':tenPhong' => $tenPhong,
            ':tongSoGhe' => $tongSoGhe
        ]);
    }

    /**
     * Lấy mã phòng tiếp theo (MAX + 1)
     */
    public function getNextId(): int
    {
        $stmt = $this->db->query("SELECT ISNULL(MAX(MaPhong), 0) + 1 AS NextId FROM PHONG_CHIEU");
        $row = $stmt->fetch();
        return (int) $row['NextId'];
    }
}
