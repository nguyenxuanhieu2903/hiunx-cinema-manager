<?php

require_once __DIR__ . '/../core/Model.php';

class Seat extends Model
{
    public function getByShowtimeId(int $maSuatChieu): array
    {
        $sql = "
            SELECT
                gs.MaSuatChieu,
                gs.MaGhe,
                gs.TrangThaiDat,
                gs.ThoiGianGiu,
                g.MaPhong,
                g.MaLoaiGhe,
                lg.TenLoaiGhe,
                g.SoGhe,
                g.HangGhe,
                g.TrangThaiVatLy
            FROM GHE_SUATCHIEU gs
            INNER JOIN GHE g
                ON gs.MaGhe = g.MaGhe
            LEFT JOIN LOAI_GHE lg
                ON lg.MaLoaiGhe = g.MaLoaiGhe
            WHERE gs.MaSuatChieu = :maSuatChieu
            ORDER BY g.HangGhe ASC, g.SoGhe ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':maSuatChieu' => $maSuatChieu
        ]);

        return $stmt->fetchAll();
    }
}