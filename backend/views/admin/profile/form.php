<?php /** @var array $row */ /** @var string $csrf */ /** @var array $errors */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<form class="card" method="post" action="/admin/profile" enctype="multipart/form-data">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Full name *</label>
      <input type="text" name="full_name" value="<?= \App\View::e($row['full_name'] ?? '') ?>" required>
      <?php if (!empty($errors['full_name'])): ?><span class="err"><?= \App\View::e($errors['full_name']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Profession / Title</label>
      <input type="text" name="profession" value="<?= \App\View::e($row['profession'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Email</label>
      <input type="email" name="email" value="<?= \App\View::e($row['email'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Phone</label>
      <input type="text" name="phone" value="<?= \App\View::e($row['phone'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Location</label>
      <input type="text" name="location" value="<?= \App\View::e($row['location'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Years of experience</label>
      <input type="number" name="years_experience" value="<?= \App\View::e((string)($row['years_experience'] ?? '')) ?>" min="0">
    </div>
    <div class="field full">
      <label>Short intro (one-line)</label>
      <input type="text" name="short_intro" value="<?= \App\View::e($row['short_intro'] ?? '') ?>" maxlength="255">
    </div>
    <div class="field full">
      <label>Bio (long form)</label>
      <textarea name="bio" rows="6"><?= \App\View::e($row['bio'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>Resume URL</label>
      <input type="text" name="resume_url" value="<?= \App\View::e($row['resume_url'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Avatar image</label>
      <input type="file" name="avatar" accept="image/*">
      <?php if (!empty($row['avatar'])): ?>
        <span class="hint">Current: <a href="/uploads/<?= \App\View::e($row['avatar']) ?>" target="_blank"><?= \App\View::e($row['avatar']) ?></a></span>
      <?php endif; ?>
    </div>
    <div class="field full">
      <label>Avatar alt text (SEO)</label>
      <input type="text" name="avatar_alt" value="<?= \App\View::e($row['avatar_alt'] ?? '') ?>">
    </div>
  </div>
  <div class="form-actions">
    <button class="btn primary" type="submit">Save profile</button>
  </div>
</form>
