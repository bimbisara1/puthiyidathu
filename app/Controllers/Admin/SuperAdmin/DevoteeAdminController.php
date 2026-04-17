<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\DevoteeModel;
use App\Models\DevoteeVazhipadModel;
use App\Models\VazhipadModel;

class DevoteeAdminController extends BaseController
{
    /**
     * List all devotees.
     */
    public function index()
    {
        $devoteeModel = new DevoteeModel();
        $devotees = $devoteeModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/super/devotees/index', [
            'pageTitle' => 'Devotees',
            'devotees' => $devotees,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $vazhipadModel = new VazhipadModel();
        $vazhipads = $vazhipadModel->findAll();

        return view('admin/super/devotees/create', [
            'pageTitle' => 'Add Devotee',
            'vazhipads' => $vazhipads,
        ]);
    }

    /**
     * Store a new devotee.
     */
    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty',
            'sort_order'  => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $devoteeModel = new DevoteeModel();
        $dvModel = new DevoteeVazhipadModel();

        // Generate slug
        $name = $this->request->getPost('name');
        $slug = $this->generateSlug($name, 'devotees');

        // Handle image upload
        $imagePath = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/devotees', $newName);
            $imagePath = 'devotees/' . $newName;
        }

        $devoteeId = $devoteeModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'image'       => $imagePath,
            'is_active'   => (int) $this->request->getPost('is_active') ?? 1,
            'sort_order'  => (int) $this->request->getPost('sort_order') ?? 0,
        ], true);

        // Sync vazhipad assignments
        $vazhipadIds = $this->request->getPost('vazhipad_ids') ?? [];
        if (!empty($vazhipadIds)) {
            $dvModel->syncAssignments($devoteeId, $vazhipadIds);
        }

        return redirect()->to(site_url('admin/devotees'))
            ->with('success', 'Devotee created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id)
    {
        $devoteeModel = new DevoteeModel();
        $devotee = $devoteeModel->find($id);

        if (!$devotee) {
            return redirect()->to(site_url('admin/devotees'))->with('error', 'Devotee not found.');
        }

        $vazhipadModel = new VazhipadModel();
        $vazhipads = $vazhipadModel->findAll();

        $dvModel = new DevoteeVazhipadModel();
        $assignedVazhipads = $dvModel->getByDevotee($id);
        $assignedIds = array_column($assignedVazhipads, 'vazhipad_id');

        return view('admin/super/devotees/edit', [
            'pageTitle'    => 'Edit Devotee',
            'devotee'      => $devotee,
            'vazhipads'    => $vazhipads,
            'assignedIds'  => $assignedIds,
        ]);
    }

    /**
     * Update a devotee.
     */
    public function update(int $id)
    {
        $devoteeModel = new DevoteeModel();
        $devotee = $devoteeModel->find($id);

        if (!$devotee) {
            return redirect()->to(site_url('admin/devotees'))->with('error', 'Devotee not found.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty',
            'sort_order'  => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dvModel = new DevoteeVazhipadModel();

        $updateData = [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'is_active'   => (int) $this->request->getPost('is_active') ?? 1,
            'sort_order'  => (int) $this->request->getPost('sort_order') ?? 0,
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/devotees', $newName);
            $updateData['image'] = 'devotees/' . $newName;
        }

        $devoteeModel->update($id, $updateData);

        // Sync vazhipad assignments
        $vazhipadIds = $this->request->getPost('vazhipad_ids') ?? [];
        $dvModel->syncAssignments($id, $vazhipadIds);

        return redirect()->to(site_url('admin/devotees'))
            ->with('success', 'Devotee updated successfully.');
    }

    /**
     * Delete a devotee.
     */
    public function delete(int $id)
    {
        $devoteeModel = new DevoteeModel();
        $devotee = $devoteeModel->find($id);

        if (!$devotee) {
            return redirect()->to(site_url('admin/devotees'))->with('error', 'Devotee not found.');
        }

        $devoteeModel->delete($id);

        return redirect()->to(site_url('admin/devotees'))
            ->with('success', 'Devotee deleted.');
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
