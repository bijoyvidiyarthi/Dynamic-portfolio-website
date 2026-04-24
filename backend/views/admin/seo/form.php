<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/seo/' . (int)$row['id'] : '/admin/seo';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Page key * <span class="hint">(home, projects, contact…)</span></label>
      <input type="text" name="page_key" value="<?= \App\View::e($row['page_key'] ?? '') ?>" required>
      <?php if (!empty($errors['page_key'])): ?><span class="err"><?= \App\View::e($errors['page_key']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Canonical URL</label>
      <input type="text" name="canonical_url" value="<?= \App\View::e($row['canonical_url'] ?? '') ?>">
    </div>
    <div class="field full">
      <label>Meta title *</label>
      <input type="text" name="meta_title" value="<?= \App\View::e($row['meta_title'] ?? '') ?>" required maxlength="180">
      <?php if (!empty($errors['meta_title'])): ?><span class="err"><?= \App\View::e($errors['meta_title']) ?></span><?php endif; ?>
    </div>
    <div class="field full">
      <label>Meta description</label>
      <textarea name="meta_description" rows="2" maxlength="320"><?= \App\View::e($row['meta_description'] ?? '') ?></textarea>
    </div>
    <div class="field full">
      <label>Meta keywords (comma-separated)</label>
      <input type="text" name="meta_keywords" value="<?= \App\View::e($row['meta_keywords'] ?? '') ?>" maxlength="320">
    </div>
    <div class="field full">
      <label>Open Graph image URL</label>
      <input type="text" name="og_image" value="<?= \App\View::e($row['og_image'] ?? '') ?>">
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/seo">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?></button>
  </div>
</form>
