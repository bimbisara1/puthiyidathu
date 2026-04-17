<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\DonationModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    /**
     * Super Admin dashboard with stats and charts.
     */
    public function index()
    {
        $bookingModel = new BookingModel();
        $donationModel = new DonationModel();
        $userModel = new UserModel();

        // Calculate stats
        $totalBookings = $bookingModel->countAll();
        
        // Total revenue from completed bookings
        $revenueResult = $bookingModel->db->table('bookings')
            ->selectSum('total_amount')
            ->whereIn('status', ['approved', 'completed'])
            ->get()
            ->getRowArray();
        $totalRevenue = $revenueResult['total_amount'] ?? 0;

        // Total users (devotees)
        $totalUsers = $userModel->where('role_id', 3)->countAllResults();

        // Pending approvals
        $pendingApprovals = $bookingModel->where('status', 'pending')->countAllResults();

        // Recent bookings (last 10)
        $recentBookings = $bookingModel->db->table('bookings b')
            ->select('b.id, b.reference, b.total_amount, b.status, b.booking_date, b.created_at, u.name as user_name')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->orderBy('b.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $data = [
            'pageTitle' => 'Dashboard',
            'totalRevenue' => $totalRevenue,
            'totalBookings' => $totalBookings,
            'totalUsers' => $totalUsers,
            'pendingApprovals' => $pendingApprovals,
            'recentBookings' => $recentBookings,
        ];

        return view('admin/super/dashboard', $data);
    }

    /**
     * AJAX endpoint: return monthly revenue and booking counts for the last 12 months.
     */
    public function chartData()
    {
        $bookingModel = new BookingModel();

        // Get last 12 months
        $months = [];
        $revenue = [];
        $bookingCounts = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $months[] = date('M Y', strtotime("-$i months"));

            // Revenue for this month
            $revenueResult = $bookingModel->db->table('bookings')
                ->selectSum('total_amount')
                ->where("DATE_FORMAT(created_at, '%Y-%m')", $month)
                ->whereIn('status', ['approved', 'completed'])
                ->get()
                ->getRowArray();
            $revenue[] = (float) ($revenueResult['total_amount'] ?? 0);

            // Booking count for this month
            $count = $bookingModel->db->table('bookings')
                ->where("DATE_FORMAT(created_at, '%Y-%m')", $month)
                ->countAllResults();
            $bookingCounts[] = $count;
        }

        return $this->response->setJSON([
            'months' => $months,
            'revenue' => $revenue,
            'bookingCounts' => $bookingCounts,
        ]);
    }
}
