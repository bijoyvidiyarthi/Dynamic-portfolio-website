<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Csrf;
use App\Request;
use App\Response;
use App\Session;
use App\Validator;

final class AuthController extends Controller
{
    public function showLogin(Request $req): void
    {
        if (Auth::check()) { $this->redirect('/admin'); }
        $this->view->send('admin/login', [
            'title'    => 'Admin Login',
            'csrf'     => Csrf::token(),
            'error'    => Session::flash('login_error'),
            'username' => Session::flash('login_username') ?? '',
        ], 'layouts/auth');
    }

    public function login(Request $req): void
    {
        $token = $req->post['_csrf'] ?? null;
        if (!Csrf::check(is_string($token) ? $token : null)) {
            Session::flash('login_error', 'Session expired. Please try again.');
            $this->redirect('/admin/login');
        }

        $username = trim((string)($req->post['username'] ?? ''));
        $password = (string)($req->post['password'] ?? '');

        $v = new Validator(
            ['username' => $username, 'password' => $password],
            ['username' => 'required|string|max:160', 'password' => 'required|string|min:1']
        );
        if (!$v->validate()) {
            Session::flash('login_error', 'Username and password are required.');
            Session::flash('login_username', $username);
            $this->redirect('/admin/login');
        }

        if (!Auth::attempt($username, $password)) {
            Session::flash('login_error', 'Invalid username or password.');
            Session::flash('login_username', $username);
            $this->redirect('/admin/login');
        }

        $intended = Session::get('_intended') ?: '/admin';
        Session::forget('_intended');
        $this->redirect((string)$intended);
    }

    public function logout(Request $req): void
    {
        $this->ensureCsrf($req);
        Auth::logout();
        $this->redirect('/admin/login');
    }
}
