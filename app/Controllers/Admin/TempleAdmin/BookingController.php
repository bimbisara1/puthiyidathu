<?php

namespace App\Controllers\Admin\TempleAdmin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\BookingItemOfferingModel;
use App\Models\VazhipadModel;
use App\Models\UserModel;
use App\Models\NotificationModel;
use App\Services\NotificationService;
use Config\Nakshatras;

class BookingController extends BaseController
{
    /**
     * List ALL bookings with optional filters.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

        $builder = $db->table('bookings b')
            ->select('b.id, b.reference, b.total_amount, b.status, b.booking_date, b.created_at, u.name as user_name, u.email as user_email')
            ->join('users u', 'u.id = b.user_id', 'left');

        if ($dateFrom) $builder->where('b.booking_date >=', $dateFrom);
        if ($dateTo)   $builder->where('b.booking_date <=', $dateTo);
        if ($status)   $builder->where('b.status', $status);

        $bookings = $builder->orderBy('b.created_at', 'DESC')->get()->getResultArray();

        return view('admin/temple/bookings/index', [
            'pageTitle' => 'Bookings',
            'bookings'  => $bookings,
            'filters'   => compact('dateFrom', 'dateTo', 'status'),
        ]);
    }

    /**
     * Show booking detail with items and offerings.
     */
    public function detail(int $id)
    {
        $db = \Config\Database::connect();

        $booking = $db->table('bookings b')
            ->select('b.*, u.name as user_name, u.email as user_email, u.phone as user_phone')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->where('b.id', $id)
            ->get()
            ->getRowArray();

        if (!$booking) {
            return redirect()->to(site_url('temple-admin/bookings'))->with('error', 'Booking not found.');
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

        return view('admin/temple/bookings/detail', [
            'pageTitle' => 'Booking #' . esc($booking['reference']),
            'booking'   => $booking,
            'items'     => $items,
        ]);
    }

    /**
     * Show form to create a booking for a walk-in devotee.
     */
    public function create()
    {
        helper(['temple', 'url']);

        $nakshatrasConfig = new Nakshatras();

        return view('admin/temple/bookings/create', [
            'pageTitle'  => 'Walk-in Booking',
            'devotees'   => (new \App\Models\DevoteeModel())->getAvailable(),
            'nakshatras' => $nakshatrasConfig->nakshatras,
        ]);
    }

    /**
     * Store a walk-in booking created by the temple admin.
     * Accepts JSON booking_data (same format as confirm-direct) when walkin=1.
     */
    public function store()
    {
        helper(['temple', 'url']);

        // New-style JSON submission from the redesigned walk-in form
        if ($this->request->getPost('walkin') === '1') {
            return $this->storeFromJson();
        }

        // Legacy form fallback (old form fields)
        $rules = [
            'devotee_name'   => 'required|min_length[2]|max_length[150]',
            'booking_date'   => 'required|valid_date[Y-m-d]',
            'vazhipad_ids'   => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to(site_url('temple-admin/bookings'))->with('error', 'Invalid submission.');
    }

    /**
     * Handle JSON booking_data from the new walk-in booking form.
     * Same payload format as BookingController::confirmDirect().
     */
    private function storeFromJson()
    {
        $rawData = $this->request->getPost('booking_data');
        if (!$rawData) {
            return redirect()->back()->with('error', 'No booking data received.');
        }

        $items = json_decode($rawData, true);
        if (!is_array($items) || empty($items)) {
            return redirect()->back()->with('error', 'Invalid booking data.');
        }

        $bookingModel     = new BookingModel();
        $bookingItemModel = new BookingItemModel();
        $offeringModel    = new BookingItemOfferingModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $total = 0.0;
            foreach ($items as $item) {
                $vzTotal = array_sum(array_column($item['vazhipads'], 'price'));
                $total += $vzTotal * count($item['persons']);
            }

            $primaryDate = $items[0]['date'] ?? date('Y-m-d');
            $reference   = $bookingModel->generateReference();
            $adminUserId = session()->get('user_id');

            // Create a guest user for the walk-in devotee
            $userModel   = new \App\Models\UserModel();
            $devoteeName = $items[0]['persons'][0]['name'] ?? 'Walk-in Devotee';
            $guestEmail  = 'walkin_' . time() . '@temple.local';
            $userId = $userModel->createUser([
                'role_id'       => 3,
                'name'          => $devoteeName,
                'email'         => $guestEmail,
                'phone'         => $items[0]['persons'][0]['phone'] ?? null,
                'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT),
                'is_active'     => 1,
            ]);

            $bookingId = $bookingModel->insert([
                'reference'    => $reference,
                'user_id'      => $userId,
                'total_amount' => $total,
                'status'       => 'approved', // walk-in = auto-approved
                'booking_date' => $primaryDate,
                'notes'        => 'Walk-in booking by temple admin',
                'approved_by'  => $adminUserId,
                'approved_at'  => date('Y-m-d H:i:s'),
            ]);

            if (!$bookingId) throw new \RuntimeException('Failed to create booking.');

            foreach ($items as $item) {
                $itemDate  = $item['date'] ?? $primaryDate;
                $devoteeId = (int) ($item['devoteeId'] ?? 0);

                foreach ($item['vazhipads'] as $vazhipad) {
                    $bookingItemId = $bookingItemModel->insert([
                        'booking_id'  => $bookingId,
                        'vazhipad_id' => (int) $vazhipad['id'],
                        'devotee_id'  => $devoteeId ?: null,
                        'quantity'    => 1,
                        'unit_price'  => (float) $vazhipad['price'],
                        'item_date'   => $itemDate,
                    ]);

                    if (!$bookingItemId) throw new \RuntimeException('Failed to create booking item.');

                    $offeringRows = [];
                    foreach ($item['persons'] as $person) {
                        if (empty($person['name'])) continue;
                        $offeringRows[] = [
                            'beneficiary_name' => $person['name'],
                            'janma_nakshatra'  => $person['star']   ?? '',
                            'nakshatra_en'     => $person['starEn'] ?? '',
                            'offering_date'    => $itemDate,
                        ];
                    }
                    if (!empty($offeringRows)) {
                        $offeringModel->createOfferings((int) $bookingItemId, $offeringRows);
                    }
                }
            }

            $db->transComplete();
            if ($db->transStatus() === false) throw new \RuntimeException('Transaction failed.');

            return redirect()->to(site_url('temple-admin/bookings'))
                ->with('success', 'Walk-in booking ' . $reference . ' created and approved successfully.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'TempleAdmin BookingController::storeFromJson() error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create booking. Please try again.');
        }
    }

    /**
     * Approve a booking.
     */
    public function approve(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);

        if (!$booking) {
            return redirect()->to(site_url('temple-admin/bookings'))->with('error', 'Booking not found.');
        }

        $bookingModel->updateStatus($id, 'approved', session()->get('user_id'));

        $notificationModel = new NotificationModel();
        $notificationModel->createNotification(
            $booking['user_id'],
            'booking_approved',
            'Booking Approved',
            'Your booking ' . $booking['reference'] . ' has been approved.'
        );

        return redirect()->to(site_url('temple-admin/bookings/' . $id))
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
            return redirect()->to(site_url('temple-admin/bookings'))->with('error', 'Booking not found.');
        }

        $bookingModel->updateStatus($id, 'rejected', session()->get('user_id'));

        $notificationModel = new NotificationModel();
        $notificationModel->createNotification(
            $booking['user_id'],
            'booking_rejected',
            'Booking Rejected',
            'Your booking ' . $booking['reference'] . ' has been rejected. Please contact the temple for more information.'
        );

        return redirect()->to(site_url('temple-admin/bookings/' . $id))
            ->with('success', 'Booking rejected.');
    }
}
