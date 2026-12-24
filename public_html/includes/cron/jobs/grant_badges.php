<?php

if (!defined('SITE_DIR'))
{
	exit;
}

/**
* Присвоение лычек на основе статистики раздач
*
* Лычка - это группа. В каждой категории у пользователя может быть только одна.
* Тот, кто перестал проходить по требованиям категории, сохраняет последнюю лычку.
*/
function cron_grant_badges()
{
	global $db;

	$gb = 1073741824;
	$tb = 1099511627776;

	// Top User: по объему отданного
	$users = $db->fetch_rowset('
		SELECT
			u.user_id,
			u.username,
			bu.u_up_total AS upload
		FROM
			bb_bt_users bu
		INNER JOIN
			bb_users u ON (u.user_id = bu.user_id)
		WHERE
			bu.can_leech = 1
		AND
			bu.u_up_total >= ' . 3 * $tb . '
		AND
			bu.u_down_total > 0
		AND
			bu.u_up_total + bu.u_up_release + bu.u_up_bonus >= 3 * bu.u_down_total
	');

	$log = cron_assign_badges($users, array(
		49 => array('upload' => 3 * $tb),
		50 => array('upload' => 6 * $tb),
		51 => array('upload' => 10 * $tb),
		52 => array('upload' => 15 * $tb),
		53 => array('upload' => 25 * $tb),
		54 => array('upload' => 50 * $tb),
	));

	// Releaser: по количеству и объему собственных раздач
	$users = $db->fetch_rowset('
		SELECT
			u.user_id,
			u.username,
			COUNT(*) AS releases,
			SUM(t.size) AS size
		FROM
			bb_bt_users bu
		INNER JOIN
			bb_users u ON (u.user_id = bu.user_id)
		INNER JOIN
			bb_bt_torrents t ON (t.poster_id = bu.user_id)
		WHERE
			bu.can_leech = 1
		AND
			bu.u_down_total > 0
		AND
			bu.u_up_total + bu.u_up_release + bu.u_up_bonus >= 3 * bu.u_down_total
		GROUP BY
			u.user_id
		HAVING
			releases >= 25
	');

	// Раздачи со временем удаляются, поэтому эта лычка на младшую не меняется
	$log .= cron_assign_badges($users, array(
		37 => array('releases' => 25, 'size' => 0),
		38 => array('releases' => 51, 'size' => 0),
		39 => array('releases' => 151, 'size' => 0),
		43 => array('releases' => 25, 'size' => 100 * $gb),
		44 => array('releases' => 51, 'size' => 300 * $gb),
		45 => array('releases' => 151, 'size' => 500 * $gb),
		40 => array('releases' => 151, 'size' => 1 * $tb),
		41 => array('releases' => 251, 'size' => 1.5 * $tb),
		42 => array('releases' => 500, 'size' => 2 * $tb),
	), false);

	// Top Keeper: по бонусу за хранение раздач
	$users = $db->fetch_rowset('
		SELECT
			u.user_id,
			u.username,
			bu.u_up_bonus AS upload
		FROM
			bb_bt_users bu
		INNER JOIN
			bb_users u ON (u.user_id = bu.user_id)
		WHERE
			bu.can_leech = 1
		AND
			bu.u_up_bonus >= ' . 500 * $gb . '
	');

	$log .= cron_assign_badges($users, array(
		46 => array('upload' => 500 * $gb),
		47 => array('upload' => 1 * $tb),
		48 => array('upload' => 3 * $tb),
	));

	return $log;
}

/**
* Выдача лычек одной категории
*
* @param  array  $users          Кандидаты: user_id, username и показатели, указанные в требованиях
* @param  array  $badges         group_id => требования, от младшей лычки к старшей
* @param  bool   $can_downgrade  Можно ли заменить имеющуюся лычку на младшую
* @return string                 Лог изменений
*/
function cron_assign_badges($users, $badges, $can_downgrade = true)
{
	global $db;

	$group_ids = array_keys($badges);
	$ranks     = array_flip($group_ids);
	$group_sql = implode(', ', $group_ids);
	$names     = array_column($db->fetch_rowset("SELECT group_id, group_name FROM bb_groups WHERE group_id IN($group_sql)"), 'group_name', 'group_id');
	$current   = array_column($db->fetch_rowset("SELECT group_id, user_id FROM bb_user_group WHERE group_id IN($group_sql) AND user_pending = 0 ORDER BY group_id"), 'group_id', 'user_id');
	$log       = '';

	foreach ($users as $row)
	{
		$user_id = (int) $row['user_id'];
		$old_id  = isset($current[$user_id]) ? (int) $current[$user_id] : 0;
		$new_id  = 0;

		// Старшая лычка, всем требованиям которой соответствует пользователь
		foreach ($badges as $group_id => $requirements)
		{
			foreach ($requirements as $field => $minimum)
			{
				if ($row[$field] < $minimum)
				{
					continue 2;
				}
			}

			$new_id = $group_id;
		}

		if (!$new_id || $new_id == $old_id || !isset($names[$new_id]))
		{
			continue;
		}

		if ($old_id && !$can_downgrade && $ranks[$old_id] > $ranks[$new_id])
		{
			continue;
		}

		$db->query("INSERT INTO bb_user_group (group_id, user_id, user_pending) VALUES ($new_id, $user_id, 0) ON DUPLICATE KEY UPDATE user_pending = 0");

		if ($old_id)
		{
			$db->query("DELETE FROM bb_user_group WHERE user_id = $user_id AND group_id = $old_id");
		}

		$db->query('UPDATE bb_users SET user_level = ' . GROUP_MEMBER . " WHERE user_id = $user_id AND user_level = " . USER);

		cron_send_badge_pm($user_id, $names[$new_id]);

		$log .= $row['username'] . ': ' . ($old_id ? $names[$old_id] . ' -> ' : '') . $names[$new_id] . LOG_LF;
	}

	return $log;
}

/**
* Личное сообщение о получении лычки
*/
function cron_send_badge_pm($user_id, $badge)
{
	global $db;

	$db->query('INSERT INTO bb_privmsgs ' . $db->build_array('INSERT', array(
		'privmsgs_type'        => PRIVMSGS_UNREAD_MAIL,
		'privmsgs_subject'     => "Вам присвоена лычка $badge",
		'privmsgs_from_userid' => 2,
		'privmsgs_to_userid'   => $user_id,
		'privmsgs_date'        => time(),
		'privmsgs_ip'          => USER_IP,
	)));

	$pm_id = $db->sql_nextid();

	$db->query('INSERT INTO bb_privmsgs_text ' . $db->build_array('INSERT', array(
		'privmsgs_text_id'    => $pm_id,
		'privmsgs_bbcode_uid' => make_rand_str(10),
		'privmsgs_text'       => "Здравствуйте!\n\nПоздравляем с получением лычки $badge! Включить ее отображение вы можете в настройках своего профиля.\n\nБольшое спасибо за вклад в развитие трекера!",
	)));

	$db->query('
		UPDATE
			bb_users
		SET
			user_new_privmsg = user_new_privmsg + 1,
			user_last_privmsg = ' . time() . ",
			user_newest_pm_id = $pm_id
		WHERE
			user_id = $user_id
	");
}

$cron_runtime_log = cron_grant_badges();
