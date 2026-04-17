<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingsController extends BaseController
{
    /**
     * Show all settings grouped by category.
     */
    public function index()
    {
        $settingModel = new SettingModel();
        $settings = $settingModel->getAll();

        return view('admin/super/settings/index', [
            'pageTitle' => 'Site Settings',
            'settings'  => $settings,
        ]);
    }

    /**
     * Save all settings.
     */
    public function update()
    {
        $settingModel = new SettingModel();
        $post = $this->request->getPost();

        // Remove CSRF token and method override from the data
        unset($post[csrf_token()], $post['_method']);

        foreach ($post as $key => $value) {
            $settingModel->setValue($key, $value);
        }

        return redirect()->to(site_url('admin/settings'))
            ->with('success', 'Settings saved successfully.');
    }
}
