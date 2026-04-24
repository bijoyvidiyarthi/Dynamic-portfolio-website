<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Csrf;
use App\Helpers;
use App\Models\Project;
use App\Request;
use App\Session;
use App\Uploader;
use App\Validator;

final class ProjectController extends Controller
{
    public function __construct(private Uploader $uploader)
    {
        parent::__construct();
    }

    public function index(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/projects/index', [
            'title'  => 'Projects',
            'active' => 'projects',
            'rows'   => Project::all(),
            'flash'  => Session::flash('projects_msg'),
        ]);
    }

    public function create(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->view->send('admin/projects/form', [
            'title'  => 'Create Project',
            'active' => 'projects',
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
            $this->view->send('admin/projects/form', [
                'title' => 'Create Project', 'active' => 'projects',
                'row' => $data, 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }

        $data['slug'] = Helpers::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], 'projects');
        $img = $this->uploader->moveSingle($req->files['image'] ?? [], 'projects');
        if ($img) $data['image'] = $img;

        Project::create($data);
        Session::flash('projects_msg', 'Project created.');
        $this->redirect('/admin/projects');
    }

    public function edit(Request $req): void
    {
        $this->ensureAuthenticated();
        $row = Project::find((int)$req->params['id']);
        if (!$row) { $this->redirect('/admin/projects'); }
        $this->view->send('admin/projects/form', [
            'title' => 'Edit Project', 'active' => 'projects',
            'row' => $row, 'csrf' => Csrf::token(), 'errors' => [],
        ]);
    }

    public function update(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        $existing = Project::find($id);
        if (!$existing) { $this->redirect('/admin/projects'); }

        $data = $this->collect($req);
        $errors = $this->validate($data);
        if ($errors) {
            $this->view->send('admin/projects/form', [
                'title' => 'Edit Project', 'active' => 'projects',
                'row' => array_merge($existing, $data), 'csrf' => Csrf::token(), 'errors' => $errors,
            ]);
            return;
        }

        $data['slug'] = Helpers::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], 'projects', 'slug', $id);

        $img = $this->uploader->moveSingle($req->files['image'] ?? [], 'projects');
        if ($img) {
            $this->uploader->deleteRelative($existing['image'] ?? null);
            $data['image'] = $img;
        }

        Project::update($id, $data);
        Session::flash('projects_msg', 'Project updated.');
        $this->redirect('/admin/projects');
    }

    public function delete(Request $req): void
    {
        $this->ensureAuthenticated();
        $this->ensureCsrf($req);
        $id = (int)$req->params['id'];
        $row = Project::find($id);
        if ($row) {
            $this->uploader->deleteRelative($row['image'] ?? null);
            Project::delete($id);
            Session::flash('projects_msg', 'Project deleted.');
        }
        $this->redirect('/admin/projects');
    }

    private function collect(Request $req): array
    {
        return [
            'title'             => trim((string)($req->post['title'] ?? '')),
            'slug'              => trim((string)($req->post['slug'] ?? '')),
            'category'          => trim((string)($req->post['category'] ?? '')),
            'description'       => trim((string)($req->post['description'] ?? '')) ?: null,
            'short_description' => trim((string)($req->post['short_description'] ?? '')) ?: null,
            'image_alt'         => trim((string)($req->post['image_alt'] ?? '')) ?: null,
            'video_url'         => trim((string)($req->post['video_url'] ?? '')) ?: null,
            'external_url'      => trim((string)($req->post['external_url'] ?? '')) ?: null,
            'client'            => trim((string)($req->post['client'] ?? '')) ?: null,
            'is_featured'       => isset($req->post['is_featured']) ? 1 : 0,
            'sort_order'        => (int)($req->post['sort_order'] ?? 0),
        ];
    }

    private function validate(array $data): array
    {
        $v = new Validator($data, [
            'title'    => 'required|string|max:180',
            'category' => 'required|string|max:80',
            'video_url'    => 'string|max:255',
            'external_url' => 'string|max:255',
        ]);
        return $v->validate() ? [] : $v->firstErrors();
    }
}
