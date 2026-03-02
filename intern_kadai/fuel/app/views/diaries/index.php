<div class="page-header">
	<h2>日記一覧</h2>
</div>

<form class="form-inline" method="get" action="/diaries">
	<div class="form-group">
		<label for="keyword">キーワード</label>
		<input id="keyword" type="text" name="q" class="form-control" value="<?= e($keyword) ?>" placeholder="検索">
	</div>
	<div class="form-group">
		<label for="date">日付</label>
		<input id="date" type="date" name="date" class="form-control" value="<?= e($date) ?>">
	</div>
	<button type="submit" class="btn btn-default">検索</button>
	<a href="/diaries/new" class="btn btn-primary">新規作成</a>
</form>

<hr>

<?php if (empty($diaries)): ?>
	<p>まだ日記がありません。</p>
<?php else: ?>
	<?php foreach ($diaries as $diary): ?>
		<div class="panel panel-default panel-diary">
			<div class="panel-heading">
				<strong><?= e($diary['diary_date']) ?></strong>
				<span class="diary-meta">作成: <?= e($diary['created_at']) ?></span>
			</div>
			<div class="panel-body">
				<p><?= nl2br(e($diary['body'])) ?></p>
				<?php if (!empty($items_by_diary[$diary['id']])): ?>
					<ul>
						<?php foreach ($items_by_diary[$diary['id']] as $item): ?>
							<li><?= e($item['content']) ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="panel-footer">
				<a href="/diaries/edit/<?= e($diary['id']) ?>" class="btn btn-sm btn-info">編集</a>
				<form method="post" action="/diaries/delete/<?= e($diary['id']) ?>" style="display:inline;">
					<input type="hidden" name="<?= e($csrf_token_key) ?>" value="<?= e($csrf_token) ?>">
					<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('削除しますか？');">削除</button>
				</form>
			</div>
		</div>
	<?php endforeach; ?>
<?php endif; ?>
