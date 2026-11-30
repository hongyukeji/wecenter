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


class core_user
{
    public function __construct()
    {
        $cookie = $_COOKIE[G_COOKIE_PREFIX . '_user_login'] ?? null;
        $session = AWS_APP::session();
        if (!is_string($cookie) || $cookie === '') {
            unset($session->client_info);
            return;
        }

        if ($session->client_info) {
            return;
        }

        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $key = hash_hmac('sha256', $userAgent, G_COOKIE_HASH_KEY);
        $login = AWS_APP::crypt()->decodeArray($cookie, $key, 'user-login');
        if ($login === false && !str_starts_with($cookie, 'v1-')) {
            $login = H::decode_hash($cookie, md5(G_COOKIE_HASH_KEY . $userAgent));
        }

        if (empty($login['user_name']) || empty($login['password']) || empty($login['uid'])) {
            return;
        }

        $user = AWS_APP::model('account')->check_hash_login($login['user_name'], $login['password']);
        if (!$user || (int) $user['uid'] !== (int) $login['uid']) {
            return;
        }

        $session->client_info = array(
            '__CLIENT_UID' => $user['uid'],
            '__CLIENT_USER_NAME' => $user['user_name'],
            '__CLIENT_PASSWORD' => $user['password'],
        );
    }

    public function get_info($key)
    {
        return AWS_APP::session()->client_info['__CLIENT_' . strtoupper($key)] ?? null;
    }
}
