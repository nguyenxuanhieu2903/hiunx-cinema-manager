/**
 * HiunxStar Interactive Frontend App
 */

document.addEventListener('DOMContentLoaded', () => {
    initSeatSelection();
    initBookingCalculator();
});

// Chức năng chọn ghế và hiển thị tổng tiền tức thì
function initSeatSelection() {
    const seatButtons = document.querySelectorAll('.seat-btn:not(:disabled)');
    const selectedSeatsInput = document.getElementById('selected_seat_ids');
    const selectedSeatsDisplay = document.getElementById('selected_seats_display');
    const totalPriceDisplay = document.getElementById('total_price_display');
    const proceedBtn = document.getElementById('proceed_booking_btn');

    if (!seatButtons.length || !selectedSeatsInput) return;

    let selectedSeats = [];

    seatButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const seatId = btn.getAttribute('data-seat-id');
            const seatCode = btn.getAttribute('data-seat-code');
            const isSelected = btn.classList.contains('seat-selected');

            if (isSelected) {
                btn.classList.remove('seat-selected');
                selectedSeats = selectedSeats.filter(s => s.id !== seatId);
            } else {
                // Giới hạn chọn tối đa 8 ghế mỗi lần đặt
                if (selectedSeats.length >= 8) {
                    alert('Bạn chỉ có thể chọn tối đa 8 ghế cho một đơn đặt vé.');
                    return;
                }
                btn.classList.add('seat-selected');
                selectedSeats.push({ id: seatId, code: seatCode });
            }

            // Cập nhật input hidden
            selectedSeatsInput.value = selectedSeats.map(s => s.id).join(',');

            // Cập nhật text hiển thị
            if (selectedSeatsDisplay) {
                selectedSeatsDisplay.textContent = selectedSeats.length > 0 
                    ? selectedSeats.map(s => s.code).join(', ') 
                    : 'Chưa chọn ghế nào';
            }

            // Bật/tắt nút tiếp tục
            if (proceedBtn) {
                proceedBtn.disabled = selectedSeats.length === 0;
            }
        });
    });
}

// Chức năng tính toán giá vé theo loại vé và khuyến mãi ở trang Booking
function initBookingCalculator() {
    const ticketSelect = document.getElementById('ticket_type_select');
    const promoSelect = document.getElementById('promotion_select');
    const finalPriceDisplay = document.getElementById('final_price_display');
    const seatCount = parseInt(document.getElementById('booking_seat_count')?.value || '1', 10);
    const basePrice = 50000; // Giá ước tính cơ bản hiển thị tạm thời

    if (!ticketSelect || !finalPriceDisplay) return;

    function recalculate() {
        let pricePerTicket = basePrice;
        const selectedOption = ticketSelect.options[ticketSelect.selectedIndex];
        const ticketTypeId = selectedOption.value;

        if (ticketTypeId === '1') pricePerTicket = 50000;      // Người lớn
        else if (ticketTypeId === '2') pricePerTicket = 40000; // Trẻ em
        else if (ticketTypeId === '3') pricePerTicket = 45000; // Sinh viên
        else if (ticketTypeId === '4') pricePerTicket = 80000; // VIP

        let total = pricePerTicket * seatCount;

        // Khuyến mãi nếu có
        if (promoSelect && promoSelect.value !== '') {
            const promoOption = promoSelect.options[promoSelect.selectedIndex];
            const discountPercent = parseFloat(promoOption.getAttribute('data-discount') || '0');
            if (discountPercent > 0) {
                total = total * (1 - discountPercent / 100);
            }
        }

        finalPriceDisplay.textContent = new Intl.NumberFormat('vi-VN').format(total) + ' VNĐ';
    }

    ticketSelect.addEventListener('change', recalculate);
    if (promoSelect) {
        promoSelect.addEventListener('change', recalculate);
    }
    recalculate();
}
