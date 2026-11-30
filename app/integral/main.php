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

    public function rule_action()
    {
        $this->crumb(AWS_APP::lang()->_t('%s 积分规则', get_setting('site_name')));

        if (get_setting('integral_system_enabled') != 'Y')
        {
            H::redirect_msg(AWS_APP::lang()->_t('本站未启用积分系统'), '/');
        }

        TPL::output('integral/rule');
    }
}