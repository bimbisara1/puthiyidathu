<?php

namespace App\Controllers\Notification;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

/**
 * NotificationController
 *
 * Handles the in-app notification panel for authenticated devotees:
 *   - Listing all notifications
 *   - Marking a single notification as read
 *   - Marking all notifications as read
 *   - Returning the unread count as JSON (for AJAX badge updates)
 */
class NotificationController extends BaseController
{
    /**
     * GET /notifications
     *
     * Display the notification panel for the authenticated user.
     */
    public function index(): string
    {
        helper(['url', 'temple']);

        $userId            = (int) session()->get('user_id');
        $notificationModel = new NotificationModel();

        $notifications = $notificationModel->getByUser($userId);
        $unreadCount   = $notificationModel->getUnreadCount($userId);

        $data = [
            'pageTitle'     => 'Notifications',
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
        ];

        return view('user/notifications', $data);
    }

    /**
     * POST /notifications/{id}/read
     *
     * Mark a single notification as read, scoped to the authenticated user.
     */
    public function markRead(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url']);

        $userId            = (int) session()->get('user_id');
        $notificationModel = new NotificationModel();

        $notificationModel->markRead($id, $userId);

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    /**
     * POST /notifications/read-all
     *
     * Mark all notifications for the authenticated user as read.
     */
    public function markAllRead(): \CodeIgniter\HTTP\RedirectResponse
    {
        helper(['url']);

        $userId            = (int) session()->get('user_id');
        $notificationModel = new NotificationModel();

        $notificationModel->markAllRead($userId);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    /**
     * GET /notifications/count
     *
     * Return the unread notification count as JSON.
     * Used by AJAX calls to update the navbar badge.
     */
    public function unreadCount(): \CodeIgniter\HTTP\ResponseInterface
    {
        $userId            = (int) session()->get('user_id');
        $notificationModel = new NotificationModel();

        $count = $notificationModel->getUnreadCount($userId);

        return $this->response->setJSON(['count' => $count]);
    }
}
