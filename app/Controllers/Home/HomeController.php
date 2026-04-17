<?php

namespace App\Controllers\Home;

use App\Controllers\BaseController;
use App\Models\VazhipadModel;
use App\Models\GalleryModel;
use App\Services\EmailService;

/**
 * HomeController
 *
 * Handles all public-facing pages: homepage, about, events, contact, and newsletter.
 */
class HomeController extends BaseController
{
    /**
     * Homepage — loads featured vazhipads, gallery preview, and contact settings.
     */
    public function index(): string
    {
        helper(['temple', 'url', 'form']);

        $vazhipadModel = new VazhipadModel();
        $galleryModel  = new GalleryModel();

        $featuredVazhipads = array_slice($vazhipadModel->getAvailable(), 0, 6);
        $galleryPreview    = $galleryModel->getRecent(8);

        $data = [
            'pageTitle'         => temple_setting('meta_title', 'Puthiyidathu Maha Ganapathi Kshethram'),
            'metaDescription'   => temple_setting('meta_description', 'Book vazhipads, donate, and stay connected with the temple.'),
            'featuredVazhipads' => $featuredVazhipads,
            'galleryPreview'    => $galleryPreview,
        ];

        return view('public/home/index', $data);
    }

    /**
     * About page.
     */
    public function about(): string
    {
        helper(['temple', 'url']);

        $data = [
            'pageTitle' => 'About Us — ' . temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram'),
        ];

        return view('public/pages/about', $data);
    }

    /**
     * Events listing page — placeholder empty array until events module is built.
     */
    public function events(): string
    {
        helper(['temple', 'url']);

        $data = [
            'pageTitle' => 'Events — ' . temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram'),
            'events'    => [],
        ];

        return view('public/pages/events', $data);
    }

    /**
     * Contact form page.
     */
    public function contact(): string
    {
        helper(['temple', 'url', 'form']);

        $data = [
            'pageTitle' => 'Contact Us — ' . temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram'),
        ];

        return view('public/contact/index', $data);
    }

    /**
     * Contact form POST handler.
     * Validates input, stores message in DB, and emails the admin.
     */
    public function contactPost()
    {
        helper(['temple', 'url', 'form']);

        $rules = [
            'name'    => 'required|min_length[2]|max_length[150]',
            'email'   => 'required|valid_email|max_length[191]',
            'message' => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name    = $this->request->getPost('name');
        $email   = $this->request->getPost('email');
        $phone   = $this->request->getPost('phone');
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');

        // Store in contact_messages table.
        $db = \Config\Database::connect();
        $db->table('contact_messages')->insert([
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone ?? '',
            'subject'    => $subject ?? '',
            'message'    => $message,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Send email notification to admin.
        $adminEmail = temple_setting('admin_email', '');
        if (! empty($adminEmail)) {
            $emailService = new EmailService();
            $body = '<h3>New Contact Message</h3>'
                . '<p><strong>Name:</strong> ' . esc($name) . '</p>'
                . '<p><strong>Email:</strong> ' . esc($email) . '</p>'
                . '<p><strong>Phone:</strong> ' . esc($phone ?? '') . '</p>'
                . '<p><strong>Subject:</strong> ' . esc($subject ?? '') . '</p>'
                . '<p><strong>Message:</strong><br>' . nl2br(esc($message)) . '</p>';

            $emailService->sendMail(
                $adminEmail,
                'New Contact Message from ' . $name,
                $body
            );
        }

        return redirect()->to(site_url('contact'))
            ->with('success', 'Your message has been sent. We will get back to you soon!');
    }

    /**
     * Newsletter subscription — POST only, returns JSON.
     */
    public function newsletter()
    {
        helper(['temple', 'url']);

        if ($this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Method not allowed.']);
        }

        $rules = [
            'email' => 'required|valid_email|max_length[191]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please enter a valid email address.',
            ]);
        }

        $email = $this->request->getPost('email');

        $db = \Config\Database::connect();

        // Check for duplicate before inserting.
        $existing = $db->table('newsletter_subscribers')
            ->where('email', $email)
            ->countAllResults();

        if ($existing === 0) {
            $db->table('newsletter_subscribers')->insert([
                'email'      => $email,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Subscribed successfully!',
        ]);
    }
}
