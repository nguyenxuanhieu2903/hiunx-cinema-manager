<?php

require_once __DIR__ . '/../core/Model.php';

class Employee extends Model
{
    /**
     * Lấy toàn bộ danh sách nhân viên kèm tên rạp
     */
    public function getAll(): array
    {
        $sql = "
            SELECT 
                NV.MaNhanVien,
                NV.MaRap,
                R.TenRap,
                NV.HoTen,
                NV.NgaySinh,
                NV.GioiTinh,
                NV.SoDienThoai,
                NV.Email,
                NV.ChucVu,
                NV.NgayVaoLam,
                NV.TrangThaiNhanVien
            FROM NHAN_VIEN NV
            INNER JOIN RAP R ON R.MaRap = NV.MaRap
            ORDER BY NV.MaNhanVien ASC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin nhân viên theo mã
     */
    public function getById(int $maNhanVien): ?array
    {
        $sql = "
            SELECT 
                NV.MaNhanVien,
                NV.MaRap,
                R.TenRap,
                NV.HoTen,
                NV.NgaySinh,
                NV.GioiTinh,
                NV.SoDienThoai,
                NV.Email,
                NV.ChucVu,
                NV.NgayVaoLam,
                NV.TrangThaiNhanVien
            FROM NHAN_VIEN NV
            INNER JOIN RAP R ON R.MaRap = NV.MaRap
            WHERE NV.MaNhanVien = :maNhanVien
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maNhanVien' => $maNhanVien]);
        $emp = $stmt->fetch();

        return $emp ?: null;
    }

    /**
     * Lấy mã nhân viên tiếp theo (MAX + 1)
     */
    public function getNextId(): int
    {
        $stmt = $this->db->query("SELECT ISNULL(MAX(MaNhanVien), 0) + 1 AS NextId FROM NHAN_VIEN");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Thêm mới nhân viên
     */
    public function create(
        int $maNhanVien,
        int $maRap,
        string $hoTen,
        ?string $ngaySinh,
        ?string $gioiTinh,
        string $soDienThoai,
        ?string $email,
        string $chucVu,
        string $ngayVaoLam,
        string $trangThaiNhanVien
    ): bool {
        $sql = "
            INSERT INTO NHAN_VIEN (
                MaNhanVien, MaRap, HoTen, NgaySinh, GioiTinh,
                SoDienThoai, Email, ChucVu, NgayVaoLam, TrangThaiNhanVien
            ) VALUES (
                :maNhanVien, :maRap, :hoTen, :ngaySinh, :gioiTinh,
                :soDienThoai, :email, :chucVu, :ngayVaoLam, :trangThaiNhanVien
            )
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':maNhanVien' => $maNhanVien,
            ':maRap' => $maRap,
            ':hoTen' => $hoTen,
            ':ngaySinh' => $ngaySinh ?: null,
            ':gioiTinh' => $gioiTinh ?: null,
            ':soDienThoai' => $soDienThoai,
            ':email' => $email ?: null,
            ':chucVu' => $chucVu,
            ':ngayVaoLam' => $ngayVaoLam,
            ':trangThaiNhanVien' => $trangThaiNhanVien
        ]);
    }

    /**
     * Đếm tổng số nhân viên
     */
    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM NHAN_VIEN");
        return (int) $stmt->fetchColumn();
    }
}
