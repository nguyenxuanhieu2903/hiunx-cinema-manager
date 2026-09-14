<?php

require_once __DIR__ . '/../core/Model.php';

class Showtime extends Model
{
    public function getByMovieId(int $maPhim): array
    {
        $sql = "
            SELECT
                MaSuatChieu,
                MaPhim,
                TenPhim,
                MaRap,
                TenRap,
                MaPhong,
                TenPhong,
                NgayChieu,
                GioBatDau,
                GioKetThuc,
                TrangThaiSuatChieu
            FROM VW_LichChieuPhim
            WHERE MaPhim = :maPhim
            ORDER BY NgayChieu ASC, GioBatDau ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':maPhim' => $maPhim
        ]);

        return $stmt->fetchAll();
    }

    public function createShowtime(
        int $maSuatChieu,
        int $maPhim,
        int $maPhong,
        string $ngayChieu,
        string $gioBatDau,
        string $gioKetThuc
    ): ?array {
        if ($maSuatChieu <= 0) {
            throw new Exception('Mã suất chiếu không hợp lệ.');
        }

        if ($maPhim <= 0) {
            throw new Exception('Mã phim không hợp lệ.');
        }

        if ($maPhong <= 0) {
            throw new Exception('Mã phòng không hợp lệ.');
        }

        if ($ngayChieu === '') {
            throw new Exception('Ngày chiếu không được để trống.');
        }

        if ($gioBatDau === '' || $gioKetThuc === '') {
            throw new Exception('Giờ bắt đầu và giờ kết thúc không được để trống.');
        }

        $sql = "
            EXEC SP_T04_TaoSuatChieu
                @MaSuatChieu = :maSuatChieu,
                @MaPhim = :maPhim,
                @MaPhong = :maPhong,
                @NgayChieu = :ngayChieu,
                @GioBatDau = :gioBatDau,
                @GioKetThuc = :gioKetThuc
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':maSuatChieu',
            $maSuatChieu,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':maPhim',
            $maPhim,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':maPhong',
            $maPhong,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':ngayChieu',
            $ngayChieu,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':gioBatDau',
            $gioBatDau,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':gioKetThuc',
            $gioKetThuc,
            PDO::PARAM_STR
        );

        $stmt->execute();

        $result = $stmt->fetch();

        return $result ?: null;
    }

    
    public function getAll(): array
    {
        $sql = "
            SELECT
                MaSuatChieu,
                MaPhim,
                TenPhim,
                MaRap,
                TenRap,
                MaPhong,
                TenPhong,
                NgayChieu,
                GioBatDau,
                GioKetThuc,
                TrangThaiSuatChieu
            FROM VW_LichChieuPhim
            ORDER BY
                NgayChieu ASC,
                GioBatDau ASC,
                MaSuatChieu ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

}
