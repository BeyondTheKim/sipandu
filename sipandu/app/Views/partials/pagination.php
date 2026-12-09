<?php if ($pages > 1): ?>
<nav class="pagination" aria-label="Halaman">
  <?php if ($page > 1): ?><a class="btn btn-ghost" href="<?= e(url($path, $params + ['hal' => $page - 1])) ?>">Sebelumnya</a><?php else: ?><span></span><?php endif ?>
  <span class="text-sm text-muted">Halaman <?= $page ?> dari <?= $pages ?></span>
  <?php if ($page < $pages): ?><a class="btn btn-ghost" href="<?= e(url($path, $params + ['hal' => $page + 1])) ?>">Berikutnya</a><?php else: ?><span></span><?php endif ?>
</nav>
<?php endif ?>
