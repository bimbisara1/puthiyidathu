<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\DonationModel;

class DonationAdminController extends BaseController
{
    /**
     * List all donations with optional filters.
     */
    public function index()
    {
        $donationModel = new DonationModel();

        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');
        $purpose  = $this->request->getGet('purpose');

        $builder = $donationModel->db->table('donations d')
            ->select('d.*')
            ->orderBy('d.created_at', 'DESC');

        if ($dateFrom) {
            $builder->where('d.created_at >=', $dateFrom);
        }
        if ($dateTo) {
            $builder->where('d.created_at <=', $dateTo . ' 23:59:59');
        }
        if ($status) {
            $builder->where('d.status', $status);
        }
        if ($purpose) {
            $builder->like('d.purpose', $purpose);
        }

        $donations = $builder->get()->getResultArray();

        return view('admin/super/donations/index', [
            'pageTitle' => 'Donations',
            'donations' => $donations,
            'filters'   => compact('dateFrom', 'dateTo', 'status', 'purpose'),
        ]);
    }

    /**
     * Show donation detail.
     */
    public function detail(int $id)
    {
        $donationModel = new DonationModel();
        $donation = $donationModel->find($id);

        if (!$donation) {
            return redirect()->to(site_url('admin/donations'))->with('error', 'Donation not found.');
        }

        return view('admin/super/donations/detail', [
            'pageTitle' => 'Donation #' . $donation['reference'],
            'donation'  => $donation,
        ]);
    }
}
