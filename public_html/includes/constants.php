<?php

/* Параметры куков */
define('COOKIE_DATA',  $bb_cfg['cookie_prefix'] . 'data');
define('COOKIE_FORUM', $bb_cfg['cookie_prefix'] . 'f');
define('COOKIE_LOAD',  $bb_cfg['cookie_prefix'] . 'isl');
define('COOKIE_MARK',  $bb_cfg['cookie_prefix'] . 'mark_read');
define('COOKIE_TEST',  $bb_cfg['cookie_prefix'] . 'test');
define('COOKIE_TOPIC', $bb_cfg['cookie_prefix'] . 't');

define('COOKIE_SESSION',    0);
define('COOKIE_MAX_TRACKS', 90);

define('DELETED', -1);

/* Уровни пользователей */
define('USER',         0);
define('ADMIN',        1);
define('MOD',          2);
define('GROUP_MEMBER', 20);

/* Константы, относящиеся к пользователю */
define('USER_ACTIVATION_NONE',  0);
define('USER_ACTIVATION_SELF',  1);
define('USER_ACTIVATION_ADMIN', 2);

define('USER_AVATAR_NONE',    0);
define('USER_AVATAR_UPLOAD',  1);
define('USER_AVATAR_REMOTE',  2);
define('USER_AVATAR_GALLERY', 3);

/* Настройки групп */
define('GROUP_OPEN',   0);
define('GROUP_CLOSED', 1);
define('GROUP_HIDDEN', 2);

/* Состояния форумов */
define('FORUM_UNLOCKED', 0);
define('FORUM_LOCKED',   1);

/* Состояния тем */
define('TOPIC_UNLOCKED', 0);
define('TOPIC_LOCKED',   1);
define('TOPIC_MOVED',    2);

define('TOPIC_WATCH_NOTIFIED',    1);
define('TOPIC_WATCH_UN_NOTIFIED', 0);

/* Типы тем */
define('POST_NORMAL',          0);
define('POST_STICKY',          1);
define('POST_ANNOUNCE',        2);
define('POST_GLOBAL_ANNOUNCE', 3);

/* Типы поиска */
define('SEARCH_TYPE_POST',    0);
define('SEARCH_TYPE_TRACKER', 1);

/* Коды ошибок */
define('GENERAL_MESSAGE',  200);
define('GENERAL_ERROR',    202);
define('CRITICAL_MESSAGE', 203);
define('CRITICAL_ERROR',   204);

define('E_AJAX_GENERAL_ERROR', 1000);
define('E_AJAX_NEED_LOGIN',    1001);

/* Личные сообщения */
define('PRIVMSGS_READ_MAIL',      0);
define('PRIVMSGS_NEW_MAIL',       1);
define('PRIVMSGS_SENT_MAIL',      2);
define('PRIVMSGS_SAVED_IN_MAIL',  3);
define('PRIVMSGS_SAVED_OUT_MAIL', 4);
define('PRIVMSGS_UNREAD_MAIL',    5);

/* Параметры URL */
define('POST_CAT_URL',    'c');
define('POST_FORUM_URL',  'f');
define('POST_GROUPS_URL', 'g');
define('POST_POST_URL',   'p');
define('POST_TOPIC_URL',  't');
define('POST_USERS_URL',  'u');

/* Режимы скачивания */
define('INLINE_LINK',   1);
define('PHYSICAL_LINK', 2);

/* Категории */
define('NONE_CAT',   0);
define('IMAGE_CAT',  1);
define('STREAM_CAT', 2);
define('SWF_CAT',    3);

/* Прочее */
define('MEGABYTE',              1024);
define('ADMIN_MAX_ATTACHMENTS', 50);
define('THUMB_DIR',             'thumbs');
define('MODE_THUMBNAIL',        1);

/* Права группы на все форумы */
define('GPERM_ALL', 0);

/* Квоты */
define('QUOTA_UPLOAD_LIMIT', 1);
define('QUOTA_PM_LIMIT',     2);

/* Торренты */
define('TOR_STATUS_NORMAL', 0);
define('TOR_STATUS_FROZEN', 1);
define('TORRENT_EXT',       'torrent');

define('TOPIC_DL_TYPE_NORMAL', 0);
define('TOPIC_DL_TYPE_DL',     1);

define('SHOW_PEERS_COUNT', 1);
define('SHOW_PEERS_NAMES', 2);
define('SHOW_PEERS_FULL',  3);

define('SEARCH_ID_LENGTH', 12);
define('SID_LENGTH',       20);
define('LOGIN_KEY_LENGTH', 12);

define('CAT_URL',      '/?c=');
define('FORUM_URL',    '/viewforum.php?f=');
define('GROUP_URL',    '/groupcp.php?g=');
define('LOGIN_URL',    '/login.php?redirect=');
define('MODCP_URL',    '/modcp.php?f=');
define('PM_URL',       '/privmsg.php?mode=post&amp;u=');
define('POST_URL',     '/viewtopic.php?p=');
define('PROFILE_URL',  '/profile.php?mode=viewprofile&amp;u=');
define('TOPIC_URL',    '/viewtopic.php?t=');

define('HTML_SELECT_MAX_LENGTH', 60);
define('HTML_WBR_LENGTH',        12);

define('HTML_CHECKED',  ' checked ');
define('HTML_DISABLED', ' disabled ');
define('HTML_READONLY', ' readonly ');
define('HTML_SELECTED', ' selected ');

define('HTML_SF_SPACER', '&nbsp;|-&nbsp;');

/* GPC */
define('KEY_NAME', 0);
define('DEF_VAL',  1);
define('GPC_TYPE', 2);

define('GET',     1);
define('POST',    2);
define('COOKIE',  3);
define('REQUEST', 4);
define('CHBOX',   5);
define('SELECT',  6);

/* Права доступа */
define('AUTH_LIST_ALL', 0);

/* Права доступа к форумам */
define('AUTH_REG',   1);
define('AUTH_ACL',   2);
define('AUTH_ADMIN', 5);

/* Значения полей прав доступа */
define('AUTH_ALL',        0);
define('AUTH_VIEW',       1);
define('AUTH_READ',       2);
define('AUTH_MOD',        3);
define('AUTH_POST',       4);
define('AUTH_REPLY',      5);
define('AUTH_EDIT',       6);
define('AUTH_DELETE',     7);
define('AUTH_STICKY',     8);
define('AUTH_ANNOUNCE',   9);
define('AUTH_VOTE',       10);
define('AUTH_POLLCREATE', 11);
define('AUTH_ATTACH',     12);
define('AUTH_DOWNLOAD',   13);

/* Когда определяем права пользователя, принимать во внимание: */
define('UG_PERM_BOTH',       1); /* и права пользователя и права группы */
define('UG_PERM_USER_ONLY',  2); /* только права пользователя */
define('UG_PERM_GROUP_ONLY', 3); /* только права группы */
