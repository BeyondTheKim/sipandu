<?php $ro = !empty($c['readonly']); $pk = $c['pk']; ?>
<?php if (!$ro): ?>
<form method="post" action="<?= url("/admin/data/$type" . ($edit ? '/' . (int)$edit[$pk] : '')) ?>" class="card form mb-6" data-loading>
  <h2 class="h2"><?= $edit ? 'Ubah data' : 'Tambah data' ?></h2><?= Csrf::field() ?>
  <div class="grid gap-4 md:grid-cols-2">
  <?php foreach ($c['fields'] as $k => [$label, $kind, $arg, $req]): $val = old($k, $edit[$k] ?? ''); ?>
    <div class="grid content-start gap-1"><label for="<?= $k ?>"><?= e($label) ?></label>
    <?php if ($kind === 'text'): ?><input id="<?= $k ?>" name="<?= $k ?>" maxlength="<?= $arg ?>" value="<?= e($val) ?>" <?= $req ? 'required' : '' ?>>
    <?php else: ?><select id="<?= $k ?>" name="<?= $k ?>" required><option value="">Pilih</option><?php foreach ($options[$k] as $v => $l): ?><option value="<?= e($v) ?>" <?= $val === (string)$v ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach ?></select><?php endif ?>
    <?= error($k) ?></div>
  <?php endforeach ?>
  </div>
  <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><?php if ($edit): ?><a class="btn btn-ghost" href="<?= url("/admin/data/$type") ?>">Batal</a><?php endif ?></div>
</form>
<?php else: ?><p class="notice">Alur aplikasi bergantung pada status ini, sehingga hanya dapat dilihat.</p><?php endif ?>
<section class="card" x-data="{del:null}">
  <form method="get" action="<?= url("/admin/data/$type") ?>" class="mb-4 flex gap-2"><input name="q" value="<?= e($q) ?>" placeholder="Cari" aria-label="Cari" maxlength="60"><button class="btn btn-ghost">Cari</button></form>
  <p class="mb-2 text-muted"><?= (int)$total ?> data</p>
  <?php if (!$rows): ?><p class="empty">Belum ada data.</p><?php else: ?>
  <table class="table"><thead><tr><?php foreach ($c['fields'] as [$label]): ?><th><?= e($label) ?></th><?php endforeach ?><?php if (!$ro): ?><th>Aksi</th><?php endif ?></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr>
      <?php foreach ($c['fields'] as $k => [$label, $kind]): ?><td data-label="<?= e($label) ?>"><?= e($kind === 'text' ? ($row[$k] ?: '-') : ($options[$k][$row[$k]] ?? '-')) ?></td><?php endforeach ?>
      <?php if (!$ro): ?><td data-label="Aksi"><span class="flex gap-3"><a class="link" href="<?= e(url("/admin/data/$type", ['ubah' => $row[$pk]])) ?>">Ubah</a><button type="button" class="link danger" @click="del='<?= url("/admin/data/$type/" . (int)$row[$pk] . '/hapus') ?>'">Hapus</button></span></td><?php endif ?>
    </tr><?php endforeach ?>
  </tbody></table><?php endif ?>
  <?php partial('pagination', ['page' => $page, 'pages' => $pages, 'path' => "/admin/data/$type", 'params' => ['q' => $q]]) ?>
  <?php if (!$ro): ?>
  <div class="modal" x-show="del" x-cloak @keydown.escape.window="del=null" role="dialog" aria-modal="true" aria-labelledby="hapus">
    <form method="post" :action="del"><?= Csrf::field() ?><p id="hapus" class="h2">Hapus data ini?</p><p class="my-3">Data yang masih dipakai tidak akan terhapus.</p><button class="btn btn-primary">Hapus</button> <button type="button" class="btn btn-ghost" @click="del=null">Batal</button></form>
  </div><?php endif ?>
</section>
