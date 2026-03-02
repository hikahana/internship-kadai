<?php

namespace Service;

class DiaryGenerator
{
	public static function generate(array $items, $date = null)
	{
		$clean = array();
		foreach ($items as $item) {
			$item = trim((string) $item);
			if ($item === '') {
				continue;
			}
			$clean[] = $item;
		}

		if (empty($clean)) {
			return '今日は特に書き残すことがありませんでした。';
		}

		$prefix = '';
		if ($date) {
			$prefix = $date . 'の記録です。';
		}

		$sentences = array();
		foreach ($clean as $item) {
			$sentences[] = $item . '。';
		}

		return trim($prefix . ' ' . implode('', $sentences));
	}
}
