<?php

class Controller_Base extends \Controller_Template
{
	public $template = 'template';
	protected $current_user_id;

	public function before()
	{
		parent::before();

		\Session::instance();
		$this->current_user_id = \Session::get('user_id');
		if (!$this->current_user_id) {
			$this->current_user_id = $this->ensure_demo_user();
			\Session::set('user_id', $this->current_user_id);
		}

		\View::set_global('current_user_id', $this->current_user_id);
		\View::set_global('csrf_token', \Security::fetch_token());
		\View::set_global('csrf_token_key', \Config::get('security.csrf_token_key', 'fuel_csrf_token'));
		\View::set_global('flash_success', \Session::get_flash('success'));
		\View::set_global('flash_error', \Session::get_flash('error'));
	}

	protected function ensure_demo_user()
	{
		$user = \DB::select('id')
			->from('users')
			->where('deleted_at', 'IS', \DB::expr('NULL'))
			->order_by('id', 'asc')
			->limit(1)
			->execute()
			->current();

		if ($user) {
			return (int) $user['id'];
		}

		$now = date('Y-m-d H:i:s');
		list($id) = \DB::insert('users')
			->set(array(
				'email' => 'demo@example.com',
				'username' => 'demo',
				'password_hash' => password_hash('password', PASSWORD_DEFAULT),
				'created_at' => $now,
			))
			->execute();

		return (int) $id;
	}
}
