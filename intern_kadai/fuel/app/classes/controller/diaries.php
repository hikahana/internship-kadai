<?php

class Controller_Diaries extends Controller_Base
{
	public function action_index()
	{
		$keyword = trim((string) \Input::get('q', ''));
		$date = trim((string) \Input::get('date', ''));

		$diaries = Model_Diary::search($this->current_user_id, $keyword, $date);
		$ids = array();
		foreach ($diaries as $diary) {
			$ids[] = (int) $diary['id'];
		}
		$items_by_diary = Model_DiaryItem::find_by_diary_ids($ids);

		$this->template->title = '日記一覧';
		$this->template->content = \View::forge('diaries/index', array(
			'diaries' => $diaries,
			'items_by_diary' => $items_by_diary,
			'keyword' => $keyword,
			'date' => $date,
		));
	}

	public function action_new()
	{
		$default_date = \Cookie::get('last_diary_date', date('Y-m-d'));
		if (!$this->is_valid_date($default_date)) {
			$default_date = date('Y-m-d');
		}

		$this->template->title = '新規作成';
		$this->template->content = \View::forge('diaries/form', array(
			'mode' => 'create',
			'action' => 'diaries/create',
			'diary' => array(
				'diary_date' => $default_date,
				'body' => '',
			),
			'items' => array(array('content' => '')),
			'max_items' => \Config::get('diary.max_items', 10),
		));
	}

	public function action_create()
	{
		if (!\Security::check_token()) {
			\Session::set_flash('error', '不正なリクエストです。');
			return \Response::redirect('diaries/new');
		}

		$diary_date = trim((string) \Input::post('diary_date', ''));
		if (!$this->is_valid_date($diary_date)) {
			\Session::set_flash('error', '日付の形式が正しくありません。');
			return \Response::redirect('diaries/new');
		}

		$items = $this->normalize_items((array) \Input::post('items', array()));
		$body = trim((string) \Input::post('body', ''));
		if ($body === '') {
			$body = \Service\DiaryGenerator::generate($items, $diary_date);
		}

		$id = Model_Diary::create($this->current_user_id, $diary_date, $body, $items);
		\Cookie::set('last_diary_date', $diary_date, 60 * 60 * 24 * 30);
		\Session::set_flash('success', '日記を保存しました。');

		return \Response::redirect('diaries');
	}

	public function action_edit($id = null)
	{
		$id = (int) $id;
		$diary = Model_Diary::find_one($id, $this->current_user_id);
		if (!$diary) {
			return \Response::forge('Not Found', 404);
		}

		$items = Model_DiaryItem::find_by_diary($id);
		if (empty($items)) {
			$items = array(array('content' => ''));
		}

		$this->template->title = '編集';
		$this->template->content = \View::forge('diaries/form', array(
			'mode' => 'edit',
			'action' => 'diaries/update/' . $id,
			'diary' => $diary,
			'items' => $items,
			'max_items' => \Config::get('diary.max_items', 10),
		));
	}

	public function action_update($id = null)
	{
		$id = (int) $id;
		if (!\Security::check_token()) {
			\Session::set_flash('error', '不正なリクエストです。');
			return \Response::redirect('diaries/edit/' . $id);
		}

		$diary = Model_Diary::find_one($id, $this->current_user_id);
		if (!$diary) {
			return \Response::forge('Not Found', 404);
		}

		$diary_date = trim((string) \Input::post('diary_date', ''));
		if (!$this->is_valid_date($diary_date)) {
			\Session::set_flash('error', '日付の形式が正しくありません。');
			return \Response::redirect('diaries/edit/' . $id);
		}

		$items = $this->normalize_items((array) \Input::post('items', array()));
		$body = trim((string) \Input::post('body', ''));
		if ($body === '') {
			$body = \Service\DiaryGenerator::generate($items, $diary_date);
		}

		Model_Diary::update_diary($id, $this->current_user_id, $diary_date, $body, $items);
		\Cookie::set('last_diary_date', $diary_date, 60 * 60 * 24 * 30);
		\Session::set_flash('success', '日記を更新しました。');

		return \Response::redirect('diaries');
	}

	public function action_delete($id = null)
	{
		$id = (int) $id;
		if (!\Security::check_token()) {
			\Session::set_flash('error', '不正なリクエストです。');
			return \Response::redirect('diaries');
		}

		Model_Diary::soft_delete($id, $this->current_user_id);
		\Session::set_flash('success', '日記を削除しました。');

		return \Response::redirect('diaries');
	}

	public function action_generate()
	{
		if (!\Input::is_ajax()) {
			return \Response::forge('Bad Request', 400);
		}

		if (!\Security::check_token()) {
			return $this->json_response(array('error' => 'csrf'), 400);
		}

		$items = $this->normalize_items((array) \Input::post('items', array()));
		$date = trim((string) \Input::post('diary_date', ''));
		$body = \Service\DiaryGenerator::generate($items, $date);

		return $this->json_response(array('body' => $body), 200);
	}

	protected function json_response(array $payload, $status)
	{
		return \Response::forge(
			json_encode($payload, JSON_UNESCAPED_UNICODE),
			$status,
			array('Content-Type' => 'application/json')
		);
	}

	protected function normalize_items(array $items)
	{
		$max_items = (int) \Config::get('diary.max_items', 10);
		$max_len = (int) \Config::get('diary.max_item_length', 200);

		$clean = array();
		$substr = function_exists('mb_substr') ? 'mb_substr' : 'substr';
		foreach ($items as $item) {
			$item = trim((string) $item);
			if ($item === '') {
				continue;
			}

			$item = $substr($item, 0, $max_len);
			$clean[] = $item;

			if (count($clean) >= $max_items) {
				break;
			}
		}

		return $clean;
	}

	protected function is_valid_date($date)
	{
		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
			return false;
		}

		list($year, $month, $day) = array_map('intval', explode('-', $date));
		return checkdate($month, $day, $year);
	}
}
