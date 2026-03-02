<?php

namespace Fuel\Migrations;

class Create_Diary_Tables
{
	public function up()
	{
		\DBUtil::create_table('users', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'email' => array('type' => 'varchar', 'constraint' => 255),
			'username' => array('type' => 'varchar', 'constraint' => 50),
			'password_hash' => array('type' => 'varchar', 'constraint' => 255),
			'created_at' => array('type' => 'datetime'),
			'updated_at' => array('type' => 'datetime', 'null' => true),
			'deleted_at' => array('type' => 'datetime', 'null' => true),
		), array('id'));

		\DBUtil::create_table('diaries', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'user_id' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'diary_date' => array('type' => 'date'),
			'body' => array('type' => 'text', 'null' => true),
			'created_at' => array('type' => 'datetime'),
			'updated_at' => array('type' => 'datetime', 'null' => true),
			'deleted_at' => array('type' => 'datetime', 'null' => true),
		), array('id'));

		\DBUtil::create_index('diaries', array('user_id', 'diary_date'), 'idx_diaries_user_date');

		\DBUtil::create_table('diary_items', array(
			'id' => array('type' => 'int', 'constraint' => 11, 'auto_increment' => true),
			'diary_id' => array('type' => 'int', 'constraint' => 11, 'default' => 0),
			'position' => array('type' => 'int', 'constraint' => 11, 'default' => 1),
			'content' => array('type' => 'varchar', 'constraint' => 200),
			'created_at' => array('type' => 'datetime'),
			'updated_at' => array('type' => 'datetime', 'null' => true),
			'deleted_at' => array('type' => 'datetime', 'null' => true),
		), array('id'));

		\DBUtil::create_index('diary_items', array('diary_id'), 'idx_diary_items_diary_id');
	}

	public function down()
	{
		\DBUtil::drop_table('diary_items');
		\DBUtil::drop_table('diaries');
		\DBUtil::drop_table('users');
	}
}
