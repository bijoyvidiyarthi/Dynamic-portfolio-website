<?php /** @var array $rows */ /** @var ?string $flash */ ?>
<?php if ($flash): ?><div class="flash success"><?= \App\View::e($flash) ?></div><?php endif; ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 style="margin:0;">SEO Settings</h2>
    <a class="btn primary" href="/admin/seo/create">+ New entry</a>
  </div>
  <?php if (!$rows): ?>
    <p style="color:var(--muted);">No SEO entries yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Page Key</th><th>Meta Title</th><th>Meta Description</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><code><?= \App\View::e($r['page_key']) ?></code></td>
          <td><?= \App\View::e($r['meta_title']) ?></td>
          <td style="color:var(--muted);max-width:340px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= \App\View::e($r['meta_description']) ?></td>
          <td>
            <div class="row-actions">
              <a class="btn sm" href="/admin/seo/<?= (int)$r['id'] ?>/edit">Edit</a>
              <form method="post" action="/admin/seo/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this entry?');" style="display:inline;">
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
