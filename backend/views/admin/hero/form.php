<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/hero/' . (int)$row['id'] : '/admin/hero';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>" enctype="multipart/form-data">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field full">
      <label>Headline *</label>
      <input type="text" name="headline" value="<?= \App\View::e($row['headline'] ?? '') ?>" required>
      <?php if (!empty($errors['headline'])): ?><span class="err"><?= \App\View::e($errors['headline']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Subheadline</label>
      <input type="text" name="subheadline" value="<?= \App\View::e($row['subheadline'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Tagline</label>
      <input type="text" name="tagline" value="<?= \App\View::e($row['tagline'] ?? '') ?>">
    </div>
    <div class="field">
      <label>CTA Label</label>
      <input type="text" name="cta_label" value="<?= \App\View::e($row['cta_label'] ?? '') ?>">
    </div>
    <div class="field">
      <label>CTA URL</label>
      <input type="text" name="cta_url" value="<?= \App\View::e($row['cta_url'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Background image</label>
      <input type="file" name="background_image" accept="image/*">
      <?php if (!empty($row['background_image'])): ?>
        <span class="hint">Current: <a href="/uploads/<?= \App\View::e($row['background_image']) ?>" target="_blank"><?= \App\View::e($row['background_image']) ?></a></span>
      <?php endif; ?>
    </div>
    <div class="field">
      <label>Background image alt text (SEO)</label>
      <input type="text" name="background_alt" value="<?= \App\View::e($row['background_alt'] ?? '') ?>">
    </div>
    <div class="field full">
      <label class="checkbox"><input type="checkbox" name="is_active" value="1" <?= (!isset($row['is_active']) || (int)$row['is_active'] === 1) ? 'checked' : '' ?>> Active</label>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/hero">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?> hero</button>
  </div>
</form>
