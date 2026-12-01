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
    public function get_access_rule()
    {
        $rule_action['rule_type'] = 'black';
        $rule_action['actions'] = array();

        return $rule_action;
    }

    public function login_qr_code_action()
    {
        if (!weixin_login_enabled())
        {
            http_response_code(404);
            return;
        }

        include(AWS_PATH . 'Services/phpqrcode/qrlib.php');
		
        QRcode::png($this->model('openid_weixin_weixin')->get_oauth_url(get_js_url('/m/weixin/qr_login/token-' . $this->model('openid_weixin_weixin')->request_client_login_token(session_id())), 'snsapi_userinfo', 'OAUTH_REDIRECT'), null, QR_ECLEVEL_L, 4);
    }
}
