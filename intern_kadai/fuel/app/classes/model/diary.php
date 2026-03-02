<?php

class Model_Diary
{
	public static function search($user_id, $keyword = '', $date = '')
	{
		$query = \DB::select(
			'd.id',
			'd.user_id',
			'd.diary_date',
			'd.body',
			'd.created_at',
			'd.updated_at'
		)
			->from(array('diaries', 'd'))
			->where('d.user_id', '=', $user_id)
			->where('d.deleted_at', 'IS', \DB::expr('NULL'))
			->order_by('d.diary_date', 'desc')
			->order_by('d.id', 'desc');

		if ($date !== '') {
			$query->where('d.diary_date', '=', $date);
		}

		if ($keyword !== '') {
			$query
				->join(array('diary_items', 'i'), 'left')
				->on('i.diary_id', '=', 'd.id')
				->on('i.deleted_at', 'IS', \DB::expr('NULL'))
				->and_where_open()
					->where('d.body', 'like', '%' . $keyword . '%')
					->or_where('i.content', 'like', '%' . $keyword . '%')
				->and_where_close()
				->group_by('d.id');
		}

		return $query->execute()->as_array();
	}

	public static function find_one($id, $user_id)
	{
		$result = \DB::select(
			'd.id',
			'd.user_id',
			'd.diary_date',
			'd.body',
			'd.created_at',
			'd.updated_at'
		)
			->from(array('diaries', 'd'))
			->where('d.id', '=', $id)
			->where('d.user_id', '=', $user_id)
			->where('d.deleted_at', 'IS', \DB::expr('NULL'))
			->execute()
			->current();

		return $result ?: null;
	}

	public static function create($user_id, $diary_date, $body, array $items)
	{
		$now = date('Y-m-d H:i:s');

		\DB::start_transaction();
		try {
			list($id) = \DB::insert('diaries')
				->set(array(
					'user_id' => $user_id,
					'diary_date' => $diary_date,
					'body' => $body,
					'created_at' => $now,
				))
				->execute();

			if (!empty($items)) {
				Model_DiaryItem::replace_items($id, $items, $now);
			}

			\DB::commit_transaction();
			return $id;
		} catch (\Exception $e) {
			\DB::rollback_transaction();
			throw $e;
		}
	}

	public static function update_diary($id, $user_id, $diary_date, $body, array $items)
	{
		$now = date('Y-m-d H:i:s');

		\DB::start_transaction();
		try {
			\DB::update('diaries')
				->set(array(
					'diary_date' => $diary_date,
					'body' => $body,
					'updated_at' => $now,
				))
				->where('id', '=', $id)
				->where('user_id', '=', $user_id)
				->where('deleted_at', 'IS', \DB::expr('NULL'))
				->execute();

			Model_DiaryItem::replace_items($id, $items, $now);

			\DB::commit_transaction();
		} catch (\Exception $e) {
			\DB::rollback_transaction();
			throw $e;
		}
	}

	public static function soft_delete($id, $user_id)
	{
		$now = date('Y-m-d H:i:s');

		\DB::start_transaction();
		try {
			\DB::update('diaries')
				->set(array(
					'deleted_at' => $now,
					'updated_at' => $now,
				))
				->where('id', '=', $id)
				->where('user_id', '=', $user_id)
				->where('deleted_at', 'IS', \DB::expr('NULL'))
				->execute();

			\DB::update('diary_items')
				->set(array(
					'deleted_at' => $now,
					'updated_at' => $now,
				))
				->where('diary_id', '=', $id)
				->where('deleted_at', 'IS', \DB::expr('NULL'))
				->execute();

			\DB::commit_transaction();
		} catch (\Exception $e) {
			\DB::rollback_transaction();
			throw $e;
		}
	}
}
