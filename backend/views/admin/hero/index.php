<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">Hero Section</h2>
    <a class="btn primary" href="/admin/hero/create">+ New hero</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No hero entries yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th></th><th>Headline</th><th>CTA</th><th>Active</th><th>Updated</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>
            <?php if (!empty($r['background_image'])): ?>
              <img class="thumb" src="/uploads/<?= \App\View::e($r['background_image']) ?>" alt="<?= \App\View::e($r['background_alt']) ?>">
            <?php else: ?>
              <div class="thumb" style="display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:11px;">no img</div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= \App\View::e($r['headline']) ?></strong>
            <?php if (!empty($r['subheadline'])): ?><br><span style="color:var(--muted);"><?= \App\View::e($r['subheadline']) ?></span><?php endif; ?>
          </td>
          <td><?= \App\View::e($r['cta_label']) ?></td>
          <td><?= ((int)$r['is_active'] === 1) ? '<span style="color:var(--success);">●</span>' : '<span style="color:var(--muted);">○</span>' ?></td>
          <td><?= \App\View::e($r['updated_at']) ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/hero/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/hero/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this hero?');" style="display:inline;">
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
