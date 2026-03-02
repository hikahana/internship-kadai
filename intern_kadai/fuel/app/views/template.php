<!doctype html>
<html lang="ja">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e(isset($title) ? $title : 'Diary') ?></title>
	<link rel="stylesheet" href="/assets/css/bootstrap.min.css">
	<style>
		body { background: #f6f4ef; color: #2d2a26; }
		.navbar { border-radius: 0; margin-bottom: 20px; }
		.panel-diary { border-left: 4px solid #c67f59; }
		.diary-meta { color: #6b645b; }
		.badge-soft { background: #e7d8c8; color: #6b4f3c; }
		.form-note { color: #8a8075; font-size: 12px; }
		.item-input { display: flex; gap: 8px; margin-bottom: 8px; }
		.item-input input { flex: 1; }
		.preview-box { background: #fff8ef; border: 1px dashed #c9b59f; padding: 12px; border-radius: 6px; }
	</style>
</head>
<body>
<nav class="navbar navbar-default">
	<div class="container">
		<div class="navbar-header">
			<a class="navbar-brand" href="/diaries">Diary App</a>
		</div>
		<ul class="nav navbar-nav">
			<li><a href="/diaries">一覧</a></li>
			<li><a href="/diaries/new">新規作成</a></li>
		</ul>
	</div>
</nav>

<div class="container">
	<?php if (!empty($flash_success)): ?>
		<div class="alert alert-success"><?= e($flash_success) ?></div>
	<?php endif; ?>
	<?php if (!empty($flash_error)): ?>
		<div class="alert alert-danger"><?= e($flash_error) ?></div>
	<?php endif; ?>

	<?= $content ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/knockout/3.5.1/knockout-min.js"></script>
<script src="/assets/js/diary.js"></script>
</body>
</html>
