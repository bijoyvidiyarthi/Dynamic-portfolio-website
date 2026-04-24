<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">Education</h2>
    <a class="btn primary" href="/admin/education/create">+ New entry</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No education entries yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Institution</th><th>Degree</th><th>Field</th><th>Years</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= \App\View::e($r['institution']) ?></strong></td>
          <td><?= \App\View::e($r['degree']) ?></td>
          <td><?= \App\View::e($r['field_of_study']) ?></td>
          <td><?= \App\View::e($r['year_start']) ?> – <?= \App\View::e($r['year_end'] ?: 'Present') ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/education/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/education/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this entry?');" style="display:inline;">
                <input type="hidden" name="_csrf" value="<?= \App\View::e(\App\Csrf::token()) ?>">
                <button class="btn sm danger" type="submit">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
