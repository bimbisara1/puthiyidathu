<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\DonationModel;
use App\Models\UserModel;
use App\Models\VazhipadModel;
use App\Models\DevoteeModel;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * PdfService
 *
 * Generates PDF documents (receipts and reports) using DOMPDF.
 * All methods return the raw PDF binary string so the caller can stream it
 * to the browser or save it to disk.
 */
class PdfService
{
    // -------------------------------------------------------------------------
    // Public API
    // -------------------------------------------------------------------------

    /**
     * Generate a booking receipt PDF.
     *
     * Loads the booking, its items, and each item's offerings from the database,
     * then renders an HTML receipt and converts it to PDF via DOMPDF.
     *
     * @param int $bookingId The booking ID.
     *
     * @return string Raw PDF binary string.
     */
    public function generateReceipt(int $bookingId): string
    {
        // --- Load data ---
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($bookingId);

        if ($booking === null) {
            throw new \RuntimeException("Booking #{$bookingId} not found.");
        }

        // Load devotee name via user record.
        $userModel = new UserModel();
        $user      = $userModel->find((int) $booking['user_id']);
        $devoteeName = $user['name'] ?? 'Unknown';

        // Load booking items with their offerings.
        $itemModel = new BookingItemModel();
        $items     = $itemModel->getWithOfferings($bookingId);

        // Enrich each item with vazhipad and devotee names.
        $vazhipadModel = new VazhipadModel();
        $devoteeModel  = new DevoteeModel();

        foreach ($items as &$item) {
            $vazhipad          = $vazhipadModel->find((int) $item['vazhipad_id']);
            $item['vazhipad_name'] = $vazhipad['name'] ?? '—';

            if (! empty($item['devotee_id'])) {
                $devotee               = $devoteeModel->find((int) $item['devotee_id']);
                $item['devotee_name']  = $devotee['name'] ?? '—';
            } else {
                $item['devotee_name'] = '—';
            }
        }
        unset($item);

        $templeName = temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram');
        $templeAddress = temple_setting('temple_address', '');

        // --- Build HTML ---
        $html = $this->buildReceiptHtml($booking, $devoteeName, $items, $templeName, $templeAddress);

        return $this->renderPdf($html);
    }

    /**
     * Generate a booking report PDF.
     *
     * @param array $filters Optional filters: 'from' (date), 'to' (date), 'status', 'user_id'.
     *
     * @return string Raw PDF binary string.
     */
    public function generateBookingReport(array $filters = []): string
    {
        $bookingModel = new BookingModel();

        $from = $filters['from'] ?? date('Y-01-01');
        $to   = $filters['to']   ?? date('Y-12-31');

        $bookings = $bookingModel->getByDateRange($from, $to, $filters);

        $templeName = temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram');

        $html = $this->buildBookingReportHtml($bookings, $from, $to, $templeName);

        return $this->renderPdf($html);
    }

    /**
     * Generate a donation report PDF.
     *
     * @param array $filters Optional filters: 'from' (date), 'to' (date), 'status', 'purpose'.
     *
     * @return string Raw PDF binary string.
     */
    public function generateDonationReport(array $filters = []): string
    {
        $donationModel = new DonationModel();

        $from = $filters['from'] ?? date('Y-01-01');
        $to   = $filters['to']   ?? date('Y-12-31');

        $donations = $donationModel->getByDateRange($from, $to, $filters);

        $templeName = temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram');

        $html = $this->buildDonationReportHtml($donations, $from, $to, $templeName);

        return $this->renderPdf($html);
    }

    // -------------------------------------------------------------------------
    // Private helpers — HTML builders
    // -------------------------------------------------------------------------

    /**
     * Build the HTML string for a booking receipt.
     */
    private function buildReceiptHtml(
        array $booking,
        string $devoteeName,
        array $items,
        string $templeName,
        string $templeAddress
    ): string {
        $reference   = htmlspecialchars($booking['reference']);
        $status      = ucfirst(htmlspecialchars($booking['status']));
        $bookingDate = htmlspecialchars($booking['booking_date']);
        $totalAmount = format_price((float) $booking['total_amount']);
        $generatedAt = date('d M Y, h:i A');

        $itemsHtml = '';
        foreach ($items as $item) {
            $vazhipadName = htmlspecialchars($item['vazhipad_name']);
            $devoteeName2 = htmlspecialchars($item['devotee_name']);
            $itemDate     = htmlspecialchars($item['item_date']);
            $unitPrice    = format_price((float) $item['unit_price']);
            $qty          = (int) $item['quantity'];
            $lineTotal    = format_price((float) $item['unit_price'] * $qty);
            $timeSlot     = ! empty($item['time_slot']) ? htmlspecialchars($item['time_slot']) : '—';

            // Offerings / beneficiaries
            $offeringsHtml = '';
            if (! empty($item['offerings'])) {
                $offeringsHtml .= '<table class="offerings-table">';
                $offeringsHtml .= '<thead><tr>'
                    . '<th>#</th>'
                    . '<th>Beneficiary Name</th>'
                    . '<th>Janma Nakshatra (Malayalam)</th>'
                    . '<th>Nakshatra (English)</th>'
                    . '<th>Offering Date</th>'
                    . '</tr></thead><tbody>';

                foreach ($item['offerings'] as $idx => $offering) {
                    $offeringsHtml .= '<tr>'
                        . '<td>' . ($idx + 1) . '</td>'
                        . '<td>' . htmlspecialchars($offering['beneficiary_name']) . '</td>'
                        . '<td class="malayalam">' . htmlspecialchars($offering['janma_nakshatra']) . '</td>'
                        . '<td>' . htmlspecialchars($offering['nakshatra_en']) . '</td>'
                        . '<td>' . htmlspecialchars($offering['offering_date']) . '</td>'
                        . '</tr>';
                }

                $offeringsHtml .= '</tbody></table>';
            }

            $itemsHtml .= <<<HTML
            <tr>
                <td>
                    <strong>{$vazhipadName}</strong><br>
                    <small>Devotee: {$devoteeName2} | Date: {$itemDate} | Slot: {$timeSlot}</small>
                    {$offeringsHtml}
                </td>
                <td class="text-center">{$qty}</td>
                <td class="text-right">{$unitPrice}</td>
                <td class="text-right">{$lineTotal}</td>
            </tr>
            HTML;
        }

        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Booking Receipt — {$reference}</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; padding: 20px; }
                .malayalam { font-family: DejaVu Sans, sans-serif; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #8B4513; padding-bottom: 10px; }
                .header h1 { font-size: 18px; color: #8B4513; }
                .header p { font-size: 11px; color: #666; }
                .receipt-title { font-size: 16px; font-weight: bold; text-align: center; margin: 15px 0; color: #8B4513; }
                .meta-table { width: 100%; margin-bottom: 15px; }
                .meta-table td { padding: 4px 8px; font-size: 11px; }
                .meta-table .label { font-weight: bold; width: 160px; }
                .status-badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 10px; font-weight: bold; }
                .status-pending   { background: #FFF3CD; color: #856404; }
                .status-approved  { background: #D4EDDA; color: #155724; }
                .status-completed { background: #CCE5FF; color: #004085; }
                .status-rejected  { background: #F8D7DA; color: #721C24; }
                .status-cancelled { background: #E2E3E5; color: #383D41; }
                .items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
                .items-table th { background: #8B4513; color: #fff; padding: 6px 8px; text-align: left; font-size: 11px; }
                .items-table td { padding: 6px 8px; border-bottom: 1px solid #ddd; vertical-align: top; font-size: 11px; }
                .items-table tr:nth-child(even) td { background: #fafafa; }
                .offerings-table { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 10px; }
                .offerings-table th { background: #f0e6d3; color: #5a3010; padding: 3px 6px; }
                .offerings-table td { padding: 3px 6px; border-bottom: 1px solid #e8d5b7; }
                .text-center { text-align: center; }
                .text-right  { text-align: right; }
                .total-row td { font-weight: bold; font-size: 13px; border-top: 2px solid #8B4513; }
                .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>{$templeName}</h1>
                <p>{$templeAddress}</p>
            </div>

            <div class="receipt-title">BOOKING RECEIPT</div>

            <table class="meta-table">
                <tr>
                    <td class="label">Reference No.:</td>
                    <td><strong>{$reference}</strong></td>
                    <td class="label">Booking Date:</td>
                    <td>{$bookingDate}</td>
                </tr>
                <tr>
                    <td class="label">Devotee Name:</td>
                    <td>{$devoteeName}</td>
                    <td class="label">Status:</td>
                    <td><span class="status-badge status-{$booking['status']}">{$status}</span></td>
                </tr>
            </table>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>Vazhipad / Offering Details</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    {$itemsHtml}
                    <tr class="total-row">
                        <td colspan="3" class="text-right">Grand Total</td>
                        <td class="text-right">{$totalAmount}</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer">
                <p>Generated on {$generatedAt} &nbsp;|&nbsp; {$templeName}</p>
                <p>This is a computer-generated receipt and does not require a signature.</p>
            </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Build the HTML string for a booking report.
     */
    private function buildBookingReportHtml(array $bookings, string $from, string $to, string $templeName): string
    {
        $rowsHtml    = '';
        $grandTotal  = 0.0;

        foreach ($bookings as $idx => $booking) {
            $grandTotal += (float) $booking['total_amount'];
            $status      = ucfirst(htmlspecialchars($booking['status']));
            $rowsHtml   .= '<tr>'
                . '<td>' . ($idx + 1) . '</td>'
                . '<td>' . htmlspecialchars($booking['reference']) . '</td>'
                . '<td>' . htmlspecialchars($booking['booking_date']) . '</td>'
                . '<td>' . $status . '</td>'
                . '<td class="text-right">' . format_price((float) $booking['total_amount']) . '</td>'
                . '<td>' . htmlspecialchars($booking['created_at'] ?? '') . '</td>'
                . '</tr>';
        }

        $grandTotalFormatted = format_price($grandTotal);
        $count       = count($bookings);
        $generatedAt = date('d M Y, h:i A');

        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Booking Report</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; padding: 20px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #8B4513; padding-bottom: 10px; }
                .header h1 { font-size: 16px; color: #8B4513; }
                .report-title { font-size: 14px; font-weight: bold; text-align: center; margin: 10px 0; }
                .summary { margin-bottom: 12px; font-size: 11px; }
                table { width: 100%; border-collapse: collapse; }
                th { background: #8B4513; color: #fff; padding: 5px 7px; text-align: left; }
                td { padding: 5px 7px; border-bottom: 1px solid #ddd; }
                tr:nth-child(even) td { background: #fafafa; }
                .text-right { text-align: right; }
                .total-row td { font-weight: bold; border-top: 2px solid #8B4513; }
                .footer { margin-top: 15px; text-align: center; font-size: 10px; color: #999; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>{$templeName}</h1>
            </div>
            <div class="report-title">BOOKING REPORT</div>
            <div class="summary">
                Period: <strong>{$from}</strong> to <strong>{$to}</strong> &nbsp;|&nbsp;
                Total Bookings: <strong>{$count}</strong>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reference</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th class="text-right">Amount</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    {$rowsHtml}
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Grand Total</td>
                        <td class="text-right">{$grandTotalFormatted}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <div class="footer">Generated on {$generatedAt} &nbsp;|&nbsp; {$templeName}</div>
        </body>
        </html>
        HTML;
    }

    /**
     * Build the HTML string for a donation report.
     */
    private function buildDonationReportHtml(array $donations, string $from, string $to, string $templeName): string
    {
        $rowsHtml   = '';
        $grandTotal = 0.0;

        foreach ($donations as $idx => $donation) {
            $grandTotal += (float) $donation['amount'];
            $status      = ucfirst(htmlspecialchars($donation['status']));
            $rowsHtml   .= '<tr>'
                . '<td>' . ($idx + 1) . '</td>'
                . '<td>' . htmlspecialchars($donation['reference']) . '</td>'
                . '<td>' . htmlspecialchars($donation['donor_name']) . '</td>'
                . '<td>' . htmlspecialchars($donation['donor_email'] ?? '') . '</td>'
                . '<td>' . htmlspecialchars($donation['purpose'] ?? '—') . '</td>'
                . '<td>' . $status . '</td>'
                . '<td class="text-right">' . format_price((float) $donation['amount']) . '</td>'
                . '<td>' . htmlspecialchars($donation['created_at'] ?? '') . '</td>'
                . '</tr>';
        }

        $grandTotalFormatted = format_price($grandTotal);
        $count       = count($donations);
        $generatedAt = date('d M Y, h:i A');

        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Donation Report</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; padding: 20px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #8B4513; padding-bottom: 10px; }
                .header h1 { font-size: 16px; color: #8B4513; }
                .report-title { font-size: 14px; font-weight: bold; text-align: center; margin: 10px 0; }
                .summary { margin-bottom: 12px; font-size: 11px; }
                table { width: 100%; border-collapse: collapse; }
                th { background: #8B4513; color: #fff; padding: 5px 7px; text-align: left; }
                td { padding: 5px 7px; border-bottom: 1px solid #ddd; }
                tr:nth-child(even) td { background: #fafafa; }
                .text-right { text-align: right; }
                .total-row td { font-weight: bold; border-top: 2px solid #8B4513; }
                .footer { margin-top: 15px; text-align: center; font-size: 10px; color: #999; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>{$templeName}</h1>
            </div>
            <div class="report-title">DONATION REPORT</div>
            <div class="summary">
                Period: <strong>{$from}</strong> to <strong>{$to}</strong> &nbsp;|&nbsp;
                Total Donations: <strong>{$count}</strong>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reference</th>
                        <th>Donor Name</th>
                        <th>Email</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th class="text-right">Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    {$rowsHtml}
                    <tr class="total-row">
                        <td colspan="6" class="text-right">Grand Total</td>
                        <td class="text-right">{$grandTotalFormatted}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <div class="footer">Generated on {$generatedAt} &nbsp;|&nbsp; {$templeName}</div>
        </body>
        </html>
        HTML;
    }

    // -------------------------------------------------------------------------
    // Private helpers — PDF rendering
    // -------------------------------------------------------------------------

    /**
     * Render an HTML string to a PDF binary string using DOMPDF.
     *
     * @param string $html The HTML content to render.
     *
     * @return string Raw PDF binary string.
     */
    private function renderPdf(string $html): string
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false); // Disable remote resources for security.

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
