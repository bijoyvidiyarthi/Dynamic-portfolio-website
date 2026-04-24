<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/projects/' . (int)$row['id'] : '/admin/projects';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>" enctype="multipart/form-data">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Title *</label>
      <input type="text" name="title" value="<?= \App\View::e($row['title'] ?? '') ?>" required>
      <?php if (!empty($errors['title'])): ?><span class="err"><?= \App\View::e($errors['title']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Slug (SEO URL) — leave blank to auto-generate</label>
      <input type="text" name="slug" value="<?= \App\View::e($row['slug'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Category *</label>
      <input type="text" name="category" value="<?= \App\View::e($row['category'] ?? '') ?>" required placeholder="Web, 3D, Branding…">
      <?php if (!empty($errors['category'])): ?><span class="err"><?= \App\View::e($errors['category']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Client</label>
      <input type="text" name="client" value="<?= \App\View::e($row['client'] ?? '') ?>">
    </div>
    <div class="field full">
      <label>Short description (card text)</label>
      <textarea name="short_description" rows="2" maxlength="255"><?= \App\View::e($row['short_description'] ?? '') ?></textarea>
    </div>
    <div class="field full">
      <label>Full description</label>
      <textarea name="description" rows="6"><?= \App\View::e($row['description'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>External / live URL</label>
      <input type="text" name="external_url" value="<?= \App\View::e($row['external_url'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Video URL</label>
      <input type="text" name="video_url" value="<?= \App\View::e($row['video_url'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Cover image</label>
      <input type="file" name="image" accept="image/*">
      <?php if (!empty($row['image'])): ?>
        <span class="hint">Current: <a href="/uploads/<?= \App\View::e($row['image']) ?>" target="_blank"><?= \App\View::e($row['image']) ?></a></span>
      <?php endif; ?>
    </div>
    <div class="field">
      <label>Image alt text (SEO)</label>
      <input type="text" name="image_alt" value="<?= \App\View::e($row['image_alt'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Sort order</label>
      <input type="number" name="sort_order" value="<?= \App\View::e((string)($row['sort_order'] ?? 0)) ?>">
    </div>
    <div class="field">
      <label class="checkbox" style="margin-top:24px;"><input type="checkbox" name="is_featured" value="1" <?= !empty($row['is_featured']) ? 'checked' : '' ?>> Featured project</label>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/projects">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?> project</button>
  </div>
</form>
