<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">Projects</h2>
    <a class="btn primary" href="/admin/projects/create">+ New project</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No projects yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th></th><th>Title</th><th>Slug</th><th>Category</th><th>Featured</th><th>Updated</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>
            <?php if (!empty($r['image'])): ?>
              <img class="thumb" src="/uploads/<?= \App\View::e($r['image']) ?>" alt="<?= \App\View::e($r['image_alt']) ?>">
            <?php else: ?>
              <div class="thumb" style="display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:11px;">no img</div>
            <?php endif; ?>
          </td>
          <td><strong><?= \App\View::e($r['title']) ?></strong></td>
          <td><code><?= \App\View::e($r['slug']) ?></code></td>
          <td><?= \App\View::e($r['category']) ?></td>
          <td><?= ((int)$r['is_featured'] === 1) ? '<span style="color:var(--success);">★</span>' : '' ?></td>
          <td><?= \App\View::e($r['updated_at']) ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/projects/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/projects/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this project?');" style="display:inline;">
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
