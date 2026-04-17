<?php

namespace App\Services;

use App\Models\NotificationModel;
use App\Models\UserModel;

/**
 * NotificationService
 *
 * Centralises the delivery of in-app, email, and SMS notifications.
 * Failures in any delivery channel are caught and logged so they never
 * interrupt the main application flow.
 */
class NotificationService
{
    /**
     * Send a notification to a user via all enabled channels.
     *
     * Always creates an in-app DB notification. Additionally sends an email
     * and/or SMS if the corresponding site settings are enabled.
     *
     * @param int    $userId  The recipient user ID.
     * @param string $type    Notification type identifier (e.g. 'booking_confirmed').
     * @param string $title   Short notification title.
     * @param string $message Full notification body.
     * @param string $link    Optional URL the notification links to.
     */
    public function send(int $userId, string $type, string $title, string $message, string $link = ''): void
    {
        try {
            // --- In-app notification (always created) ---
            $notificationModel = new NotificationModel();
            $notificationModel->createNotification($userId, $type, $title, $message, $link);

            // --- Resolve user details once (used by email and SMS) ---
            $userModel = new UserModel();
            $user      = $userModel->find($userId);

            if ($user === null) {
                log_message('warning', "NotificationService: user {$userId} not found; skipping email/SMS.");

                return;
            }

            // --- Email notification ---
            if (temple_setting('email_notifications', '0') === '1') {
                try {
                    if (! empty($user['email'])) {
                        $emailService = new EmailService();
                        $emailService->sendMail($user['email'], $title, $message);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'NotificationService email error: ' . $e->getMessage());
                }
            }

            // --- SMS notification ---
            if (temple_setting('sms_notifications', '0') === '1') {
                try {
                    if (! empty($user['phone'])) {
                        $smsService = new SmsService();
                        $smsService->sendSms($user['phone'], $message);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'NotificationService SMS error: ' . $e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            // Notification failures must never break the main request flow.
            log_message('error', 'NotificationService::send() failed: ' . $e->getMessage());
        }
    }
}
