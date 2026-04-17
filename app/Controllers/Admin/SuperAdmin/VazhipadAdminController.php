<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\VazhipadModel;

class VazhipadAdminController extends BaseController
{
    /**
     * List all vazhipads.
     */
    public function index()
    {
        $vazhipadModel = new VazhipadModel();
        $vazhipads = $vazhipadModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/super/vazhipads/index', [
            'pageTitle' => 'Vazhipads',
            'vazhipads' => $vazhipads,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin/super/vazhipads/create', [
            'pageTitle' => 'Add Vazhipad',
        ]);
    }

    /**
     * Store a new vazhipad.
     */
    public function store()
    {
        $rules = [
            'name'              => 'required|min_length[2]|max_length[150]',
            'price'             => 'required|decimal',
            'timing'            => 'permit_empty|max_length[100]',
            'max_slots_per_day' => 'permit_empty|integer',
            'sort_order'        => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $vazhipadModel = new VazhipadModel();

        // Generate slug
        $name = $this->request->getPost('name');
        $slug = $this->generateSlug($name, 'vazhipads');

        // Handle image upload
        $imagePath = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/vazhipads', $newName);
            $imagePath = 'vazhipads/' . $newName;
        }

        $vazhipadModel->insert([
            'name'              => $name,
            'slug'              => $slug,
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'timing'            => $this->request->getPost('timing'),
            'image'             => $imagePath,
            'is_available'      => (int) ($this->request->getPost('is_available') ?? 1),
            'max_slots_per_day' => (int) ($this->request->getPost('max_slots_per_day') ?? 10),
            'sort_order'        => (int) ($this->request->getPost('sort_order') ?? 0),
        ]);

        return redirect()->to(site_url('admin/vazhipads'))
            ->with('success', 'Vazhipad created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id)
    {
        $vazhipadModel = new VazhipadModel();
        $vazhipad = $vazhipadModel->find($id);

        if (!$vazhipad) {
            return redirect()->to(site_url('admin/vazhipads'))->with('error', 'Vazhipad not found.');
        }

        return view('admin/super/vazhipads/edit', [
            'pageTitle' => 'Edit Vazhipad',
            'vazhipad'  => $vazhipad,
        ]);
    }

    /**
     * Update a vazhipad.
     */
    public function update(int $id)
    {
        $vazhipadModel = new VazhipadModel();
        $vazhipad = $vazhipadModel->find($id);

        if (!$vazhipad) {
            return redirect()->to(site_url('admin/vazhipads'))->with('error', 'Vazhipad not found.');
        }

        $rules = [
            'name'              => 'required|min_length[2]|max_length[150]',
            'price'             => 'required|decimal',
            'timing'            => 'permit_empty|max_length[100]',
            'max_slots_per_day' => 'permit_empty|integer',
            'sort_order'        => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'              => $this->request->getPost('name'),
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'timing'            => $this->request->getPost('timing'),
            'is_available'      => (int) ($this->request->getPost('is_available') ?? 1),
            'max_slots_per_day' => (int) ($this->request->getPost('max_slots_per_day') ?? 10),
            'sort_order'        => (int) ($this->request->getPost('sort_order') ?? 0),
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/vazhipads', $newName);
            $updateData['image'] = 'vazhipads/' . $newName;
        }

        $vazhipadModel->update($id, $updateData);

        return redirect()->to(site_url('admin/vazhipads'))
            ->with('success', 'Vazhipad updated successfully.');
    }

    /**
     * Delete a vazhipad.
     */
    public function delete(int $id)
    {
        $vazhipadModel = new VazhipadModel();
        $vazhipad = $vazhipadModel->find($id);

        if (!$vazhipad) {
            return redirect()->to(site_url('admin/vazhipads'))->with('error', 'Vazhipad not found.');
        }

        $vazhipadModel->delete($id);

        return redirect()->to(site_url('admin/vazhipads'))
            ->with('success', 'Vazhipad deleted.');
    }

    /**
     * Generate a unique slug for the given table.
     */
    private function generateSlug(string $name, string $table): string
    {
        $slug = url_title(strtolower($name), '-', true);
        $db = \Config\Database::connect();
        $count = $db->table($table)->where('slug', $slug)->countAllResults();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }
        return $slug;
    }
}
