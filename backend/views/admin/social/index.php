<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">Social Links</h2>
    <a class="btn primary" href="/admin/social/create">+ New link</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No social links yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Platform</th><th>URL</th><th>Visible</th><th>Order</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= \App\View::e($r['platform']) ?></strong></td>
          <td><a href="<?= \App\View::e($r['url']) ?>" target="_blank" rel="noopener"><?= \App\View::e($r['url']) ?></a></td>
          <td><?= ((int)$r['is_active'] === 1) ? '<span style="color:var(--success);">●</span>' : '<span style="color:var(--muted);">○</span>' ?></td>
          <td><?= (int)$r['sort_order'] ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/social/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/social/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this link?');" style="display:inline;">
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
