<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\Profile;
use App\Request;
use App\Session;
use App\Uploader;
use App\Validator;

final class ProfileController extends Controller
{
    public function __construct(private Uploader $uploader)
    {
        parent::__construct();
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Profile::get();
        $this->view->send('admin/profile/form', [
            'title'  => 'Profile',
            'active' => 'profile',
            'row'    => $row ?? [],
            'csrf'   => Csrf::token(),
            'errors' => [],
            'flash'  => Session::flash('profile_msg'),
        ]);
    }

    public function save(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);

        $data = [
            'full_name'        => trim((string)($req->post['full_name'] ?? '')),
            'profession'       => trim((string)($req->post['profession'] ?? '')) ?: null,
            'bio'              => trim((string)($req->post['bio'] ?? '')) ?: null,
            'short_intro'      => trim((string)($req->post['short_intro'] ?? '')) ?: null,
            'email'            => trim((string)($req->post['email'] ?? '')) ?: null,
            'phone'            => trim((string)($req->post['phone'] ?? '')) ?: null,
            'location'         => trim((string)($req->post['location'] ?? '')) ?: null,
            'avatar_alt'       => trim((string)($req->post['avatar_alt'] ?? '')) ?: null,
            'resume_url'       => trim((string)($req->post['resume_url'] ?? '')) ?: null,
            'years_experience' => $req->post['years_experience'] !== '' ? (int)$req->post['years_experience'] : null,
        ];

        $v = new Validator($data, [
            'full_name'  => 'required|string|max:120',
            'profession' => 'string|max:160',
            'email'      => 'email|max:160',
            'resume_url' => 'string|max:255',
        ]);
        if (!$v->validate()) {
            $this->view->send('admin/profile/form', [
                'title' => 'Profile', 'active' => 'profile',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $v->firstErrors(), 'flash' => null,
            ]);
            return;
        }

        $existing = Profile::get();
        $avatar = $this->uploader->moveSingle($req->files['avatar'] ?? [], 'profile');
        if ($avatar) {
            if ($existing && !empty($existing['avatar'])) $this->uploader->deleteRelative($existing['avatar']);
            $data['avatar'] = $avatar;
        }

        Profile::upsert($data);
        Session::flash('profile_msg', 'Profile saved.');
        $this->redirect('/admin/profile');
    }
}
