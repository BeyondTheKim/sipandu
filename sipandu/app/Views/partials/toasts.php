<div class="toasts no-print" role="status" aria-live="polite">
<?php foreach (take_flash() as [$type, $msg]): ?>
  <div class="toast toast-<?= e($type) ?>" x-data="{show:true}" x-show="show" x-transition x-init="setTimeout(()=>show=false,6000)">
    <span><?= e($msg) ?></span><button type="button" @click="show=false" aria-label="Tutup">×</button>
  </div>
<?php endforeach ?>
</div>
