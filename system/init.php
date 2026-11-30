<?php
/*
+--------------------------------------------------------------------------
|   HongYu [#RELEASE_VERSION#]
|   ========================================
|   by HongYu Software
|   © 2011 - 2014 HongYu. All Rights Reserved
|   http://bbs.hongyuvip.com
|   ========================================
|   Support: admin@hongyuvip.com
|
+---------------------------------------------------------------------------
*/

define('IN_ANWSION', TRUE);
define('ENVIRONMENT_PHP_VERSION', '8.3.0');
//define('SYSTEM_LANG', 'en_US');

if (PHP_VERSION_ID < 80300)
{
    http_response_code(503);
    exit('HongYu requires PHP ' . ENVIRONMENT_PHP_VERSION . ' or newer.');
}

define('START_TIME', microtime(TRUE));
define('TIMESTAMP', time());

if (function_exists('memory_get_usage'))
{
	define('MEMORY_USAGE_START', memory_get_usage());
}

if (! defined('AWS_PATH'))
{
	define('AWS_PATH', dirname(__FILE__) . '/');
}

if (defined('SAE_TMP_PATH'))
{
	define('IN_SAE', true);
}

define('ROOT_PATH', dirname(dirname(__FILE__)) . '/');

@ini_set('display_errors', '0');

if (defined('IN_SAE'))
{
	error_reporting(0);

	define('TEMP_PATH', rtrim(SAE_TMP_PATH, '/') . '/');
}
else
{
	error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

	define('TEMP_PATH', dirname(dirname(__FILE__)) . '/tmp/');
}

if (file_exists(AWS_PATH . 'enterprise.php'))
{
	require_once(AWS_PATH . 'enterprise.php');
}

require_once(ROOT_PATH . 'version.php');
require_once(AWS_PATH . 'functions.inc.php');

array_walk_recursive($_GET, 'remove_invisible_characters');
array_walk_recursive($_POST, 'remove_invisible_characters');
array_walk_recursive($_COOKIE, 'remove_invisible_characters');
array_walk_recursive($_REQUEST, 'remove_invisible_characters');

require_once(AWS_PATH . 'functions.app.php');

if (file_exists(AWS_PATH . 'config.inc.php'))
{
	require_once(AWS_PATH . 'config.inc.php');
}

load_class('core_autoload');

date_default_timezone_set('Etc/GMT-8');
