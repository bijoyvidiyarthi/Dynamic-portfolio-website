<?php
declare(strict_types=1);

/**
 * Front controller for the PHP backend.
 *  - Static files under /uploads are served directly (also handled by .htaccess on Apache).
 *  - Everything else flows through the Router.
 */

$BACKEND_ROOT = dirname(__DIR__);
require_once $BACKEND_ROOT . '/classes/Autoloader.php';
\App\Autoloader::register($BACKEND_ROOT);

$config = require $BACKEND_ROOT . '/config/config.php';
date_default_timezone_set($config['app']['timezone']);

if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

\App\Database::init($config['db']);
\App\Session::start($config['app']);

$APP_VIEW = new \App\View($BACKEND_ROOT . '/views');
$uploader = new \App\Uploader($config['uploads'], $config['paths']['uploads']);

$request = new \App\Request();
$router  = new \App\Router();

/* ------- Global middleware: CORS for the API ------- */
$router->use(function (\App\Request $req, callable $next) use ($config) {
    if (str_starts_with($req->path, '/api')) {
        header('Access-Control-Allow-Origin: ' . implode(',', $config['cors']['allowed_origins']));
        header('Access-Control-Allow-Methods: ' . implode(',', $config['cors']['allowed_methods']));
        header('Access-Control-Allow-Headers: ' . implode(',', $config['cors']['allowed_headers']));
        header('Access-Control-Max-Age: 600');
        if ($req->method === 'OPTIONS') { http_response_code(204); return; }
    }
    $next();
});

/* ------- Public site landing (small redirect to React frontend on port 5000) ------- */
$router->get('/', function () {
    \App\Response::html('<!doctype html><meta charset="utf-8"><title>Anik Sen Portfolio — Backend</title>'
        . '<style>body{font-family:system-ui,sans-serif;background:#0b0b0c;color:#e7e7ea;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}'
        . '.card{max-width:640px;padding:32px;border:1px solid #2a2a2e;border-radius:12px;background:#141417}'
        . 'h1{margin:0 0 12px;font-size:22px} a{color:#7c9cff;text-decoration:none} a:hover{text-decoration:underline}'
        . 'code{background:#1f1f23;padding:2px 6px;border-radius:4px}</style>'
        . '<div class="card"><h1>Anik Sen Portfolio — PHP Backend</h1>'
        . '<p>This is the PHP+MySQL backend that powers the React/Three.js public site.</p>'
        . '<ul>'
        . '<li>Public site (React): <a href="/">port 5000 preview</a></li>'
        . '<li>Admin panel: <a href="/admin">/admin</a></li>'
        . '<li>API summary: <a href="/api/summary">/api/summary</a></li>'
        . '</ul></div>');
});

/* ------- Auth ------- */
$auth = new \App\Controllers\AuthController();
$router->get ('/admin/login',  fn ($r) => $auth->showLogin($r));
$router->post('/admin/login',  fn ($r) => $auth->login($r));
$router->post('/admin/logout', fn ($r) => $auth->logout($r));

/* ------- Admin dashboard + CRUD ------- */
$dashboard  = new \App\Controllers\DashboardController();
$hero       = new \App\Controllers\HeroController($uploader);
$profile    = new \App\Controllers\ProfileController($uploader);
$projects   = new \App\Controllers\ProjectController($uploader);
$skills     = new \App\Controllers\SkillController();
$education  = new \App\Controllers\EducationController();
$social     = new \App\Controllers\SocialLinkController();
$seo        = new \App\Controllers\SeoController();

$router->get('/admin', fn ($r) => $dashboard->index($r));

$router->get ('/admin/profile',        fn ($r) => $profile->edit($r));
$router->post('/admin/profile',        fn ($r) => $profile->save($r));

$router->get ('/admin/hero',           fn ($r) => $hero->index($r));
$router->get ('/admin/hero/create',    fn ($r) => $hero->create($r));
$router->post('/admin/hero',           fn ($r) => $hero->store($r));
$router->get ('/admin/hero/:id/edit',  fn ($r) => $hero->edit($r));
$router->post('/admin/hero/:id',       fn ($r) => $hero->update($r));
$router->post('/admin/hero/:id/delete',fn ($r) => $hero->delete($r));

$router->get ('/admin/projects',          fn ($r) => $projects->index($r));
$router->get ('/admin/projects/create',   fn ($r) => $projects->create($r));
$router->post('/admin/projects',          fn ($r) => $projects->store($r));
$router->get ('/admin/projects/:id/edit', fn ($r) => $projects->edit($r));
$router->post('/admin/projects/:id',      fn ($r) => $projects->update($r));
$router->post('/admin/projects/:id/delete',fn ($r) => $projects->delete($r));

$router->get ('/admin/skills',           fn ($r) => $skills->index($r));
$router->get ('/admin/skills/create',    fn ($r) => $skills->create($r));
$router->post('/admin/skills',           fn ($r) => $skills->store($r));
$router->get ('/admin/skills/:id/edit',  fn ($r) => $skills->edit($r));
$router->post('/admin/skills/:id',       fn ($r) => $skills->update($r));
$router->post('/admin/skills/:id/delete',fn ($r) => $skills->delete($r));

$router->get ('/admin/education',           fn ($r) => $education->index($r));
$router->get ('/admin/education/create',    fn ($r) => $education->create($r));
$router->post('/admin/education',           fn ($r) => $education->store($r));
$router->get ('/admin/education/:id/edit',  fn ($r) => $education->edit($r));
$router->post('/admin/education/:id',       fn ($r) => $education->update($r));
$router->post('/admin/education/:id/delete',fn ($r) => $education->delete($r));

$router->get ('/admin/social',           fn ($r) => $social->index($r));
$router->get ('/admin/social/create',    fn ($r) => $social->create($r));
$router->post('/admin/social',           fn ($r) => $social->store($r));
$router->get ('/admin/social/:id/edit',  fn ($r) => $social->edit($r));
$router->post('/admin/social/:id',       fn ($r) => $social->update($r));
$router->post('/admin/social/:id/delete',fn ($r) => $social->delete($r));

$router->get ('/admin/seo',           fn ($r) => $seo->index($r));
$router->get ('/admin/seo/create',    fn ($r) => $seo->create($r));
$router->post('/admin/seo',           fn ($r) => $seo->store($r));
$router->get ('/admin/seo/:id/edit',  fn ($r) => $seo->edit($r));
$router->post('/admin/seo/:id',       fn ($r) => $seo->update($r));
$router->post('/admin/seo/:id/delete',fn ($r) => $seo->delete($r));

/* ------- Public JSON API ------- */
$api = new \App\Controllers\ApiController($config['uploads']['public_url']);
$router->any('/api/profile',         fn ($r) => $api->profile($r));
$router->any('/api/hero',            fn ($r) => $api->hero($r));
$router->any('/api/projects',        fn ($r) => $api->projects($r));
$router->any('/api/projects/:slug',  fn ($r) => $api->project($r));
$router->any('/api/skills',          fn ($r) => $api->skills($r));
$router->any('/api/education',       fn ($r) => $api->education($r));
$router->any('/api/social',          fn ($r) => $api->social($r));
$router->any('/api/seo',             fn ($r) => $api->seo($r));
$router->any('/api/seo/:key',        fn ($r) => $api->seo($r));
$router->any('/api/summary',         fn ($r) => $api->summary($r));

$router->dispatch($request);
