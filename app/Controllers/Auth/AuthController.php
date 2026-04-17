<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SettingModel;
use App\Services\EmailService;

/**
 * AuthController
 *
 * Handles all authentication flows:
 *  - Login / Logout
 *  - Registration with password strength validation
 *  - Forgot password / Reset password via token
 *  - OTP-based account activation (when otp_enabled setting = '1')
 */
class AuthController extends BaseController
{
    protected UserModel    $userModel;
    protected EmailService $emailService;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        helper(['url', 'form', 'temple']);

        $this->userModel    = new UserModel();
        $this->emailService = new EmailService();
    }

    // -------------------------------------------------------------------------
    // index — redirect to login
    // -------------------------------------------------------------------------

    /**
     * GET /
     * Redirect root auth requests to the login page.
     */
    public function index()
    {
        return redirect()->to('/login');
    }

    // -------------------------------------------------------------------------
    // Login
    // -------------------------------------------------------------------------

    /**
     * GET /login
     * Show the login form.
     */
    public function login()
    {
        // Already logged in — send to appropriate dashboard.
        if (session()->get('user_id')) {
            return $this->redirectToDashboard(session()->get('role'));
        }

        return view('auth/login');
    }

    /**
     * POST /login
     * Validate credentials, set session, redirect to dashboard.
     */
    public function loginPost()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email);

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        // Check account is active.
        if (! $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Your account is inactive. Please contact support.');
        }

        // Verify password.
        if (! password_verify($password, $user['password_hash'])) {
            // Task 6.8 — increment failed attempt counter.
            $this->userModel->incrementFailedAttempts((int) $user['id']);

            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        // Successful login — reset failed attempts and record login time.
        $this->userModel->resetFailedAttempts((int) $user['id']);

        // Determine role name from role_id.
        $roleModel = new \App\Models\RoleModel();
        $role      = $roleModel->find($user['role_id']);
        $roleName  = $role ? $role['name'] : 'devotee';

        // Set session.
        session()->set([
            'user_id' => $user['id'],
            'role'    => $roleName,
            'name'    => $user['name'],
            'email'   => $user['email'],
        ]);

        return $this->redirectToDashboard($roleName);
    }

    // -------------------------------------------------------------------------
    // Register
    // -------------------------------------------------------------------------

    /**
     * GET /register
     * Show the registration form.
     */
    public function register()
    {
        if (session()->get('user_id')) {
            return $this->redirectToDashboard(session()->get('role'));
        }

        return view('auth/register');
    }

    /**
     * POST /register
     * Validate input, hash password, create user, redirect to login.
     *
     * Tasks 6.6 & 6.7 — password strength rules and bcrypt hashing.
     */
    public function registerPost()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[150]',
            'email'            => 'required|valid_email|max_length[191]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[20]',
            'password'         => [
                'rules'  => 'required|min_length[8]|regex_match[/[A-Z]/]|regex_match[/[a-z]/]|regex_match[/[0-9]/]',
                'errors' => [
                    'min_length'   => 'Password must be at least 8 characters.',
                    'regex_match'  => 'Password must contain at least one uppercase letter, one lowercase letter, and one digit.',
                ],
            ],
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name     = $this->request->getPost('name');
        $email    = $this->request->getPost('email');
        $phone    = $this->request->getPost('phone');
        $password = $this->request->getPost('password');

        // Task 6.7 — bcrypt hash.
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Determine whether OTP activation is required.
        $settingModel = new SettingModel();
        $otpEnabled   = $settingModel->get('otp_enabled');
        $isActive     = ($otpEnabled === '1') ? 0 : 1;

        $userData = [
            'role_id'       => 3, // devotee
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone ?: null,
            'password_hash' => $passwordHash,
            'is_active'     => $isActive,
        ];

        // Generate OTP if required.
        if ($otpEnabled === '1') {
            $otpCode              = (string) random_int(100000, 999999);
            $userData['otp_code']        = $otpCode;
            $userData['otp_expires_at']  = date('Y-m-d H:i:s', time() + 600); // 10 minutes
        }

        $userId = $this->userModel->createUser($userData);

        // Send OTP email if enabled.
        if ($otpEnabled === '1' && isset($otpCode)) {
            $subject = 'Your OTP Code — Puthiyidathu Maha Ganapathi Kshethram';
            $body    = '<p>Dear ' . esc($name) . ',</p>'
                . '<p>Your OTP code is: <strong>' . esc($otpCode) . '</strong></p>'
                . '<p>This code expires in 10 minutes.</p>';

            $this->emailService->sendMail($email, $subject, $body);

            session()->set('otp_user_id', $userId);

            return redirect()->to('/verify-otp')->with('success', 'Registration successful. Please verify your OTP.');
        }

        return redirect()->to('/login')->with('success', 'Registration successful. Please log in.');
    }

    // -------------------------------------------------------------------------
    // Logout
    // -------------------------------------------------------------------------

    /**
     * GET /logout
     * Destroy session and redirect to home.
     */
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'You have been logged out.');
    }

    // -------------------------------------------------------------------------
    // Forgot Password
    // -------------------------------------------------------------------------

    /**
     * GET /forgot-password
     * Show the forgot password form.
     */
    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    /**
     * POST /forgot-password
     * Generate reset token, store in DB, send email.
     *
     * Task 6.9 — 64-char hex token via bin2hex(random_bytes(32)).
     */
    public function forgotPasswordPost()
    {
        $rules = [
            'email' => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $user  = $this->userModel->findByEmail($email);

        // Always show success to prevent email enumeration.
        if (! $user) {
            return redirect()->back()->with('success', 'If that email is registered, a reset link has been sent.');
        }

        // Task 6.9 — generate 64-char hex token.
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        $this->userModel->update($user['id'], [
            'reset_token'            => $token,
            'reset_token_expires_at' => $expires,
        ]);

        // Build reset URL.
        $resetUrl = base_url('/reset-password/' . $token);

        $subject = 'Password Reset — Puthiyidathu Maha Ganapathi Kshethram';
        $body    = '<p>Dear ' . esc($user['name']) . ',</p>'
            . '<p>Click the link below to reset your password. This link expires in 1 hour.</p>'
            . '<p><a href="' . $resetUrl . '">' . $resetUrl . '</a></p>'
            . '<p>If you did not request a password reset, please ignore this email.</p>';

        $this->emailService->sendMail($email, $subject, $body);

        return redirect()->back()->with('success', 'If that email is registered, a reset link has been sent.');
    }

    // -------------------------------------------------------------------------
    // Reset Password
    // -------------------------------------------------------------------------

    /**
     * GET /reset-password/{token}
     * Validate token and show the reset password form.
     */
    public function resetPassword(string $token)
    {
        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_token_expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'This reset link is invalid or has expired.');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    /**
     * POST /reset-password
     * Validate token, validate new password, update hash, clear token.
     */
    public function resetPasswordPost()
    {
        $rules = [
            'token'            => 'required',
            'password'         => [
                'rules'  => 'required|min_length[8]|regex_match[/[A-Z]/]|regex_match[/[a-z]/]|regex_match[/[0-9]/]',
                'errors' => [
                    'min_length'  => 'Password must be at least 8 characters.',
                    'regex_match' => 'Password must contain at least one uppercase letter, one lowercase letter, and one digit.',
                ],
            ],
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $token    = $this->request->getPost('token');
        $password = $this->request->getPost('password');

        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_token_expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'This reset link is invalid or has expired.');
        }

        // Task 6.7 — bcrypt hash; Task 6.9 — clear token via updatePassword().
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->userModel->updatePassword((int) $user['id'], $hash);

        return redirect()->to('/login')->with('success', 'Your password has been reset. Please log in.');
    }

    // -------------------------------------------------------------------------
    // OTP Verification
    // -------------------------------------------------------------------------

    /**
     * GET /verify-otp  — show OTP form.
     * POST /verify-otp — verify OTP, activate account.
     *
     * Task 6.10 — only activate if otp_enabled setting = '1'.
     */
    public function verifyOtp()
    {
        $settingModel = new SettingModel();
        $otpEnabled   = $settingModel->get('otp_enabled');

        // If OTP is not enabled, skip verification entirely.
        if ($otpEnabled !== '1') {
            return redirect()->to('/login')->with('info', 'OTP verification is not required.');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'otp_code' => 'required|min_length[6]|max_length[6]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $otpCode = $this->request->getPost('otp_code');
            $userId  = session()->get('otp_user_id');

            if (! $userId) {
                return redirect()->to('/register')->with('error', 'Session expired. Please register again.');
            }

            $user = $this->userModel->find($userId);

            if (! $user) {
                return redirect()->to('/register')->with('error', 'User not found. Please register again.');
            }

            // Task 6.10 — check otp_code matches and otp_expires_at > now.
            if (
                $user['otp_code'] !== $otpCode
                || strtotime($user['otp_expires_at']) < time()
            ) {
                return redirect()->back()->with('error', 'Invalid or expired OTP. Please try again.');
            }

            // Activate account and clear OTP fields.
            $this->userModel->update($userId, [
                'is_active'       => 1,
                'otp_code'        => null,
                'otp_expires_at'  => null,
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);

            session()->remove('otp_user_id');

            return redirect()->to('/login')->with('success', 'Account verified successfully. Please log in.');
        }

        // GET — show OTP form.
        return view('auth/verify_otp');
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Redirect to the appropriate dashboard based on role.
     */
    private function redirectToDashboard(string $role)
    {
        return match ($role) {
            'super_admin'   => redirect()->to('/admin'),
            'temple_admin'  => redirect()->to('/temple-admin'),
            default         => redirect()->to('/dashboard'),
        };
    }
}
