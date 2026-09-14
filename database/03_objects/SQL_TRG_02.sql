USE QL_RAP_CHIEU_PHIM;
GO

-- =========================================================
-- TRIGGER: TRG_CapNhatTongTien
-- Mục đích:
-- Tự động cập nhật DAT_VE.TongTien
-- khi thêm/sửa/xóa chi tiết vé vào CHI_TIET_DAT_VE
--
-- Tái sử dụng Function:
--   dbo.FN_TinhTongTienDatVe(MaDatVe)
--
-- Công thức:
-- Tổng trước giảm = dbo.FN_TinhTongTienDatVe(MaDatVe)
-- Tổng sau giảm   = Tổng trước giảm - % khuyến mãi
-- =========================================================

CREATE OR ALTER TRIGGER TRG_CapNhatTongTien
ON CHI_TIET_DAT_VE
AFTER INSERT, UPDATE, DELETE
AS
BEGIN
    SET NOCOUNT ON;

    -- =====================================================
    -- Cập nhật tổng tiền cho các đơn đặt vé
    -- vừa bị tác động (thêm, cập nhật hoặc xóa chi tiết vé)
    -- =====================================================
    ;WITH DonBiTacDong AS
    (
        SELECT DISTINCT MaDatVe FROM inserted
        UNION
        SELECT DISTINCT MaDatVe FROM deleted
    )
    UPDATE DV
    SET DV.TongTien =
        dbo.FN_TinhTongTienDatVe(DV.MaDatVe)
        - (
            dbo.FN_TinhTongTienDatVe(DV.MaDatVe)
            * ISNULL(KM.PhanTramGiam, 0)
            / 100.0
          )
    FROM DAT_VE DV
    INNER JOIN DonBiTacDong D
        ON D.MaDatVe = DV.MaDatVe
    LEFT JOIN KHUYEN_MAI KM
        ON KM.MaKhuyenMai = DV.MaKhuyenMai;

END;
GO

-- =========================================================
-- KIỂM TRA TRIGGER
-- =========================================================
-- Khi có bất kỳ thay đổi nào trên CHI_TIET_DAT_VE,
-- Trigger sẽ tự động gọi dbo.FN_TinhTongTienDatVe
-- để đồng bộ lại DAT_VE.TongTien.