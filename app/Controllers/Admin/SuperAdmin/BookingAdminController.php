<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\BookingItemOfferingModel;
use App\Models\NotificationModel;

class BookingAdminController extends BaseController
{
    /**
     * List all bookings with optional filters.
     */
    public function index()
    {
        $bookingModel = new BookingModel();

        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');
        $userName = $this->request->getGet('user_name');

        $builder = $bookingModel->db->table('bookings b')
            ->select('b.id, b.reference, b.total_amount, b.status, b.booking_date, b.created_at, u.name as user_name, u.email as user_email')
            ->join('users u', 'u.id = b.user_id', 'left');

        if ($dateFrom) {
            $builder->where('b.booking_date >=', $dateFrom);
        }
        if ($dateTo) {
            $builder->where('b.booking_date <=', $dateTo);
        }
        if ($status) {
            $builder->where('b.status', $status);
        }
        if ($userName) {
            $builder->like('u.name', $userName);
        }

        $bookings = $builder->orderBy('b.created_at', 'DESC')->get()->getResultArray();

        return view('admin/super/bookings/index', [
            'pageTitle' => 'Bookings',
            'bookings'  => $bookings,
            'filters'   => compact('dateFrom', 'dateTo', 'status', 'userName'),
        ]);
    }

    /**
     * Show booking detail with items and offerings.
     */
    public function detail(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->db->table('bookings b')
            ->select('b.*, u.name as user_name, u.email as user_email, u.phone as user_phone')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->where('b.id', $id)
            ->get()
            ->getRowArray();

        if (!$booking) {
            return redirect()->to(site_url('admin/bookings'))->with('error', 'Booking not found.');
        }

        $itemModel = new BookingItemModel();
        $items = $itemModel->db->table('booking_items bi')
            ->select('bi.*, v.name as vazhipad_name, d.name as devotee_name')
            ->join('vazhipads v', 'v.id = bi.vazhipad_id', 'left')
            ->join('devotees d', 'd.id = bi.devotee_id', 'left')
            ->where('bi.booking_id', $id)
            ->get()
            ->getResultArray();

        $offeringModel = new BookingItemOfferingModel();
        foreach ($items as &$item) {
            $item['offerings'] = $offeringModel->where('booking_item_id', $item['id'])->findAll();
        }
        unset($item);

        return view('admin/super/bookings/detail', [
            'pageTitle' => 'Booking #' . $booking['reference'],
            'booking'   => $booking,
            'items'     => $items,
        ]);
    }

    /**
     * Approve a booking.
     */
    public function approve(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);

        if (!$booking) {
            return redirect()->to(site_url('admin/bookings'))->with('error', 'Booking not found.');
        }

        $bookingModel->updateStatus($id, 'approved', session()->get('user_id'));

        // Send notification to user
        $notificationModel = new NotificationModel();
        $notificationModel->createNotification(
            $booking['user_id'],
            'booking',
            'Booking Approved',
            'Your booking ' . $booking['reference'] . ' has been approved.'
        );

        return redirect()->to(site_url('admin/bookings/' . $id))
            ->with('success', 'Booking approved successfully.');
    }

    /**
     * Reject a booking.
     */
    public function reject(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);

        if (!$booking) {
            return redirect()->to(site_url('admin/bookings'))->with('error', 'Booking not found.');
        }

        $bookingModel->updateStatus($id, 'rejected', session()->get('user_id'));

        // Send notification to user
        $notificationModel = new NotificationModel();
        $notificationModel->createNotification(
            $booking['user_id'],
            'booking',
            'Booking Rejected',
            'Your booking ' . $booking['reference'] . ' has been rejected. Please contact the temple for more information.'
        );

        return redirect()->to(site_url('admin/bookings/' . $id))
            ->with('success', 'Booking rejected.');
    }
}
