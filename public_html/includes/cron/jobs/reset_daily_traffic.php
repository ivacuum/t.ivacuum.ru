<?php

if (!defined('SITE_DIR'))
{
	exit;
}

// Перенос сегодняшних счетчиков трафика и таймбонусов во вчерашние.
// Порядок полей важен: MySQL вычисляет присваивания слева направо
$db->query('
	UPDATE
		bb_bt_users
	SET
		u_up_yday = u_up_today,
		u_up_today = 0,
		u_down_yday = u_down_today,
		u_down_today = 0,
		u_up_bonus_yday = u_up_bonus_today,
		u_up_bonus_today = 0,
		u_up_release_yday = u_up_release_today,
		u_up_release_today = 0,
		timebonus = GREATEST(0, LEAST(50000, CAST(timebonus AS SIGNED) + LEAST(1000, timebonus_today) - CAST(timebonus_spent_today AS SIGNED))),
		timebonus_yday = LEAST(1000, timebonus_today),
		timebonus_today = 0,
		timebonus_spent_yday = timebonus_spent_today,
		timebonus_spent_today = 0,
		daily_bonus_granted = 0
');

$cron_runtime_log = 'Затронуто пользователей: ' . $db->sql_affectedrows();
