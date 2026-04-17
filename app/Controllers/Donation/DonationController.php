<?php

namespace App\Controllers\Donation;

use App\Controllers\BaseController;
use App\Models\DonationModel;
use App\Services\NotificationService;

/**
 * DonationController
 *
 * Handles the public donation flow:
 *   - Display donation form
 *   - Store donation record (AJAX)
 *   - Handle payment gateway callback
 *   - Display donation success page
 */
class DonationController extends BaseController
{
    /**
     * GET /donate
     *
     * Display the public donation form.
     */
    public function index(): string
    {
        helper(['url', 'form', 'temple']);

        $data = [
            'pageTitle'       => 'Make a Donation',
            'metaDescription' => 'Support Puthiyidathu Maha Ganapathi Kshethram with your generous donation.',
        ];

        return view('public/donation/index', $data);
    }

    /**
     * POST /donate
     *
     * Validate and store a new donation record with 'pending' status.
     * Returns JSON: { success: true, reference: 'DN...', message: '...' }
     */
    public function store(): \CodeIgniter\HTTP\ResponseInterface
    {
        helper(['url', 'temple']);

        $rules = [
            'donor_name'  => 'required|min_length[2]|max_length[150]',
            'donor_email' => 'permit_empty|valid_email|max_length[191]',
            'amount'      => 'required|numeric|greater_than[0]',
            'purpose'     => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $donationModel = new DonationModel();
        $reference     = $donationModel->generateReference();

        $userId = session()->get('user_id');

        $donationId = $donationModel->insert([
            'reference'   => $reference,
            'user_id'     => $userId ?: null,
            'donor_name'  => $this->request->getPost('donor_name'),
            'donor_email' => $this->request->getPost('donor_email') ?: null,
            'donor_phone' => $this->request->getPost('donor_phone') ?: null,
            'amount'      => (float) $this->request->getPost('amount'),
            'purpose'     => $this->request->getPost('purpose') ?: null,
            'status'      => 'pending',
        ]);

        if (! $donationId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Could not record your donation. Please try again.',
            ]);
        }

        return $this->response->setJSON([
            'success'   => true,
            'reference' => $reference,
            'message'   => 'Donation recorded! Thank you for your generosity.',
        ]);
    }

    /**
     * POST /donate/callback
     *
     * Handle payment gateway webhook / callback.
     * Stub: verifies that 'transaction_id' and 'status' are present in POST data.
     * Updates donation status to 'completed' or 'failed'.
     * Triggers NotificationService if the donation belongs to a registered user.
     */
    public function paymentCallback(): \CodeIgniter\HTTP\ResponseInterface
    {
        helper(['url', 'temple']);

        $transactionId = $this->request->getPost('transaction_id');
        $status        = $this->request->getPost('status');
        $reference     = $this->request->getPost('reference');

        // Stub gateway signature verification — require transaction_id and status
        if (empty($transactionId) || empty($status)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Invalid callback payload: missing transaction_id or status.',
            ]);
        }

        $donationModel = new DonationModel();
        $donation      = $donationModel->where('reference', $reference)->first();

        if (! $donation) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Donation record not found.',
            ]);
        }

        $newStatus = ($status === 'success') ? 'completed' : 'failed';

        $donationModel->updateStatus((int) $donation['id'], $newStatus, $transactionId);

        // Notify the user if the donation is linked to a registered account
        if (! empty($donation['user_id']) && $newStatus === 'completed') {
            try {
                $notificationService = new NotificationService();
                $notificationService->send(
                    (int) $donation['user_id'],
                    'donation_completed',
                    'Donation Received',
                    'Your donation of ' . format_price($donation['amount']) . ' (Ref: ' . $donation['reference'] . ') has been received. Thank you!',
                    site_url('donate/success/' . $donation['reference'])
                );
            } catch (\Throwable $e) {
                log_message('error', 'DonationController::paymentCallback() notification error: ' . $e->getMessage());
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'status'  => $newStatus,
            'message' => 'Donation status updated to ' . $newStatus . '.',
        ]);
    }

    /**
     * GET /donate/success/{ref}
     *
     * Display the donation success / thank-you page.
     */
    public function success(string $ref): string
    {
        helper(['url', 'temple']);

        $donationModel = new DonationModel();
        $donation      = $donationModel->where('reference', $ref)->first();

        $data = [
            'pageTitle' => 'Thank You for Your Donation',
            'donation'  => $donation,
            'ref'       => esc($ref),
        ];

        return view('public/donation/success', $data);
    }
}
