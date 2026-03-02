<div class="page-header">
	<h2><?= $mode === 'edit' ? '日記の編集' : '日記の新規作成' ?></h2>
</div>

<form method="post" action="/<?= e($action) ?>" id="diary-app">
	<input type="hidden" name="<?= e($csrf_token_key) ?>" value="<?= e($csrf_token) ?>">

	<div class="form-group">
		<label for="diary_date">日付</label>
		<input id="diary_date" type="date" name="diary_date" class="form-control" value="<?= e($diary['diary_date']) ?>" data-bind="value: diaryDate" required>
	</div>

	<div>
		<label>今日やったこと（箇条書き）</label>
		<p class="form-note">最大<?= e($max_items) ?>件まで。空欄は保存されません。</p>

		<div data-bind="foreach: items">
			<div class="item-input">
				<input type="text" class="form-control" name="items[]" data-bind="value: content, attr: { placeholder: '例) 朝ランニングをした' }">
				<button type="button" class="btn btn-default" data-bind="click: $parent.removeItem">削除</button>
			</div>
		</div>

		<button type="button" class="btn btn-success" data-bind="click: addItem, enable: canAdd">
			追加
		</button>

		<hr>

		<div class="form-group">
			<label for="body">日記本文</label>
			<textarea id="body" name="body" class="form-control" rows="6" data-bind="value: body"></textarea>
			<p class="form-note">本文は自動生成後に編集できます。</p>
		</div>

		<button type="button" class="btn btn-warning" data-bind="click: generate, enable: !isGenerating()">
			本文を自動生成
		</button>
		<span data-bind="visible: isGenerating">生成中...</span>

		<div class="preview-box" data-bind="visible: body().length > 0" style="margin-top: 12px;">
			<strong>プレビュー</strong>
			<p data-bind="text: body"></p>
		</div>
	</div>

	<hr>

	<button type="submit" class="btn btn-primary">保存</button>
	<a href="/diaries" class="btn btn-default">一覧へ戻る</a>
</form>

<script>
window.DIARY_INITIAL = <?= json_encode(array(
	'mode' => $mode,
	'diary_date' => $diary['diary_date'],
	'body' => $diary['body'],
	'items' => array_map(function ($item) { return $item['content']; }, $items),
	'max_items' => $max_items,
	'csrf_token' => $csrf_token,
	'csrf_token_key' => $csrf_token_key,
), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
