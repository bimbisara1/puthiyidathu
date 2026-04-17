<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;

/**
 * ContentAdminController
 *
 * Manages site content: sliders, testimonials, and events/news.
 * Uses a generic content_items table approach.
 *
 * TODO: Implement full DB-backed CRUD once content_items migration is run.
 */
class ContentAdminController extends BaseController
{
    /**
     * Manage homepage sliders.
     */
    public function sliders()
    {
        $db = \Config\Database::connect();
        $sliders = [];

        // Check if content_items table exists before querying
        if ($db->tableExists('content_items')) {
            $sliders = $db->table('content_items')
                ->where('type', 'slider')
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('admin/super/content/sliders', [
            'pageTitle' => 'Manage Sliders',
            'sliders'   => $sliders,
        ]);
    }

    /**
     * Store a new slider.
     */
    public function storeSlider()
    {
        $rules = [
            'title'    => 'required|max_length[150]',
            'subtitle' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        // Handle image upload
        $imagePath = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/content', $newName);
            $imagePath = 'content/' . $newName;
        }

        $db->table('content_items')->insert([
            'type'        => 'slider',
            'title'       => $this->request->getPost('title'),
            'subtitle'    => $this->request->getPost('subtitle'),
            'image'       => $imagePath,
            'link'        => $this->request->getPost('link'),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'   => 1,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/content/sliders'))
            ->with('success', 'Slider added successfully.');
    }

    /**
     * Delete a slider.
     */
    public function deleteSlider(int $id)
    {
        $db = \Config\Database::connect();
        $db->table('content_items')->where('id', $id)->where('type', 'slider')->delete();

        return redirect()->to(site_url('admin/content/sliders'))
            ->with('success', 'Slider deleted.');
    }

    /**
     * Manage testimonials.
     */
    public function testimonials()
    {
        $db = \Config\Database::connect();
        $testimonials = [];

        if ($db->tableExists('content_items')) {
            $testimonials = $db->table('content_items')
                ->where('type', 'testimonial')
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('admin/super/content/testimonials', [
            'pageTitle'    => 'Manage Testimonials',
            'testimonials' => $testimonials,
        ]);
    }

    /**
     * Store a new testimonial.
     */
    public function storeTestimonial()
    {
        $rules = [
            'title'   => 'required|max_length[150]',
            'content' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->table('content_items')->insert([
            'type'       => 'testimonial',
            'title'      => $this->request->getPost('title'),
            'content'    => $this->request->getPost('content'),
            'subtitle'   => $this->request->getPost('subtitle'),
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/content/testimonials'))
            ->with('success', 'Testimonial added successfully.');
    }

    /**
     * Delete a testimonial.
     */
    public function deleteTestimonial(int $id)
    {
        $db = \Config\Database::connect();
        $db->table('content_items')->where('id', $id)->where('type', 'testimonial')->delete();

        return redirect()->to(site_url('admin/content/testimonials'))
            ->with('success', 'Testimonial deleted.');
    }

    /**
     * Manage events/news.
     */
    public function events()
    {
        $db = \Config\Database::connect();
        $events = [];

        if ($db->tableExists('content_items')) {
            $events = $db->table('content_items')
                ->where('type', 'event')
                ->orderBy('event_date', 'DESC')
                ->get()
                ->getResultArray();
        }

        return view('admin/super/content/events', [
            'pageTitle' => 'Manage Events & News',
            'events'    => $events,
        ]);
    }

    /**
     * Store a new event.
     */
    public function storeEvent()
    {
        $rules = [
            'title'      => 'required|max_length[150]',
            'content'    => 'permit_empty',
            'event_date' => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        // Handle image upload
        $imagePath = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/content', $newName);
            $imagePath = 'content/' . $newName;
        }

        $db->table('content_items')->insert([
            'type'       => 'event',
            'title'      => $this->request->getPost('title'),
            'content'    => $this->request->getPost('content'),
            'image'      => $imagePath,
            'event_date' => $this->request->getPost('event_date'),
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/content/events'))
            ->with('success', 'Event added successfully.');
    }

    /**
     * Delete an event.
     */
    public function deleteEvent(int $id)
    {
        $db = \Config\Database::connect();
        $db->table('content_items')->where('id', $id)->where('type', 'event')->delete();

        return redirect()->to(site_url('admin/content/events'))
            ->with('success', 'Event deleted.');
    }
}
