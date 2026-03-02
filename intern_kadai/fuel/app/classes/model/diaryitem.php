<?php

class Model_DiaryItem
{
	public static function find_by_diary($diary_id)
	{
		return \DB::select('id', 'diary_id', 'position', 'content')
			->from('diary_items')
			->where('diary_id', '=', $diary_id)
			->where('deleted_at', 'IS', \DB::expr('NULL'))
			->order_by('position', 'asc')
			->execute()
			->as_array();
	}

	public static function find_by_diary_ids(array $diary_ids)
	{
		if (empty($diary_ids)) {
			return array();
		}

		$rows = \DB::select('diary_id', 'position', 'content')
			->from('diary_items')
			->where('diary_id', 'in', $diary_ids)
			->where('deleted_at', 'IS', \DB::expr('NULL'))
			->order_by('diary_id', 'asc')
			->order_by('position', 'asc')
			->execute()
			->as_array();

		$grouped = array();
		foreach ($rows as $row) {
			$grouped[$row['diary_id']][] = $row;
		}

		return $grouped;
	}

	public static function replace_items($diary_id, array $items, $now)
	{
		\DB::update('diary_items')
			->set(array(
				'deleted_at' => $now,
				'updated_at' => $now,
			))
			->where('diary_id', '=', $diary_id)
			->where('deleted_at', 'IS', \DB::expr('NULL'))
			->execute();

		$position = 1;
		foreach ($items as $item) {
			\DB::insert('diary_items')
				->set(array(
					'diary_id' => $diary_id,
					'position' => $position,
					'content' => $item,
					'created_at' => $now,
				))
				->execute();
			$position++;
		}
	}
}
