<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/skills/' . (int)$row['id'] : '/admin/skills';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Name *</label>
      <input type="text" name="name" value="<?= \App\View::e($row['name'] ?? '') ?>" required>
      <?php if (!empty($errors['name'])): ?><span class="err"><?= \App\View::e($errors['name']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Category</label>
      <input type="text" name="category" value="<?= \App\View::e($row['category'] ?? '') ?>" placeholder="Frontend, 3D, Backend…">
    </div>
    <div class="field">
      <label>Proficiency (0-100)</label>
      <input type="number" name="proficiency" value="<?= \App\View::e((string)($row['proficiency'] ?? 80)) ?>" min="0" max="100">
    </div>
    <div class="field">
      <label>Sort order</label>
      <input type="number" name="sort_order" value="<?= \App\View::e((string)($row['sort_order'] ?? 0)) ?>">
    </div>
    <div class="field">
      <label>Icon (emoji or short text)</label>
      <input type="text" name="icon" value="<?= \App\View::e($row['icon'] ?? '') ?>" maxlength="120">
    </div>
    <div class="field full">
      <label>Description</label>
      <textarea name="description" rows="2" maxlength="255"><?= \App\View::e($row['description'] ?? '') ?></textarea>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/skills">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?> skill</button>
  </div>
</form>
