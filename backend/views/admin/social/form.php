<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/social/' . (int)$row['id'] : '/admin/social';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Platform *</label>
      <input type="text" name="platform" value="<?= \App\View::e($row['platform'] ?? '') ?>" required placeholder="GitHub, LinkedIn…">
      <?php if (!empty($errors['platform'])): ?><span class="err"><?= \App\View::e($errors['platform']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Label (display text)</label>
      <input type="text" name="label" value="<?= \App\View::e($row['label'] ?? '') ?>">
    </div>
    <div class="field full">
      <label>URL *</label>
      <input type="url" name="url" value="<?= \App\View::e($row['url'] ?? '') ?>" required>
      <?php if (!empty($errors['url'])): ?><span class="err"><?= \App\View::e($errors['url']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Icon (emoji or short text)</label>
      <input type="text" name="icon" value="<?= \App\View::e($row['icon'] ?? '') ?>" maxlength="120">
    </div>
    <div class="field">
      <label>Sort order</label>
      <input type="number" name="sort_order" value="<?= \App\View::e((string)($row['sort_order'] ?? 0)) ?>">
    </div>
    <div class="field full">
      <label class="checkbox"><input type="checkbox" name="is_active" value="1" <?= (!isset($row['is_active']) || (int)$row['is_active'] === 1) ? 'checked' : '' ?>> Visible on public site</label>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/social">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?> link</button>
  </div>
</form>
