<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\Hero;
use App\Request;
use App\Session;
use App\Uploader;
use App\Validator;

final class HeroController extends Controller
{
    public function __construct(private Uploader $uploader)
    {
        parent::__construct();
    }

    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/hero/index', [
            'title'  => 'Hero Section',
            'active' => 'hero',
            'rows'   => Hero::all(),
            'flash'  => Session::flash('hero_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/hero/form', [
            'title'  => 'Create Hero',
            'active' => 'hero',
            'row'    => null,
            'csrf'   => Csrf::token(),
            'errors' => [],
        ]);
    }

    public function store(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);

        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/hero/form', [
                'title'  => 'Create Hero',
                'active' => 'hero',
                'row'    => $data,
                'csrf'   => Csrf::token(),
                'errors' => $errors,
            ]);
            return;
        }

        $bg = $this->uploader->moveSingle($req->files['background_image'] ?? [], 'hero');
        if ($bg) $data['background_image'] = $bg;

        Hero::create($data);
        Session::flash('hero_msg', 'Hero created.');
        $this->redirect('/admin/hero');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Hero::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/hero'); }
        $this->view->send('admin/hero/form', [
            'title'  => 'Edit Hero',
            'active' => 'hero',
            'row'    => $row,
            'csrf'   => Csrf::token(),
            'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        $existing = Hero::find($id);
        if (!$existing) { $this->redirect('/admin/hero'); }

        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $data['id'] = $id;
            $this->view->send('admin/hero/form', [
                'title' => 'Edit Hero', 'active' => 'hero',
                'row' => array_merge($existing, $data), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }

        $bg = $this->uploader->moveSingle($req->files['background_image'] ?? [], 'hero');
        if ($bg) {
            $this->uploader->deleteRelative($existing['background_image'] ?? null);
            $data['background_image'] = $bg;
        }

        Hero::update($id, $data);
        Session::flash('hero_msg', 'Hero updated.');
        $this->redirect('/admin/hero');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        $row = Hero::find($id);
        if ($row) {
            $this->uploader->deleteRelative($row['background_image'] ?? null);
            Hero::delete($id);
            Session::flash('hero_msg', 'Hero deleted.');
        }
        $this->redirect('/admin/hero');
    }

    private function collect(Request $req): array
    {
        return [
            'headline'         => trim((string)($req->post['headline'] ?? '')),
            'subheadline'      => trim((string)($req->post['subheadline'] ?? '')) ?: null,
            'tagline'          => trim((string)($req->post['tagline'] ?? '')) ?: null,
            'background_alt'   => trim((string)($req->post['background_alt'] ?? '')) ?: null,
            'cta_label'        => trim((string)($req->post['cta_label'] ?? '')) ?: null,
            'cta_url'          => trim((string)($req->post['cta_url'] ?? '')) ?: null,
            'is_active'        => isset($req->post['is_active']) ? 1 : 0,
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'headline'    => 'required|string|max:160',
            'subheadline' => 'string|max:255',
            'tagline'     => 'string|max:255',
            'cta_url'     => 'string|max:255',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
