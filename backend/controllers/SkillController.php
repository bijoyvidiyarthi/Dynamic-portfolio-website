<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\Skill;
use App\Request;
use App\Session;
use App\Validator;

final class SkillController extends Controller
{
    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/skills/index', [
            'title' => 'Skills', 'active' => 'skills',
            'rows' => Skill::all(), 'flash' => Session::flash('skills_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/skills/form', [
            'title' => 'Create Skill', 'active' => 'skills',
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
            $this->view->send('admin/skills/form', [
                'title' => 'Create Skill', 'active' => 'skills',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Skill::create($data);
        Session::flash('skills_msg', 'Skill created.');
        $this->redirect('/admin/skills');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Skill::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/skills'); }
        $this->view->send('admin/skills/form', [
            'title' => 'Edit Skill', 'active' => 'skills',
            'row' => $row, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        $existing = Skill::find($id);
        if (!$existing) { $this->redirect('/admin/skills'); }

        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/skills/form', [
                'title' => 'Edit Skill', 'active' => 'skills',
                'row' => array_merge($existing, $data), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Skill::update($id, $data);
        Session::flash('skills_msg', 'Skill updated.');
        $this->redirect('/admin/skills');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        Skill::delete((int)$req->params['id']);
        Session::flash('skills_msg', 'Skill deleted.');
        $this->redirect('/admin/skills');
    }

    private function collect(Request $req): array
    {
        return [
            'name'        => trim((string)($req->post['name'] ?? '')),
            'category'    => trim((string)($req->post['category'] ?? '')) ?: null,
            'icon'        => trim((string)($req->post['icon'] ?? '')) ?: null,
            'proficiency' => max(0, min(100, (int)($req->post['proficiency'] ?? 80))),
            'description' => trim((string)($req->post['description'] ?? '')) ?: null,
            'sort_order'  => (int)($req->post['sort_order'] ?? 0),
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'name' => 'required|string|max:120',
            'category' => 'string|max:80',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
