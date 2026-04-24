<?php /** @var string $csrf */ /** @var ?string $error */ /** @var string $username */ ?>
<form class="auth-card" method="post" action="/admin/login" autocomplete="off">
  <h1>Admin sign-in</h1>
  <p class="sub">Manage portfolio content</p>
  <?php if (!empty($error)): ?>
    <div class="flash error"><?= \App\View::e($error) ?></div>
  <?php endif; ?>
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="field">
    <label>Username or email</label>
    <input type="text" name="username" value="<?= \App\View::e($username) ?>" required autofocus>
  </div>
  <div class="field">
    <label>Password</label>
    <input type="password" name="password" required>
  </div>
  <button class="btn primary" type="submit">Sign in</button>
  <div class="hint">Default: <code>admin</code> / <code>ChangeMe123!</code></div>
</form>
