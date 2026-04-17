<?php

namespace App\Controllers\MonthlyPooja;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\BookingItemOfferingModel;
use App\Models\MonthlyPoojaModel;
use App\Services\NotificationService;
use Config\Nakshatras;

/**
 * MonthlyPoojaController
 *
 * Handles browsing monthly pooja plans, subscribing to a plan,
 * and viewing the devotee's monthly pooja calendar.
 */
class MonthlyPoojaController extends BaseController
{
    /**
     * GET /monthly-pooja
     *
     * Display all active monthly pooja plans.
     */
    public function index(): string
    {
        helper(['url', 'form', 'temple']);

        $monthlyPoojaModel = new MonthlyPoojaModel();
        $nakshatrasConfig  = new Nakshatras();

        $data = [
            'pageTitle'  => 'Monthly Pooja Plans',
            'plans'      => $monthlyPoojaModel->getActive(),
            'nakshatras' => $nakshatrasConfig->nakshatras,
        ];

        return view('public/monthly_pooja/index', $data);
    }

    /**
     * POST /monthly-pooja/subscribe
     *
     * Validate the subscription form, create a booking record with
     * notes='monthly_pooja:{pooja_id}', create booking_item and
     * booking_item_offerings records, send a notification, and redirect.
     */
    public function subscribe(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url', 'temple']);

        // --- Validation ---
        $rules = [
            'pooja_id'         => 'required|is_natural_no_zero',
            'beneficiary_name' => 'required|min_length[2]|max_length[150]',
            'janma_nakshatra'  => 'required|min_length[1]',
            'offering_date'    => 'required|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('monthly-pooja'))
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $poojaId         = (int) $this->request->getPost('pooja_id');
        $beneficiaryName = trim($this->request->getPost('beneficiary_name'));
        $janmaNakshatra  = trim($this->request->getPost('janma_nakshatra'));
        $nakshatraEn     = trim($this->request->getPost('nakshatra_en') ?? '');
        $offeringDate    = $this->request->getPost('offering_date');

        // Resolve nakshatra English name if not provided
        if (empty($nakshatraEn)) {
            $nakshatrasConfig = new Nakshatras();
            $nakshatraEn      = $nakshatrasConfig->getEnglishByMalayalam($janmaNakshatra) ?? $janmaNakshatra;
        }

        // --- Load the plan ---
        $monthlyPoojaModel = new MonthlyPoojaModel();
        $plan              = $monthlyPoojaModel->find($poojaId);

        if (! $plan || ! $plan['is_active']) {
            return redirect()->to(site_url('monthly-pooja'))
                ->with('error', 'The selected pooja plan is not available.');
        }

        $userId = (int) session()->get('user_id');

        // --- Collect additional family member offerings ---
        $extraOfferings = [];
        $familyNames    = $this->request->getPost('family_beneficiary_name') ?? [];
        $familyNakshatras = $this->request->getPost('family_janma_nakshatra') ?? [];
        $familyNakshatrasEn = $this->request->getPost('family_nakshatra_en') ?? [];
        $familyDates    = $this->request->getPost('family_offering_date') ?? [];

        if (is_array($familyNames)) {
            foreach ($familyNames as $i => $fname) {
                $fname = trim($fname);
                if (empty($fname)) {
                    continue;
                }
                $fNakshatra   = trim($familyNakshatras[$i] ?? '');
                $fNakshatraEn = trim($familyNakshatrasEn[$i] ?? '');
                $fDate        = trim($familyDates[$i] ?? $offeringDate);

                if (empty($fNakshatraEn) && ! empty($fNakshatra)) {
                    $nakshatrasConfig = new Nakshatras();
                    $fNakshatraEn     = $nakshatrasConfig->getEnglishByMalayalam($fNakshatra) ?? $fNakshatra;
                }

                $extraOfferings[] = [
                    'beneficiary_name' => $fname,
                    'janma_nakshatra'  => $fNakshatra,
                    'nakshatra_en'     => $fNakshatraEn,
                    'offering_date'    => $fDate ?: $offeringDate,
                ];
            }
        }

        // Primary offering + any family members
        $allOfferings = array_merge(
            [[
                'beneficiary_name' => $beneficiaryName,
                'janma_nakshatra'  => $janmaNakshatra,
                'nakshatra_en'     => $nakshatraEn,
                'offering_date'    => $offeringDate,
            ]],
            $extraOfferings
        );

        $bookingModel     = new BookingModel();
        $bookingItemModel = new BookingItemModel();
        $offeringModel    = new BookingItemOfferingModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $reference = $bookingModel->generateReference();

            $bookingId = $bookingModel->insert([
                'reference'    => $reference,
                'user_id'      => $userId,
                'total_amount' => (float) $plan['price'],
                'status'       => 'pending',
                'booking_date' => $offeringDate,
                'notes'        => 'monthly_pooja:' . $poojaId,
            ]);

            if (! $bookingId) {
                throw new \RuntimeException('Failed to create booking record.');
            }

            $bookingItemId = $bookingItemModel->insert([
                'booking_id' => $bookingId,
                'vazhipad_id' => 0, // Monthly pooja — no specific vazhipad
                'quantity'   => 1,
                'unit_price' => (float) $plan['price'],
                'item_date'  => $offeringDate,
            ]);

            if (! $bookingItemId) {
                throw new \RuntimeException('Failed to create booking item record.');
            }

            $offeringModel->createOfferings((int) $bookingItemId, $allOfferings);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            // --- Send notification ---
            try {
                $notificationService = new NotificationService();
                $notificationService->send(
                    $userId,
                    'booking_confirmed',
                    'Monthly Pooja Subscription Confirmed',
                    'Your subscription to "' . $plan['name'] . '" (Ref: ' . $reference . ') has been received.',
                    site_url('my-bookings')
                );
            } catch (\Throwable $e) {
                log_message('error', 'MonthlyPoojaController::subscribe() notification error: ' . $e->getMessage());
            }

            return redirect()->to(site_url('monthly-pooja/calendar'))
                ->with('success', 'You have successfully subscribed to "' . esc($plan['name']) . '"!');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'MonthlyPoojaController::subscribe() error: ' . $e->getMessage());
            return redirect()->to(site_url('monthly-pooja'))
                ->with('error', 'An error occurred while processing your subscription. Please try again.');
        }
    }

    /**
     * GET /monthly-pooja/calendar
     *
     * Display the authenticated devotee's monthly pooja schedule.
     */
    public function calendar(): string
    {
        helper(['url', 'temple']);

        $userId = (int) session()->get('user_id');

        // Load all bookings for this user that are monthly pooja subscriptions
        $db = \Config\Database::connect();
        $bookings = $db->table('bookings')
            ->like('notes', 'monthly_pooja:', 'after')
            ->where('user_id', $userId)
            ->orderBy('booking_date', 'ASC')
            ->get()
            ->getResultArray();

        // Enrich each booking with the plan name
        $monthlyPoojaModel = new MonthlyPoojaModel();
        foreach ($bookings as &$booking) {
            if (preg_match('/monthly_pooja:(\d+)/', $booking['notes'] ?? '', $m)) {
                $plan = $monthlyPoojaModel->find((int) $m[1]);
                $booking['plan_name'] = $plan['name'] ?? 'Monthly Pooja';
                $booking['plan_schedule'] = $plan['schedule'] ?? '';
            } else {
                $booking['plan_name']     = 'Monthly Pooja';
                $booking['plan_schedule'] = '';
            }
        }
        unset($booking);

        $data = [
            'pageTitle' => 'My Monthly Pooja Schedule',
            'bookings'  => $bookings,
        ];

        return view('public/monthly_pooja/calendar', $data);
    }
}
