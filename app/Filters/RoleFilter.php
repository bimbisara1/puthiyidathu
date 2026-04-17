<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RoleFilter
 *
 * Enforces role-based access control on protected routes.
 * The required role(s) are passed as filter arguments (comma-separated in
 * the route definition, e.g. `role:super_admin` or `role:temple_admin,super_admin`).
 *
 * - If the user is not logged in at all, they are redirected to /login.
 * - If the user is logged in but lacks the required role, a 403 response is returned.
 */
class RoleFilter implements FilterInterface
{
    /**
     * Check that the authenticated user's role is in the allowed list.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments  Allowed role names passed from the route filter definition.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\HTTP\Response|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $userRole = session()->get('role');

        // Not logged in at all — send to login page.
        if (! $userRole) {
            return redirect()->to('/login')->with('error', 'Please log in to continue.');
        }

        // Logged in but role not in the allowed list — return 403.
        if (! is_array($arguments) || ! in_array($userRole, $arguments, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody('<h1>403 Forbidden</h1><p>You do not have permission to access this page.</p>');
        }
    }

    /**
     * No post-processing required.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No-op
    }
}
