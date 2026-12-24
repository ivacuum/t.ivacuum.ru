<?php

if (!defined('SITE_DIR'))
{
	exit;
}

// Точка на графиках stats.php. Заодно обновляется статистика на главной странице
$datastore->update('stats_update');

$trend_stats = $datastore->get('stats_update');
$trend_users = $db->fetch_row('SELECT COUNT(*) AS total FROM bb_users WHERE user_id > 0');

// Суммы по пустым таблицам приходят как NULL, поэтому все значения приводятся к числу
$db->query('INSERT INTO bb_stats_trend ' . $db->build_array('INSERT', array(
	'trend_time'          => TIMENOW,
	'trend_posts'         => (int) $trend_stats['posts'],
	'trend_users'         => (int) $trend_users['total'],
	'trend_peers'         => (int) $trend_stats['peers'],
	'trend_seeders'       => (int) $trend_stats['active_seeders'],
	'trend_leechers'      => (int) $trend_stats['active_leechers'],
	'trend_users_online'  => (int) $trend_stats['users_online'],
	'trend_visitors'      => (int) $trend_stats['visitors'],
	'trend_torrents'      => (int) $trend_stats['all_tor'],
	'trend_torrents_size' => (int) $trend_stats['all_tor_size'],
	'trend_speed'         => (int) $trend_stats['speed'],
	'trend_traffic'       => (int) $trend_stats['download'] * 2,
)));

unset($trend_stats, $trend_users);
