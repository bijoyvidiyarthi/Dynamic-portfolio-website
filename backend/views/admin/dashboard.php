<?php /** @var array $stats */ /** @var array $latestProjects */ ?>
<div class="cards-grid">
  <div class="stat"><div class="num"><?= (int)$stats['projects'] ?></div><div class="label">Projects</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['skills'] ?></div><div class="label">Skills</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['education'] ?></div><div class="label">Education</div></div>
  <div class="stat"><div class="num"><?= (int)$stats['social'] ?></div><div class="label">Social Links</div></div>
</div>
<div class="card" style="margin-top:18px;">
  <h2>Recently updated projects</h2>
  <?php if (!$latestProjects): ?>
    <p style="color:var(--muted);">No projects yet. <a href="/admin/projects/create">Add one</a>.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Title</th><th>Category</th><th>Updated</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($latestProjects as $p): ?>
          <tr>
            <td><?= \App\View::e($p['title']) ?></td>
            <td><?= \App\View::e($p['category']) ?></td>
            <td><?= \App\View::e($p['updated_at']) ?></td>
            <td><a class="btn sm" href="/admin/projects/<?= (int)$p['id'] ?>/edit">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<div class="card">
  <h2>Quick actions</h2>
  <p>
    <a class="btn" href="/admin/projects/create">+ New project</a>
    <a class="btn" href="/admin/skills/create">+ New skill</a>
    <a class="btn" href="/admin/profile">Edit profile</a>
    <a class="btn" href="/api/summary" target="_blank">View API summary</a>
  </p>
</div>
