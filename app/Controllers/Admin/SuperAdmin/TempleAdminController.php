<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\UserModel;

class TempleAdminController extends BaseController
{
    /**
     * List all temple admins.
     */
    public function index()
    {
        $adminModel = new AdminModel();
        $admins = $adminModel->getTempleAdmins();

        return view('admin/super/temple_admins/index', [
            'pageTitle' => 'Temple Admins',
            'admins' => $admins,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin/super/temple_admins/create', [
            'pageTitle' => 'Add Temple Admin',
        ]);
    }

    /**
     * Store a new temple admin.
     */
    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'permit_empty|max_length[20]',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $adminModel = new AdminModel();

        // Create user with role_id = 2 (temple_admin)
        $userId = $userModel->createUser([
            'role_id'       => 2,
            'name'          => $this->request->getPost('name'),
            'email'         => $this->request->getPost('email'),
            'phone'         => $this->request->getPost('phone'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        // Create admin record
        $adminModel->insert([
            'user_id'    => $userId,
            'created_by' => session()->get('user_id'),
        ]);

        return redirect()->to(site_url('admin/temple-admins'))
            ->with('success', 'Temple admin created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            return redirect()->to(site_url('admin/temple-admins'))->with('error', 'Admin not found.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($admin['user_id']);

        return view('admin/super/temple_admins/edit', [
            'pageTitle' => 'Edit Temple Admin',
            'admin' => $admin,
            'user' => $user,
        ]);
    }

    /**
     * Update a temple admin.
     */
    public function update(int $id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            return redirect()->to(site_url('admin/temple-admins'))->with('error', 'Admin not found.');
        }

        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'email' => "required|valid_email|is_unique[users.email,id,{$admin['user_id']}]",
            'phone' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $updateData = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        // Update password if provided
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($admin['user_id'], $updateData);

        return redirect()->to(site_url('admin/temple-admins'))
            ->with('success', 'Temple admin updated successfully.');
    }

    /**
     * Deactivate a temple admin.
     */
    public function deactivate(int $id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            return redirect()->to(site_url('admin/temple-admins'))->with('error', 'Admin not found.');
        }

        $adminModel->deactivate($admin['user_id']);

        return redirect()->to(site_url('admin/temple-admins'))
            ->with('success', 'Temple admin deactivated.');
    }

    /**
     * Delete a temple admin and their user record.
     */
    public function delete(int $id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            return redirect()->to(site_url('admin/temple-admins'))->with('error', 'Admin not found.');
        }

        $userModel = new UserModel();
        $adminModel->delete($id);
        $userModel->delete($admin['user_id']);

        return redirect()->to(site_url('admin/temple-admins'))
            ->with('success', 'Temple admin deleted.');
    }
}
