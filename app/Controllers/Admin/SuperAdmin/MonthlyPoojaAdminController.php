<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\MonthlyPoojaModel;

class MonthlyPoojaAdminController extends BaseController
{
    /**
     * List all monthly pooja plans.
     */
    public function index()
    {
        $model = new MonthlyPoojaModel();
        $plans = $model->orderBy('name', 'ASC')->findAll();

        return view('admin/super/monthly_pooja/index', [
            'pageTitle' => 'Monthly Pooja Plans',
            'plans'     => $plans,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin/super/monthly_pooja/form', [
            'pageTitle' => 'Add Monthly Pooja Plan',
            'plan'      => null,
        ]);
    }

    /**
     * Store a new plan.
     */
    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'schedule' => 'required|max_length[100]',
            'price'    => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new MonthlyPoojaModel();
        $name  = $this->request->getPost('name');
        $slug  = $this->generateSlug($name, 'monthly_poojas');

        $model->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'schedule'    => $this->request->getPost('schedule'),
            'price'       => $this->request->getPost('price'),
            'is_active'   => (int) ($this->request->getPost('is_active') ?? 1),
        ]);

        return redirect()->to(site_url('admin/monthly-pooja'))
            ->with('success', 'Monthly Pooja plan created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id)
    {
        $model = new MonthlyPoojaModel();
        $plan  = $model->find($id);

        if (!$plan) {
            return redirect()->to(site_url('admin/monthly-pooja'))->with('error', 'Plan not found.');
        }

        return view('admin/super/monthly_pooja/form', [
            'pageTitle' => 'Edit Monthly Pooja Plan',
            'plan'      => $plan,
        ]);
    }

    /**
     * Update a plan.
     */
    public function update(int $id)
    {
        $model = new MonthlyPoojaModel();
        $plan  = $model->find($id);

        if (!$plan) {
            return redirect()->to(site_url('admin/monthly-pooja'))->with('error', 'Plan not found.');
        }

        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'schedule' => 'required|max_length[100]',
            'price'    => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'schedule'    => $this->request->getPost('schedule'),
            'price'       => $this->request->getPost('price'),
            'is_active'   => (int) ($this->request->getPost('is_active') ?? 1),
        ]);

        return redirect()->to(site_url('admin/monthly-pooja'))
            ->with('success', 'Monthly Pooja plan updated successfully.');
    }

    /**
     * Deactivate a plan.
     */
    public function deactivate(int $id)
    {
        $model = new MonthlyPoojaModel();
        $plan  = $model->find($id);

        if (!$plan) {
            return redirect()->to(site_url('admin/monthly-pooja'))->with('error', 'Plan not found.');
        }

        $model->deactivate($id);

        return redirect()->to(site_url('admin/monthly-pooja'))
            ->with('success', 'Plan deactivated.');
    }

    /**
     * Delete a plan.
     */
    public function delete(int $id)
    {
        $model = new MonthlyPoojaModel();
        $plan  = $model->find($id);

        if (!$plan) {
            return redirect()->to(site_url('admin/monthly-pooja'))->with('error', 'Plan not found.');
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/monthly-pooja'))
            ->with('success', 'Plan deleted.');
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
