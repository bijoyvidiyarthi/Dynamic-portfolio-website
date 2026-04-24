<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">Skills</h2>
    <a class="btn primary" href="/admin/skills/create">+ New skill</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No skills yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Name</th><th>Category</th><th>Proficiency</th><th>Order</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= \App\View::e($r['name']) ?></strong></td>
          <td><?= \App\View::e($r['category']) ?></td>
          <td><?= (int)$r['proficiency'] ?>%</td>
          <td><?= (int)$r['sort_order'] ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/skills/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/skills/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this skill?');" style="display:inline;">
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
