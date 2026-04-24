<?php /** @var string $content */ /** @var string $title */ ?>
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
<div class="auth-shell">
  <?= $content ?>
</div>
</body>
</html>
