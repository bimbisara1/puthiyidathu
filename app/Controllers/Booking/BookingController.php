<?php

namespace App\Controllers\Booking;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\BookingItemOfferingModel;
use App\Models\VazhipadModel;
use App\Services\NotificationService;
use App\Services\PdfService;
use Config\Nakshatras;

/**
 * BookingController
 *
 * Handles the full booking lifecycle:
 *   - Session-based cart management (add, remove, update items and offerings)
 *   - Checkout and order confirmation with DB transaction
 *   - Booking history and receipt download for the authenticated devotee
 */
class BookingController extends BaseController
{
    // -------------------------------------------------------------------------
    // Cart — AJAX endpoints
    // -------------------------------------------------------------------------

    /**
     * POST /booking/cart/add
     *
     * Add a vazhipad to the session cart.
     * Returns JSON: { success: true, cart_count: N }
     */
    public function addToCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $vazhipadId  = (int) $this->request->getPost('vazhipad_id');
        $bookingDate = $this->request->getPost('booking_date');
        $quantity    = max(1, (int) $this->request->getPost('quantity'));

        $vazhipadModel = new VazhipadModel();
        $vazhipad      = $vazhipadModel->find($vazhipadId);

        if (! $vazhipad) {
            return $this->response->setJSON(['success' => false, 'message' => 'Vazhipad not found.']);
        }

        $session = session();
        $cart    = $session->get('cart') ?? [];

        $key        = uniqid('ci_', true);
        $cart[$key] = [
            'vazhipad_id'   => (int) $vazhipad['id'],
            'vazhipad_name' => $vazhipad['name'],
            'vazhipad_slug' => $vazhipad['slug'],
            'price'         => (float) $vazhipad['price'],
            'timing'        => $vazhipad['timing'] ?? '',
            'booking_date'  => $bookingDate,
            'quantity'      => $quantity,
            'offerings'     => [],
        ];

        $session->set('cart', $cart);

        return $this->response->setJSON([
            'success'    => true,
            'cart_count' => count($cart),
        ]);
    }

    /**
     * POST /booking/cart/remove
     *
     * Remove an item from the session cart by its unique key.
     * Returns JSON: { success: true, cart_count: N }
     */
    public function removeFromCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $cartKey = $this->request->getPost('cart_key');

        $session = session();
        $cart    = $session->get('cart') ?? [];

        unset($cart[$cartKey]);
        $session->set('cart', $cart);

        return $this->response->setJSON([
            'success'    => true,
            'cart_count' => count($cart),
        ]);
    }

    /**
     * POST /booking/cart/update
     *
     * Update quantity and/or booking_date for a cart item.
     * Returns JSON: { success: true, total: '₹X,XXX.XX' }
     */
    public function updateCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $cartKey     = $this->request->getPost('cart_key');
        $quantity    = max(1, (int) $this->request->getPost('quantity'));
        $bookingDate = $this->request->getPost('booking_date');

        $session = session();
        $cart    = $session->get('cart') ?? [];

        if (! isset($cart[$cartKey])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        $cart[$cartKey]['quantity']     = $quantity;
        $cart[$cartKey]['booking_date'] = $bookingDate;

        $session->set('cart', $cart);

        // Recalculate grand total
        $total = 0.0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $this->response->setJSON([
            'success' => true,
            'total'   => format_price($total),
        ]);
    }

    /**
     * POST /booking/cart/offering/add
     *
     * Append a pooja offering (beneficiary) row to a cart item.
     * Returns JSON with rendered HTML for the new offering row.
     */
    public function addOffering(): \CodeIgniter\HTTP\ResponseInterface
    {
        $cartKey         = $this->request->getPost('cart_key');
        $beneficiaryName = trim($this->request->getPost('beneficiary_name') ?? '');
        $janmaNakshatra  = trim($this->request->getPost('janma_nakshatra') ?? '');
        $nakshatraEn     = trim($this->request->getPost('nakshatra_en') ?? '');
        $offeringDate    = $this->request->getPost('offering_date');

        $session = session();
        $cart    = $session->get('cart') ?? [];

        if (! isset($cart[$cartKey])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        $offering = [
            'beneficiary_name' => $beneficiaryName,
            'janma_nakshatra'  => $janmaNakshatra,
            'nakshatra_en'     => $nakshatraEn,
            'offering_date'    => $offeringDate,
        ];

        $cart[$cartKey]['offerings'][] = $offering;
        $session->set('cart', $cart);

        $offeringIndex = count($cart[$cartKey]['offerings']) - 1;

        // Build the HTML row for the new offering
        $nakshatrasConfig = new Nakshatras();
        $nakshatras       = $nakshatrasConfig->nakshatras;

        $html = $this->buildOfferingRowHtml($cartKey, $offeringIndex, $offering, $nakshatras);

        return $this->response->setJSON([
            'success' => true,
            'html'    => $html,
        ]);
    }

    /**
     * POST /booking/cart/offering/remove
     *
     * Remove an offering at a given index from a cart item.
     * Returns JSON: { success: true }
     */
    public function removeOffering(): \CodeIgniter\HTTP\ResponseInterface
    {
        $cartKey       = $this->request->getPost('cart_key');
        $offeringIndex = (int) $this->request->getPost('offering_index');

        $session = session();
        $cart    = $session->get('cart') ?? [];

        if (! isset($cart[$cartKey])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        array_splice($cart[$cartKey]['offerings'], $offeringIndex, 1);
        $session->set('cart', $cart);

        return $this->response->setJSON(['success' => true]);
    }

    // -------------------------------------------------------------------------
    // Cart — page view
    // -------------------------------------------------------------------------

    /**
     * GET /booking/cart
     *
     * Display the booking cart page.
     */
    public function cart(): string
    {
        helper(['url', 'form', 'temple']);

        $nakshatrasConfig = new Nakshatras();

        $data = [
            'pageTitle'  => 'Your Booking Cart',
            'cart'       => session()->get('cart') ?? [],
            'nakshatras' => $nakshatrasConfig->nakshatras,
        ];

        return view('public/booking/cart', $data);
    }

    // -------------------------------------------------------------------------
    // Checkout
    // -------------------------------------------------------------------------

    /**
     * GET /booking/checkout
     *
     * Display the order confirmation / checkout summary page.
     * Redirects to cart if cart is empty.
     */
    public function checkout(): \CodeIgniter\HTTP\RedirectResponse|string
    {
        helper(['url', 'form', 'temple']);

        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to(site_url('booking/cart'))->with('warning', 'Your cart is empty.');
        }

        $total = 0.0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $data = [
            'pageTitle' => 'Confirm Your Booking',
            'cart'      => $cart,
            'total'     => $total,
        ];

        return view('public/booking/confirm', $data);
    }

    /**
     * POST /booking/confirm
     *
     * Validate cart, check slot availability, persist booking in a DB transaction,
     * send notification, clear cart, and redirect to success page.
     */
    public function confirm(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url', 'temple']);

        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to(site_url('booking/cart'))->with('error', 'Your cart is empty.');
        }

        // --- Validate all items have a booking_date ---
        foreach ($cart as $key => $item) {
            if (empty($item['booking_date'])) {
                return redirect()->to(site_url('booking/cart'))
                    ->with('error', 'Please select a booking date for all items.');
            }

            // --- Validate all offerings have required fields ---
            foreach ($item['offerings'] as $idx => $offering) {
                if (
                    empty($offering['beneficiary_name']) ||
                    empty($offering['janma_nakshatra']) ||
                    empty($offering['offering_date'])
                ) {
                    return redirect()->to(site_url('booking/cart'))
                        ->with('error', 'Please fill in all offering details (name, nakshatra, date).');
                }
            }
        }

        $userId = session()->get('user_id');

        // --- Calculate total ---
        $total = 0.0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $bookingModel         = new BookingModel();
        $bookingItemModel     = new BookingItemModel();
        $offeringModel        = new BookingItemOfferingModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // --- Check slot availability for each item before inserting ---
            foreach ($cart as $item) {
                $available = $bookingItemModel->checkSlotAvailability(
                    (int) $item['vazhipad_id'],
                    $item['booking_date']
                );

                if (! $available) {
                    $db->transRollback();
                    return redirect()->to(site_url('booking/cart'))
                        ->with('error', 'Sorry, no slots available for "' . esc($item['vazhipad_name']) . '" on ' . esc($item['booking_date']) . '. Please choose a different date.');
                }
            }

            // --- Create bookings record ---
            $reference = $bookingModel->generateReference();

            // Use the earliest booking_date from cart items as the booking's date
            $bookingDates = array_column(array_values($cart), 'booking_date');
            sort($bookingDates);
            $primaryDate = $bookingDates[0];

            $bookingId = $bookingModel->insert([
                'reference'    => $reference,
                'user_id'      => $userId,
                'total_amount' => $total,
                'status'       => 'pending',
                'booking_date' => $primaryDate,
            ]);

            if (! $bookingId) {
                throw new \RuntimeException('Failed to create booking record.');
            }

            // --- Create booking_items and their offerings ---
            foreach ($cart as $item) {
                $bookingItemId = $bookingItemModel->insert([
                    'booking_id' => $bookingId,
                    'vazhipad_id' => (int) $item['vazhipad_id'],
                    'quantity'   => (int) $item['quantity'],
                    'unit_price' => (float) $item['price'],
                    'time_slot'  => $item['timing'] ?? null,
                    'item_date'  => $item['booking_date'],
                ]);

                if (! $bookingItemId) {
                    throw new \RuntimeException('Failed to create booking item record.');
                }

                if (! empty($item['offerings'])) {
                    $offeringModel->createOfferings((int) $bookingItemId, $item['offerings']);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            // --- Send notification ---
            try {
                $notificationService = new NotificationService();
                $notificationService->send(
                    (int) $userId,
                    'booking_confirmed',
                    'Booking Confirmed',
                    'Your booking ' . $reference . ' has been received and is pending approval.',
                    site_url('my-bookings/' . $bookingId)
                );
            } catch (\Throwable $e) {
                log_message('error', 'BookingController::confirm() notification error: ' . $e->getMessage());
            }

            // --- Clear cart ---
            session()->remove('cart');

            return redirect()->to(site_url('booking/success/' . $reference))
                ->with('success', 'Your booking has been placed successfully!');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'BookingController::confirm() error: ' . $e->getMessage());
            return redirect()->to(site_url('booking/cart'))
                ->with('error', 'An error occurred while placing your booking. Please try again.');
        }
    }

    // -------------------------------------------------------------------------
    // Success page
    // -------------------------------------------------------------------------

    /**
     * POST /booking/confirm-direct
     *
     * Handles the new vazhipad booking page submission.
     * Receives JSON booking_data from the summary table.
     * Each item: {devoteeId, devoteeName, date, vazhipads:[{id,name,price}], persons:[{name,star,starEn,email,phone}]}
     */
    public function confirmDirect(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url', 'temple']);

        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to(site_url('login'))->with('error', 'Please log in to make a booking.');
        }

        $rawData = $this->request->getPost('booking_data');
        if (!$rawData) {
            return redirect()->to(site_url('vazhipads'))->with('error', 'No booking data received.');
        }

        $items = json_decode($rawData, true);
        if (!is_array($items) || empty($items)) {
            return redirect()->to(site_url('vazhipads'))->with('error', 'Invalid booking data.');
        }

        $bookingModel     = new BookingModel();
        $bookingItemModel = new BookingItemModel();
        $offeringModel    = new BookingItemOfferingModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Calculate total
            $total = 0.0;
            foreach ($items as $item) {
                $itemVazhipadTotal = array_sum(array_column($item['vazhipads'], 'price'));
                $total += $itemVazhipadTotal * count($item['persons']);
            }

            // Use the first item's date as the primary booking date
            $primaryDate = $items[0]['date'] ?? date('Y-m-d');

            $reference = $bookingModel->generateReference();

            $bookingId = $bookingModel->insert([
                'reference'    => $reference,
                'user_id'      => $userId,
                'total_amount' => $total,
                'status'       => 'pending',
                'booking_date' => $primaryDate,
            ]);

            if (!$bookingId) {
                throw new \RuntimeException('Failed to create booking record.');
            }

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

                    if (!$bookingItemId) {
                        throw new \RuntimeException('Failed to create booking item.');
                    }

                    // Each person becomes an offering row for this vazhipad
                    $offeringRows = [];
                    foreach ($item['persons'] as $person) {
                        if (empty($person['name'])) continue;
                        $offeringRows[] = [
                            'beneficiary_name' => $person['name'],
                            'janma_nakshatra'  => $person['star'] ?? '',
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

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            // Notify user
            try {
                $notificationService = new NotificationService();
                $notificationService->send(
                    (int) $userId,
                    'booking_confirmed',
                    'Booking Confirmed',
                    'Your booking ' . $reference . ' has been received and is pending approval.',
                    site_url('my-bookings')
                );
            } catch (\Throwable $e) {
                log_message('error', 'BookingController::confirmDirect() notification error: ' . $e->getMessage());
            }

            return redirect()->to(site_url('booking/success/' . $reference))
                ->with('success', 'Your booking has been placed successfully!');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'BookingController::confirmDirect() error: ' . $e->getMessage());
            return redirect()->to(site_url('vazhipads'))
                ->with('error', 'An error occurred while placing your booking. Please try again.');
        }
    }

    /**
     * GET /booking/success/{ref}
     */
    public function success(string $ref): string
    {
        helper(['url', 'temple']);

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->where('reference', $ref)->first();

        $data = [
            'pageTitle' => 'Booking Confirmed',
            'booking'   => $booking,
            'ref'       => esc($ref),
        ];

        return view('public/booking/success', $data);
    }

    // -------------------------------------------------------------------------
    // User booking history
    // -------------------------------------------------------------------------

    /**
     * GET /my-bookings
     *
     * Display the authenticated devotee's booking history.
     */
    public function myBookings(): string
    {
        helper(['url', 'temple']);

        $userId       = session()->get('user_id');
        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getByUser((int) $userId);

        $data = [
            'pageTitle' => 'My Bookings',
            'bookings'  => $bookings,
        ];

        return view('user/bookings', $data);
    }

    /**
     * GET /my-bookings/{id}
     *
     * Display a single booking with all items and offerings.
     */
    public function bookingDetail(int $id): \CodeIgniter\HTTP\RedirectResponse|string
    {
        helper(['url', 'temple']);

        $userId       = session()->get('user_id');
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($id);

        if (! $booking || (int) $booking['user_id'] !== (int) $userId) {
            return redirect()->to(site_url('my-bookings'))->with('error', 'Booking not found.');
        }

        $bookingItemModel = new BookingItemModel();
        $items            = $bookingItemModel->getWithOfferings($id);

        $data = [
            'pageTitle' => 'Booking #' . esc($booking['reference']),
            'booking'   => $booking,
            'items'     => $items,
        ];

        return view('user/booking_detail', $data);
    }

    /**
     * GET /my-bookings/{id}/receipt
     *
     * Generate and stream a PDF receipt for the given booking.
     */
    public function downloadReceipt(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        helper(['url', 'temple']);

        $userId       = session()->get('user_id');
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($id);

        if (! $booking || (int) $booking['user_id'] !== (int) $userId) {
            return redirect()->to(site_url('my-bookings'))->with('error', 'Booking not found.');
        }

        try {
            $pdfService = new PdfService();
            $pdf        = $pdfService->generateReceipt($id);

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="receipt-' . esc($booking['reference']) . '.pdf"')
                ->setBody($pdf);
        } catch (\Throwable $e) {
            log_message('error', 'BookingController::downloadReceipt() error: ' . $e->getMessage());
            return redirect()->to(site_url('my-bookings/' . $id))->with('error', 'Could not generate receipt. Please try again.');
        }
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Build an HTML row for a single offering entry (used in addOffering AJAX response).
     */
    private function buildOfferingRowHtml(
        string $cartKey,
        int $offeringIndex,
        array $offering,
        array $nakshatras
    ): string {
        $beneficiaryName = esc($offering['beneficiary_name']);
        $janmaNakshatra  = esc($offering['janma_nakshatra']);
        $nakshatraEn     = esc($offering['nakshatra_en']);
        $offeringDate    = esc($offering['offering_date']);
        $cartKeyEsc      = esc($cartKey);

        // Build nakshatra <select> options
        $options = '<option value="">-- Select Nakshatra --</option>';
        foreach ($nakshatras as $n) {
            $selected = ($n['ml'] === $offering['janma_nakshatra']) ? ' selected' : '';
            $options .= '<option value="' . esc($n['ml']) . '" data-en="' . esc($n['en']) . '"' . $selected . '>'
                . esc($n['ml']) . ' (' . esc($n['en']) . ')</option>';
        }

        return <<<HTML
<tr class="offering-row" data-cart-key="{$cartKeyEsc}" data-offering-index="{$offeringIndex}">
    <td>
        <input type="text" class="form-control form-control-sm offering-beneficiary"
               name="offerings[{$cartKeyEsc}][{$offeringIndex}][beneficiary_name]"
               value="{$beneficiaryName}" placeholder="Beneficiary Name" required>
    </td>
    <td>
        <select class="form-select form-select-sm offering-nakshatra" style="font-family: 'Noto Sans Malayalam', sans-serif;"
                name="offerings[{$cartKeyEsc}][{$offeringIndex}][janma_nakshatra]" required>
            {$options}
        </select>
        <input type="hidden" class="offering-nakshatra-en"
               name="offerings[{$cartKeyEsc}][{$offeringIndex}][nakshatra_en]"
               value="{$nakshatraEn}">
    </td>
    <td>
        <input type="date" class="form-control form-control-sm offering-date"
               name="offerings[{$cartKeyEsc}][{$offeringIndex}][offering_date]"
               value="{$offeringDate}" required>
    </td>
    <td class="text-center">
        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-offering"
                data-cart-key="{$cartKeyEsc}" data-offering-index="{$offeringIndex}"
                title="Remove offering">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
HTML;
    }
}
