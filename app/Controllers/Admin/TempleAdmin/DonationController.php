<?php

namespace App\Controllers\Admin\TempleAdmin;

use App\Controllers\BaseController;
use App\Models\DonationModel;

class DonationController extends BaseController
{
    /**
     * List ALL donations with optional filters.
     */
    public function index()
    {
        $donationModel = new DonationModel();

        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

        $builder = $donationModel->db->table('donations d')
            ->select('d.*')
            ->orderBy('d.created_at', 'DESC');

        if ($dateFrom) $builder->where('d.created_at >=', $dateFrom);
        if ($dateTo)   $builder->where('d.created_at <=', $dateTo . ' 23:59:59');
        if ($status)   $builder->where('d.status', $status);

        $donations = $builder->get()->getResultArray();

        return view('admin/temple/donations/index', [
            'pageTitle' => 'Donations',
            'donations' => $donations,
            'filters'   => compact('dateFrom', 'dateTo', 'status'),
        ]);
    }

    /**
     * Show form to record a walk-in cash donation.
     */
    public function create()
    {
        return view('admin/temple/donations/create', [
            'pageTitle' => 'Record Walk-in Donation',
        ]);
    }

    /**
     * Store a walk-in donation recorded by the temple admin.
     */
    public function store()
    {
        helper(['temple', 'url']);

        $rules = [
            'donor_name' => 'required|min_length[2]|max_length[150]',
            'amount'     => 'required|numeric|greater_than[0]',
            'purpose'    => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $donationModel = new DonationModel();
        $reference     = $donationModel->generateReference();

        $donationModel->insert([
            'reference'   => $reference,
            'user_id'     => null, // walk-in, no account
            'donor_name'  => $this->request->getPost('donor_name'),
            'donor_email' => $this->request->getPost('donor_email') ?: null,
            'donor_phone' => $this->request->getPost('donor_phone') ?: null,
            'amount'      => (float) $this->request->getPost('amount'),
            'purpose'     => $this->request->getPost('purpose') ?: 'General Donation',
            'status'      => 'completed', // cash = immediately completed
            'payment_gateway' => 'cash',
        ]);

        return redirect()->to(site_url('temple-admin/donations'))
            ->with('success', 'Donation ' . $reference . ' recorded successfully.');
    }
}
