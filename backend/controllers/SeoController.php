<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\Seo;
use App\Request;
use App\Session;
use App\Validator;

final class SeoController extends Controller
{
    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/seo/index', [
            'title' => 'SEO Settings', 'active' => 'seo',
            'rows' => Seo::all(), 'flash' => Session::flash('seo_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/seo/form', [
            'title' => 'Create SEO Entry', 'active' => 'seo',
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
            $this->view->send('admin/seo/form', [
                'title' => 'Create SEO Entry', 'active' => 'seo',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Seo::create($data);
        Session::flash('seo_msg', 'SEO entry created.');
        $this->redirect('/admin/seo');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Seo::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/seo'); }
        $this->view->send('admin/seo/form', [
            'title' => 'Edit SEO Entry', 'active' => 'seo',
            'row' => $row, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        if (!Seo::find($id)) { $this->redirect('/admin/seo'); }
        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/seo/form', [
                'title' => 'Edit SEO Entry', 'active' => 'seo',
                'row' => array_merge($data, ['id' => $id]), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Seo::update($id, $data);
        Session::flash('seo_msg', 'SEO entry updated.');
        $this->redirect('/admin/seo');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        Seo::delete((int)$req->params['id']);
        Session::flash('seo_msg', 'SEO entry deleted.');
        $this->redirect('/admin/seo');
    }

    private function collect(Request $req): array
    {
        return [
            'page_key'         => trim((string)($req->post['page_key'] ?? '')),
            'meta_title'       => trim((string)($req->post['meta_title'] ?? '')),
            'meta_description' => trim((string)($req->post['meta_description'] ?? '')) ?: null,
            'meta_keywords'    => trim((string)($req->post['meta_keywords'] ?? '')) ?: null,
            'og_image'         => trim((string)($req->post['og_image'] ?? '')) ?: null,
            'canonical_url'    => trim((string)($req->post['canonical_url'] ?? '')) ?: null,
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'page_key'   => 'required|string|max:80',
            'meta_title' => 'required|string|max:180',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
