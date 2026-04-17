<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\DonationModel;

class ReportController extends BaseController
{
    /**
     * Reports index page with filters.
     */
    public function index()
    {
        return view('admin/super/reports/index', [
            'pageTitle' => 'Reports',
        ]);
    }

    /**
     * Export bookings as PDF.
     */
    public function exportBookingsPdf()
    {
        $bookingModel = new BookingModel();
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

        $builder = $bookingModel->db->table('bookings b')
            ->select('b.*, u.name as user_name, u.email as user_email')
            ->join('users u', 'u.id = b.user_id', 'left');

        if ($dateFrom) {
            $builder->where('b.booking_date >=', $dateFrom);
        }
        if ($dateTo) {
            $builder->where('b.booking_date <=', $dateTo);
        }
        if ($status) {
            $builder->where('b.status', $status);
        }

        $bookings = $builder->orderBy('b.created_at', 'DESC')->get()->getResultArray();

        // Generate PDF using DOMPDF (via PdfService)
        // TODO: Implement PdfService::generateBookingsReport($bookings)
        // For now, return a simple HTML view
        $html = view('admin/super/reports/bookings_pdf', ['bookings' => $bookings]);

        // Stream as PDF (placeholder - requires DOMPDF integration)
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="bookings_report.pdf"')
            ->setBody($html);
    }

    /**
     * Export bookings as Excel.
     */
    public function exportBookingsExcel()
    {
        $bookingModel = new BookingModel();
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

        $builder = $bookingModel->db->table('bookings b')
            ->select('b.*, u.name as user_name, u.email as user_email')
            ->join('users u', 'u.id = b.user_id', 'left');

        if ($dateFrom) {
            $builder->where('b.booking_date >=', $dateFrom);
        }
        if ($dateTo) {
            $builder->where('b.booking_date <=', $dateTo);
        }
        if ($status) {
            $builder->where('b.status', $status);
        }

        $bookings = $builder->orderBy('b.created_at', 'DESC')->get()->getResultArray();

        // Generate Excel using PhpSpreadsheet
        // TODO: Implement full Excel generation
        // For now, return CSV
        $csv = "Reference,User,Email,Amount,Status,Booking Date,Created\n";
        foreach ($bookings as $b) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $b['reference'],
                $b['user_name'] ?? '',
                $b['user_email'] ?? '',
                $b['total_amount'],
                $b['status'],
                $b['booking_date'],
                $b['created_at']
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="bookings_report.csv"')
            ->setBody($csv);
    }

    /**
     * Export donations as PDF.
     */
    public function exportDonationsPdf()
    {
        $donationModel = new DonationModel();
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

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

        $donations = $builder->get()->getResultArray();

        // Generate PDF (placeholder)
        $html = view('admin/super/reports/donations_pdf', ['donations' => $donations]);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="donations_report.pdf"')
            ->setBody($html);
    }

    /**
     * Export donations as Excel.
     */
    public function exportDonationsExcel()
    {
        $donationModel = new DonationModel();
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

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

        $donations = $builder->get()->getResultArray();

        // Generate CSV
        $csv = "Reference,Donor Name,Email,Phone,Amount,Purpose,Status,Date\n";
        foreach ($donations as $d) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $d['reference'],
                $d['donor_name'],
                $d['donor_email'] ?? '',
                $d['donor_phone'] ?? '',
                $d['amount'],
                $d['purpose'] ?? '',
                $d['status'],
                $d['created_at']
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="donations_report.csv"')
            ->setBody($csv);
    }
}
