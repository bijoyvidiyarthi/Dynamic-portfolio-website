<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Education;
use App\Models\Hero;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Seo;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Request;
use App\Response;

/**
 * Public read-only JSON API consumed by the React/Three.js frontend.
 * Image paths are returned with the public uploads URL prefixed.
 */
final class ApiController extends Controller
{
    public function __construct(private string $uploadsPublicUrl)
    {
        parent::__construct();
    }

    public function profile(Request $req): void
    {
        Response::json(['data' => $this->withImage(Profile::get(), ['avatar'])]);
    }

    public function hero(Request $req): void
    {
        Response::json(['data' => $this->withImage(Hero::active(), ['background_image'])]);
    }

    public function projects(Request $req): void
    {
        $cat = isset($req->query['category']) ? (string)$req->query['category'] : null;
        $rows = Project::all($cat);
        Response::json([
            'data' => array_map(fn ($r) => $this->withImage($r, ['image']), $rows),
            'categories' => Project::categories(),
        ]);
    }

    public function project(Request $req): void
    {
        $row = Project::findBySlug((string)($req->params['slug'] ?? ''));
        if (!$row) { Response::json(['error' => 'Not found'], 404); return; }
        Response::json(['data' => $this->withImage($row, ['image'])]);
    }

    public function skills(Request $req): void
    {
        Response::json(['data' => Skill::all()]);
    }

    public function education(Request $req): void
    {
        Response::json(['data' => Education::all()]);
    }

    public function social(Request $req): void
    {
        Response::json(['data' => SocialLink::all(true)]);
    }

    public function seo(Request $req): void
    {
        $key = (string)($req->params['key'] ?? '');
        if ($key !== '') {
            $row = Seo::findByKey($key);
            if (!$row) { Response::json(['error' => 'Not found'], 404); return; }
            Response::json(['data' => $row]);
            return;
        }
        Response::json(['data' => Seo::all()]);
    }

    /**
     * Aggregate endpoint — handy for the React frontend so it can hydrate the whole site in one call.
     */
    public function summary(Request $req): void
    {
        Response::json([
            'data' => [
                'profile'   => $this->withImage(Profile::get(), ['avatar']),
                'hero'      => $this->withImage(Hero::active(), ['background_image']),
                'projects'  => array_map(fn ($r) => $this->withImage($r, ['image']), Project::all()),
                'categories'=> Project::categories(),
                'skills'    => Skill::all(),
                'education' => Education::all(),
                'social'    => SocialLink::all(true),
                'seo'       => Seo::all(),
            ],
        ]);
    }

    private function withImage(?array $row, array $fields): ?array
    {
        if ($row === null) return null;
        foreach ($fields as $f) {
            if (!empty($row[$f])) {
                $row[$f . '_url'] = rtrim($this->uploadsPublicUrl, '/') . '/' . ltrim((string)$row[$f], '/');
            } else {
                $row[$f . '_url'] = null;
            }
        }
        return $row;
    }
}
