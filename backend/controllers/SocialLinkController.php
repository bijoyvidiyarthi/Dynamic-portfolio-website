<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\SocialLink;
use App\Request;
use App\Session;
use App\Validator;

final class SocialLinkController extends Controller
{
    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/social/index', [
            'title' => 'Social Links', 'active' => 'social',
            'rows' => SocialLink::all(), 'flash' => Session::flash('social_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/social/form', [
            'title' => 'Create Social Link', 'active' => 'social',
            'row' => null, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function store(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/social/form', [
                'title' => 'Create Social Link', 'active' => 'social',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        SocialLink::create($data);
        Session::flash('social_msg', 'Social link created.');
        $this->redirect('/admin/social');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = SocialLink::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/social'); }
        $this->view->send('admin/social/form', [
            'title' => 'Edit Social Link', 'active' => 'social',
            'row' => $row, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        if (!SocialLink::find($id)) { $this->redirect('/admin/social'); }
        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/social/form', [
                'title' => 'Edit Social Link', 'active' => 'social',
                'row' => array_merge($data, ['id' => $id]), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        SocialLink::update($id, $data);
        Session::flash('social_msg', 'Social link updated.');
        $this->redirect('/admin/social');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        SocialLink::delete((int)$req->params['id']);
        Session::flash('social_msg', 'Social link deleted.');
        $this->redirect('/admin/social');
    }

    private function collect(Request $req): array
    {
        return [
            'platform'   => trim((string)($req->post['platform'] ?? '')),
            'label'      => trim((string)($req->post['label'] ?? '')) ?: null,
            'url'        => trim((string)($req->post['url'] ?? '')),
            'icon'       => trim((string)($req->post['icon'] ?? '')) ?: null,
            'is_active'  => isset($req->post['is_active']) ? 1 : 0,
            'sort_order' => (int)($req->post['sort_order'] ?? 0),
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'platform' => 'required|string|max:60',
            'url'      => 'required|url|max:255',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
