<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Csrf;
use App\Request;
use App\Response;
use App\Session;
use App\View;

abstract class Controller
{
    protected View $view;

    public function __construct()
    {
        global $APP_VIEW; // wired in public/index.php
        $this->view = $APP_VIEW;
    }

    protected function ensureAuthenticated(): void
    {
        if (!Auth::check()) {
            Session::set('_intended', $_SERVER['REQUEST_URI'] ?? '/admin');
            Response::redirect('/admin/login');
            exit;
        }
    }

    protected function ensureCsrf(Request $req): void
    {
        $token = $req->post['_csrf'] ?? $req->header('x-csrf-token');
        if (!Csrf::check(is_string($token) ? $token : null)) {
            http_response_code(419);
            echo 'CSRF token mismatch.';
            exit;
        }
    }

    protected function back(string $fallback = '/admin'): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? $fallback;
        Response::redirect($ref);
        exit;
    }

    protected function redirect(string $url): void
    {
        Response::redirect($url);
        exit;
    }
}
