<?php

namespace App\Controllers\Admin\TempleAdmin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\DonationModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    /**
     * Temple Admin dashboard — shows all bookings and donations (no scope restriction).
     */
    public function index()
    {
        $bookingModel  = new BookingModel();
        $donationModel = new DonationModel();
        $userModel     = new UserModel();

        $db = \Config\Database::connect();

        $totalBookings   = $bookingModel->countAll();
        $pendingBookings = $bookingModel->where('status', 'pending')->countAllResults();
        $totalDonations  = $donationModel->countAll();
        $totalDevotees   = $userModel->where('role_id', 3)->countAllResults();

        $recentBookings = $db->table('bookings b')
            ->select('b.id, b.reference, b.total_amount, b.status, b.booking_date, b.created_at, u.name as user_name')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->orderBy('b.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('admin/temple/dashboard', [
            'pageTitle'      => 'Temple Admin Dashboard',
            'totalBookings'  => $totalBookings,
            'pendingBookings'=> $pendingBookings,
            'totalDonations' => $totalDonations,
            'totalDevotees'  => $totalDevotees,
            'recentBookings' => $recentBookings,
        ]);
    }
}
