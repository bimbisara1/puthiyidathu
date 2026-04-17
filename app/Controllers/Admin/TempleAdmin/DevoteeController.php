<?php

namespace App\Controllers\Admin\TempleAdmin;

use App\Controllers\BaseController;
use App\Models\DevoteeModel;

class DevoteeController extends BaseController
{
    /**
     * List ALL devotees (no scope restriction).
     */
    public function index()
    {
        $devoteeModel = new DevoteeModel();
        $devotees = $devoteeModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/temple/devotees/index', [
            'pageTitle' => 'Devotees',
            'devotees'  => $devotees,
        ]);
    }

    /**
     * Show limited edit form — description and is_active only.
     */
    public function edit(int $id)
    {
        $devoteeModel = new DevoteeModel();
        $devotee = $devoteeModel->find($id);

        if (!$devotee) {
            return redirect()->to(site_url('temple-admin/devotees'))->with('error', 'Devotee not found.');
        }

        return view('admin/temple/devotees/edit', [
            'pageTitle' => 'Edit Devotee — ' . esc($devotee['name']),
            'devotee'   => $devotee,
        ]);
    }

    /**
     * Update description and is_active only.
     */
    public function update(int $id)
    {
        $devoteeModel = new DevoteeModel();
        $devotee = $devoteeModel->find($id);

        if (!$devotee) {
            return redirect()->to(site_url('temple-admin/devotees'))->with('error', 'Devotee not found.');
        }

        $rules = [
            'description' => 'permit_empty',
            'is_active'   => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $devoteeModel->update($id, [
            'description' => $this->request->getPost('description'),
            'is_active'   => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to(site_url('temple-admin/devotees'))
            ->with('success', 'Devotee updated successfully.');
    }
}
