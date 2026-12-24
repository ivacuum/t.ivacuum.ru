<?php

require 'common.php';

$user->session_start();

$q = request_var('term', '');
$q_max_len = 60;

if ($q == 'поиск...' || !$q || mb_strlen($q) < 2)
{
	bb_exit();
}

if ($tmp = mb_substr($q, 0, $q_max_len))
{
	$tmp = preg_replace('#(?<=\S)\-#', ' ', $tmp);                    // "1-2-3" -> "1 2 3"
	$tmp = preg_replace('#[^\da-zA-Z\x{7f}-\x{ff}\-_*|]#', ' ', $tmp);    // допустимые символы (кроме " которые отдельно)
	$tmp = str_replace('-', ' -', $tmp);                              // - только в начале слова
	$tmp = str_replace('*', '* ', $tmp);                              // * только в конце слова
	$tmp = preg_replace('#\s*\|\s*#', '|', $tmp);                     // "| " -> "|"
	$tmp = preg_replace('#\|+#', ' | ', $tmp);                        // "||" -> "|"
	$tmp = preg_replace('#(?<=\s)[\-*]+\s#', ' ', $tmp);              // одиночные " - ", " * "
	$tmp = trim($tmp, ' -|');

	$q = str_compact($tmp);
}

if (!$q || mb_strlen($q) < 2)
{
	bb_exit();
}

$suggestions[] = [
	'icon'  => $static_path . '/i/_/magnifier.png',
	'label' => $q,
];

$excluded_forums_csv = $user->get_excluded_forums(AUTH_READ);
$excluded_forums_csv = $excluded_forums_csv ? " AND forum_id NOT IN ({$excluded_forums_csv})" : '';

$query = false === strpos($q, ' ') && false === strpos($q, '*') ? $q . '*' : $q;

$sql = "SELECT id
	FROM torrents
	WHERE MATCH ('" . $db->escape($query) . "') $excluded_forums_csv
	ORDER BY seeders DESC
	LIMIT 0, 10
	OPTION ranker = none";
$tor_list_ary = sphinx_search($sql);

if (empty($tor_list_ary))
{
	bb_exit(json_encode($suggestions));
}

$sql = '
	SELECT
		f.forum_icon,
		t.topic_id,
		t.topic_title
	FROM
		bb_bt_torrents tor
	LEFT JOIN
		bb_topics t ON (t.topic_id = tor.topic_id)
	LEFT JOIN
		bb_forums f ON (f.forum_id = tor.forum_id)
	WHERE
		tor.topic_id IN (' . get_id_csv($tor_list_ary) . ')';

foreach ($db->fetch_rowset($sql) as $row)
{
	$suggestions[] = [
		'icon'  => $static_path . '/i/_/' . ($row['forum_icon'] ?: 'question_balloon') . '.png',
		'label' => $row['topic_title'],
		'link'  => '/viewtopic.php?t=' . $row['topic_id'],
	];
}

bb_exit(json_encode($suggestions));
