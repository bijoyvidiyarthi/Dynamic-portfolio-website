<?php
/** @var string $content */
/** @var string $title */
/** @var string $active */
$nav = [
  ['key' => 'dashboard', 'label' => 'Dashboard',    'href' => '/admin'],
  ['key' => 'profile',   'label' => 'Profile',      'href' => '/admin/profile'],
  ['key' => 'hero',      'label' => 'Hero Section', 'href' => '/admin/hero'],
  ['key' => 'projects',  'label' => 'Projects',     'href' => '/admin/projects'],
  ['key' => 'skills',    'label' => 'Skills',       'href' => '/admin/skills'],
  ['key' => 'education', 'label' => 'Education',    'href' => '/admin/education'],
  ['key' => 'social',    'label' => 'Social Links', 'href' => '/admin/social'],
  ['key' => 'seo',       'label' => 'SEO Settings', 'href' => '/admin/seo'],
];
$user = \App\Auth::user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= \App\View::e($title ?? 'Admin') ?> · Anik Sen Portfolio</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="/admin.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand"><span class="dot"></span> Anik Sen CMS</div>
    <div class="section">Manage</div>
    <nav class="nav">
      <?php foreach ($nav as $item): ?>
        <a href="<?= \App\View::e($item['href']) ?>" class="<?= ($active ?? '') === $item['key'] ? 'active' : '' ?>"><?= \App\View::e($item['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="section">Account</div>
    <nav class="nav">
      <a href="/api/summary" target="_blank">View API</a>
      <form method="post" action="/admin/logout" style="margin:6px 0 0;">
        <input type="hidden" name="_csrf" value="<?= \App\View::e(\App\Csrf::token()) ?>">
        <button class="btn sm danger" type="submit" style="width:100%;justify-content:center;">Sign out</button>
      </form>
    </nav>
  </aside>
  <main class="main">
    <div class="topbar">
      <h1><?= \App\View::e($title ?? '') ?></h1>
      <div class="meta">Signed in as <strong><?= \App\View::e($user['display_name'] ?? $user['username'] ?? 'admin') ?></strong></div>
    </div>
    <?= $content ?>
  </main>
</div>
</body>
</html>
