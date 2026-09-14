<?php

require_once __DIR__ . '/../core/Model.php';

class Movie extends Model
{
    public function getAll(): array
    {
        $sql = "
            SELECT
                MaPhim,
                TenPhim,
                TheLoai,
                ThoiLuong,
                TrangThaiPhim,
                NgayKhoiChieu,
                NgayKetThuc,
                MoTaPhim,
                DaoDien,
                DoTuoi
            FROM PHIM
            ORDER BY NgayKhoiChieu DESC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getActive(): array
    {
        $sql = "
            SELECT
                MaPhim,
                TenPhim,
                TheLoai,
                ThoiLuong,
                TrangThaiPhim,
                NgayKhoiChieu,
                NgayKetThuc,
                MoTaPhim,
                DaoDien,
                DoTuoi
            FROM PHIM
            WHERE TrangThaiPhim = N'Đang chiếu'
            ORDER BY NgayKhoiChieu DESC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getById(int $maPhim): ?array
    {
        $sql = "
            SELECT
                MaPhim,
                TenPhim,
                TheLoai,
                ThoiLuong,
                TrangThaiPhim,
                NgayKhoiChieu,
                NgayKetThuc,
                MoTaPhim,
                DaoDien,
                DoTuoi
            FROM PHIM
            WHERE MaPhim = :maPhim
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':maPhim' => $maPhim
        ]);

        $movie = $stmt->fetch();

        return $movie ?: null;
    }

    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM PHIM");
        return (int) $stmt->fetchColumn();
    }

    public function getNextId(): int
    {
        $stmt = $this->db->query("SELECT ISNULL(MAX(MaPhim), 0) + 1 AS NextId FROM PHIM");
        return (int) $stmt->fetchColumn();
    }

    public function create(
        int $maPhim,
        string $tenPhim,
        string $theLoai,
        int $thoiLuong,
        string $trangThaiPhim,
        string $ngayKhoiChieu,
        ?string $ngayKetThuc,
        ?string $moTaPhim,
        ?string $daoDien,
        int $doTuoi
    ): bool {
        $sql = "
            INSERT INTO PHIM (
                MaPhim, TenPhim, TheLoai, ThoiLuong, TrangThaiPhim,
                NgayKhoiChieu, NgayKetThuc, MoTaPhim, DaoDien, DoTuoi
            ) VALUES (
                :maPhim, :tenPhim, :theLoai, :thoiLuong, :trangThaiPhim,
                :ngayKhoiChieu, :ngayKetThuc, :moTaPhim, :daoDien, :doTuoi
            )
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':maPhim' => $maPhim,
            ':tenPhim' => $tenPhim,
            ':theLoai' => $theLoai,
            ':thoiLuong' => $thoiLuong,
            ':trangThaiPhim' => $trangThaiPhim,
            ':ngayKhoiChieu' => $ngayKhoiChieu,
            ':ngayKetThuc' => $ngayKetThuc ?: null,
            ':moTaPhim' => $moTaPhim ?: null,
            ':daoDien' => $daoDien ?: null,
            ':doTuoi' => $doTuoi
        ]);
    }
}