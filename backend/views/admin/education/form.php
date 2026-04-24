<?php /** @var ?array $row */ /** @var string $csrf */ /** @var array $errors */
$row = $row ?: [];
$isEdit = !empty($row['id']);
$action = $isEdit ? '/admin/education/' . (int)$row['id'] : '/admin/education';
?>
<form class="card" method="post" action="<?= \App\View::e($action) ?>">
  <input type="hidden" name="_csrf" value="<?= \App\View::e($csrf) ?>">
  <div class="form-grid">
    <div class="field">
      <label>Degree *</label>
      <input type="text" name="degree" value="<?= \App\View::e($row['degree'] ?? '') ?>" required>
      <?php if (!empty($errors['degree'])): ?><span class="err"><?= \App\View::e($errors['degree']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Institution *</label>
      <input type="text" name="institution" value="<?= \App\View::e($row['institution'] ?? '') ?>" required>
      <?php if (!empty($errors['institution'])): ?><span class="err"><?= \App\View::e($errors['institution']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label>Field of study</label>
      <input type="text" name="field_of_study" value="<?= \App\View::e($row['field_of_study'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Grade / Result</label>
      <input type="text" name="grade" value="<?= \App\View::e($row['grade'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Start year</label>
      <input type="text" name="year_start" value="<?= \App\View::e($row['year_start'] ?? '') ?>" maxlength="20">
    </div>
    <div class="field">
      <label>End year (blank = Present)</label>
      <input type="text" name="year_end" value="<?= \App\View::e($row['year_end'] ?? '') ?>" maxlength="20">
    </div>
    <div class="field">
      <label>Sort order</label>
      <input type="number" name="sort_order" value="<?= \App\View::e((string)($row['sort_order'] ?? 0)) ?>">
    </div>
    <div class="field full">
      <label>Description</label>
      <textarea name="description" rows="3"><?= \App\View::e($row['description'] ?? '') ?></textarea>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="/admin/education">Cancel</a>
    <button class="btn primary" type="submit"><?= $isEdit ? 'Update' : 'Create' ?></button>
  </div>
</form>
