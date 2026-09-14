<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Booking.php';

class EmployeeController extends Controller
{
    /**
     * Staff Dashboard
     */
    public function index(): void
    {
        Auth::requireRole('STAFF');

        $customerModel = new Customer();
        $bookingModel = new Booking();

        $customers = $customerModel->getAll();
        $totalCustomers = count($customers);

        $totalBookings = $bookingModel->countBookings();

        $this->view('employee/dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalBookings' => $totalBookings
        ]);
    }

    /**
     * Danh sách khách hàng
     */
    public function customers(): void
    {
        Auth::requireRole('STAFF');

        $customerModel = new Customer();

        $customers = $customerModel->getAll();

        $this->view('employee/customers', [
            'customers' => $customers
        ]);
    }

    /**
     * Danh sách đặt vé
     */
    public function bookings(): void
    {
        Auth::requireRole('STAFF');

        $bookingModel = new Booking();

        $bookings = $bookingModel->getAllBookings();

        $this->view('employee/bookings', [
            'bookings' => $bookings
        ]);
    }
}