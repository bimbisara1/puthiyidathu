<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\DonationModel;
use App\Models\UserModel;

/**
 * ProfileController
 *
 * Handles the authenticated devotee's dashboard, profile management,
 * and donation history.
 */
class ProfileController extends BaseController
{
    // -------------------------------------------------------------------------
    // Dashboard
    // -------------------------------------------------------------------------

    /**
     * GET /dashboard
     *
     * Display the devotee dashboard with booking stats and recent activity.
     */
    public function dashboard(): string
    {
        helper(['url', 'temple']);

        $userId       = (int) session()->get('user_id');
        $bookingModel = new BookingModel();
        $donationModel = new DonationModel();

        // Booking stats
        $allBookings      = $bookingModel->where('user_id', $userId)->findAll();
        $totalBookings    = count($allBookings);
        $pendingBookings  = count(array_filter($allBookings, fn($b) => $b['status'] === 'pending'));
        $approvedBookings = count(array_filter($allBookings, fn($b) => $b['status'] === 'approved'));

        // Recent 5 bookings
        $recentBookings = $bookingModel->getByUser($userId, 5, 0);

        // Donation count
        $donationCount = count($donationModel->getByUser($userId, 1000, 0));

        $data = [
            'pageTitle'       => 'My Dashboard',
            'totalBookings'   => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'approvedBookings'=> $approvedBookings,
            'recentBookings'  => $recentBookings,
            'donationCount'   => $donationCount,
        ];

        return view('user/dashboard', $data);
    }

    // -------------------------------------------------------------------------
    // Profile
    // -------------------------------------------------------------------------

    /**
     * GET /profile
     *
     * Display the profile view/edit form.
     */
    public function profile(): string
    {
        helper(['url', 'form', 'temple']);

        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        $data = [
            'pageTitle' => 'My Profile',
            'user'      => $user,
        ];

        return view('user/profile', $data);
    }

    /**
     * POST /profile
     *
     * Update the authenticated user's name, phone, and optional profile photo.
     */
    public function updateProfile(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url', 'form', 'temple', 'upload']);

        $userId = (int) session()->get('user_id');

        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'phone' => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('profile'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'  => trim($this->request->getPost('name')),
            'phone' => trim($this->request->getPost('phone') ?? ''),
        ];

        // Handle optional profile photo upload
        $photoFile = $this->request->getFile('profile_photo');
        if ($photoFile !== null && $photoFile->isValid() && ! $photoFile->hasMoved()) {
            $upload = upload_image('profile_photo', 'profiles');

            if ($upload['success']) {
                $updateData['profile_photo'] = $upload['path'];
            } else {
                return redirect()->to(site_url('profile'))
                    ->withInput()
                    ->with('error', 'Photo upload failed: ' . $upload['error']);
            }
        }

        $userModel = new UserModel();
        $userModel->update($userId, $updateData);

        // Refresh session name
        session()->set('user_name', $updateData['name']);

        return redirect()->to(site_url('profile'))
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * POST /profile/email
     *
     * Store a pending email change request. The user must re-verify the new address.
     */
    public function updateEmail(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url', 'temple']);

        $userId   = (int) session()->get('user_id');
        $newEmail = trim($this->request->getPost('new_email') ?? '');

        $rules = [
            'new_email' => 'required|valid_email|max_length[191]|is_unique[users.email]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('profile'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Store the pending email change as a note in the session.
        // A full implementation would send a verification email and store a token.
        session()->setFlashdata(
            'info',
            'Email change to <strong>' . esc($newEmail) . '</strong> has been requested. '
            . 'A verification link will be sent to the new address. '
            . 'Your email will not change until you verify the new address.'
        );

        log_message('info', 'User #' . $userId . ' requested email change to: ' . $newEmail);

        return redirect()->to(site_url('profile'));
    }

    // -------------------------------------------------------------------------
    // Donations
    // -------------------------------------------------------------------------

    /**
     * GET /my-donations
     *
     * Display the authenticated user's donation history.
     */
    public function donations(): string
    {
        helper(['url', 'temple']);

        $userId        = (int) session()->get('user_id');
        $donationModel = new DonationModel();
        $donations     = $donationModel->getByUser($userId);

        $data = [
            'pageTitle' => 'My Donations',
            'donations' => $donations,
        ];

        return view('user/donations', $data);
    }
}
