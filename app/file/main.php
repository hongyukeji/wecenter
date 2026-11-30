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


if (!defined('IN_ANWSION'))
{
	die;
}

class main extends AWS_CONTROLLER
{
    public function download_action()
    {
        $encodedUrl = $_GET['url'] ?? null;
        $url = is_string($encodedUrl) ? base64_decode($encodedUrl, true) : false;
        $uploadUrl = (string) get_setting('upload_url');
        $base = rtrim((string) parse_url($uploadUrl, PHP_URL_PATH), '/');
        $path = $url ? parse_url($url, PHP_URL_PATH) : false;
        $host = $url ? parse_url($url, PHP_URL_HOST) : null;
        $expectedHost = parse_url($uploadUrl, PHP_URL_HOST);

        if ($base === '' || !is_string($path) || !str_starts_with($path, $base . '/')
            || ($host && $expectedHost && strcasecmp($host, $expectedHost) !== 0)) {
            HTTP::error_404();
        }

        $root = realpath((string) get_setting('upload_dir'));
        $relative = rawurldecode(substr($path, strlen($base) + 1));
        if ($root === false || $relative === '' || str_contains($relative, "\0")
            || preg_match('/\.(?:php[a-z0-9]*|phtml|pht|phar)(?:[^a-z0-9_]|$)/i', $relative)) {
            HTTP::error_404();
        }

        $file = realpath($root . DIRECTORY_SEPARATOR . $relative);
        if ($file === false || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_file($file) || !is_readable($file)) {
            HTTP::error_404();
        }

        $encodedName = $_GET['file_name'] ?? null;
        $name = is_string($encodedName) ? base64_decode($encodedName, true) : false;
        HTTP::force_download_header($name ?: basename($file), filesize($file), filemtime($file));
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            readfile($file);
        }
    }
}
