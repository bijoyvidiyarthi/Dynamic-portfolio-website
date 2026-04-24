<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Models\Education;
use App\Request;
use App\Session;
use App\Validator;

final class EducationController extends Controller
{
    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/education/index', [
            'title' => 'Education', 'active' => 'education',
            'rows' => Education::all(), 'flash' => Session::flash('education_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/education/form', [
            'title' => 'Create Education', 'active' => 'education',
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
            $this->view->send('admin/education/form', [
                'title' => 'Create Education', 'active' => 'education',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Education::create($data);
        Session::flash('education_msg', 'Education entry created.');
        $this->redirect('/admin/education');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Education::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/education'); }
        $this->view->send('admin/education/form', [
            'title' => 'Edit Education', 'active' => 'education',
            'row' => $row, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        if (!Education::find($id)) { $this->redirect('/admin/education'); }

        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/education/form', [
                'title' => 'Edit Education', 'active' => 'education',
                'row' => array_merge($data, ['id' => $id]), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }
        Education::update($id, $data);
        Session::flash('education_msg', 'Education entry updated.');
        $this->redirect('/admin/education');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        Education::delete((int)$req->params['id']);
        Session::flash('education_msg', 'Education entry deleted.');
        $this->redirect('/admin/education');
    }

    private function collect(Request $req): array
    {
        return [
            'degree'         => trim((string)($req->post['degree'] ?? '')),
            'institution'    => trim((string)($req->post['institution'] ?? '')),
            'field_of_study' => trim((string)($req->post['field_of_study'] ?? '')) ?: null,
            'year_start'     => trim((string)($req->post['year_start'] ?? '')) ?: null,
            'year_end'       => trim((string)($req->post['year_end'] ?? '')) ?: null,
            'grade'          => trim((string)($req->post['grade'] ?? '')) ?: null,
            'description'    => trim((string)($req->post['description'] ?? '')) ?: null,
            'sort_order'     => (int)($req->post['sort_order'] ?? 0),
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'degree'      => 'required|string|max:180',
            'institution' => 'required|string|max:180',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
