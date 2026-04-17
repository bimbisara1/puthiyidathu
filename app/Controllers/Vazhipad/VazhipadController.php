<?php

namespace App\Controllers\Vazhipad;

use App\Controllers\BaseController;
use App\Models\VazhipadModel;

/**
 * VazhipadController
 *
 * Handles public-facing vazhipad browsing, detail pages, and AJAX search.
 */
class VazhipadController extends BaseController
{
    /**
     * Browse all available vazhipads.
     *
     * GET /vazhipads
     */
    public function index(): string
    {
        helper(['temple', 'url', 'form']);

        $vazhipadModel    = new VazhipadModel();
        $devoteeModel     = new \App\Models\DevoteeModel();
        $nakshatrasConfig = new \Config\Nakshatras();

        // All available vazhipads with devotee info (for public listing)
        $vazhipads = $vazhipadModel->getWithDevotee();

        $data = [
            'pageTitle'       => 'Vazhipads & Poojas — ' . temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram'),
            'metaDescription' => 'Browse and book vazhipads and poojas at Puthiyidathu Maha Ganapathi Kshethram.',
            'isLoggedIn'      => (bool) session()->get('user_id'),
            'vazhipads'       => $vazhipads,
            'devotees'        => $devoteeModel->getAvailable(),
            'nakshatras'      => $nakshatrasConfig->nakshatras,
        ];

        return view('public/vazhipad/index', $data);
    }

    /**
     * Single vazhipad detail page.
     *
     * GET /vazhipads/{slug}
     *
     * @param string $slug URL slug of the vazhipad.
     */
    public function detail(string $slug): string
    {
        helper(['temple', 'url', 'form']);

        $vazhipadModel = new VazhipadModel();

        $vazhipad = $vazhipadModel->findBySlug($slug);

        if ($vazhipad === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Vazhipad not found: ' . esc($slug)
            );
        }

        // Fetch associated devotee info via join.
        $withDevotee = $vazhipadModel->db
            ->table('vazhipads v')
            ->select('v.*, d.id AS devotee_id, d.name AS devotee_name, d.slug AS devotee_slug, d.image AS devotee_image')
            ->join('devotee_vazhipads dv', 'dv.vazhipad_id = v.id', 'left')
            ->join('devotees d', 'd.id = dv.devotee_id', 'left')
            ->where('v.slug', $slug)
            ->get()
            ->getRowArray();

        $data = [
            'pageTitle'       => esc($vazhipad['name']) . ' — ' . temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram'),
            'metaDescription' => ! empty($vazhipad['description'])
                ? mb_substr(strip_tags($vazhipad['description']), 0, 160)
                : 'Book ' . $vazhipad['name'] . ' at Puthiyidathu Maha Ganapathi Kshethram.',
            'vazhipad'        => $withDevotee ?? $vazhipad,
        ];

        return view('public/vazhipad/detail', $data);
    }

    /**
     * AJAX real-time search for vazhipads.
     *
     * GET /vazhipads/search?q=...
     * Returns a JSON array of matching vazhipads.
     */
    public function search()
    {
        helper(['temple', 'url']);

        // Only respond to AJAX requests.
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'AJAX requests only.',
            ]);
        }

        $q = trim((string) $this->request->getGet('q'));

        $vazhipadModel = new VazhipadModel();

        $results = $q !== '' ? $vazhipadModel->searchByName($q) : [];

        return $this->response->setJSON($results);
    }

    /**
     * AJAX — return vazhipads for a given devotee (temple).
     *
     * GET /vazhipads/by-devotee?devotee_id=N
     */
    public function byDevotee()
    {
        helper(['temple', 'url']);

        $devoteeId = (int) $this->request->getGet('devotee_id');

        if ($devoteeId <= 0) {
            return $this->response->setJSON([]);
        }

        $vazhipadModel = new VazhipadModel();

        $results = $vazhipadModel->db
            ->table('vazhipads v')
            ->select('v.id, v.name, v.price, v.timing, v.description, v.image, v.slug')
            ->join('devotee_vazhipads dv', 'dv.vazhipad_id = v.id', 'inner')
            ->where('dv.devotee_id', $devoteeId)
            ->where('v.is_available', 1)
            ->orderBy('v.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON($results);
    }
}
