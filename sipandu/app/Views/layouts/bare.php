<!doctype html>
<html lang="id">
<head><?php partial('head', ['title' => $title ?? null]) ?></head>
<body class="page"><?= $content ?><?php partial('toasts') ?></body>
</html>
