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

class core_mail
{
    private $transport;
    private $transport_error;

    private $master_transport;
    private $master_config;
    private $master_transport_error;

    private $slave_transport;
    private $slave_config;
    private $slave_transport_error;

    private $sae_option;

    public function __construct()
    {
        $this->master_config = get_setting('mail_config');
        $this->slave_config = get_setting('slave_mail_config');

        switch ($this->master_config['transport'])
        {
            case 'smtp':
                if (defined('IN_SAE'))
                {
                    $this->sae_option['smtp_username'] = $this->master_config['username'];
                    $this->sae_option['smtp_password'] = $this->master_config['password'];

                    if ($this->master_config['port'])
                    {
                        $this->sae_option['smtp_port'] = $this->master_config['port'];
                    }

                    $this->sae_option['smtp_host'] = $this->master_config['server'];

                    $this->transport = new SaeMail();
                }
                else
                {
                    $master_smtp_auth = array(
                        'auth' => 'login',
                        'username' => $this->master_config['username'],
                        'password' => $this->master_config['password']
                    );

                    if ($this->master_config['port'])
                    {
                        $master_smtp_auth['port'] = $this->master_config['port'];
                    }

                    if ($this->master_config['ssl'])
                    {
                        $master_smtp_auth['ssl'] = 'ssl';
                    }

                    try
                    {
                        $this->master_transport = new Zend_Mail_Transport_Smtp($this->master_config['server'], $master_smtp_auth);
                    }
                    catch (Exception $e)
                    {
                        $this->master_transport_error = $e->getMessage();
                    }

                    $slave_server = $this->slave_config['server'] ?? '';
                    $slave_uses_master_relay = $slave_server === $this->master_config['server']
                        && (int) ($this->slave_config['port'] ?? 0) === (int) ($this->master_config['port'] ?? 0)
                        && (bool) ($this->slave_config['ssl'] ?? false) === (bool) ($this->master_config['ssl'] ?? false);
                    if (!$slave_server || ($slave_uses_master_relay
                        && empty($this->slave_config['username']) && empty($this->slave_config['password'])))
                    {
                        $this->slave_config = $this->master_config;
                    }

                    $slave_smtp_auth = array(
                        'auth' => 'login',
                        'username' => $this->slave_config['username'],
                        'password' => $this->slave_config['password']
                    );

                    if ($this->slave_config['port'])
                    {
                        $slave_smtp_auth['port'] = $this->slave_config['port'];
                    }

                    if ($this->slave_config['ssl'])
                    {
                        $slave_smtp_auth['ssl'] = 'ssl';
                    }

                    try
                    {
                        $this->slave_transport = new Zend_Mail_Transport_Smtp($this->slave_config['server'], $slave_smtp_auth);
                    }
                    catch (Exception $e)
                    {
                        $this->slave_transport_error = $e->getMessage();
                    }
                }
                break;

            default:
            case 'sendmail':
                try
                {
                    $this->transport = new Zend_Mail_Transport_Sendmail(get_setting('from_email'));
                }
                catch (Exception $e)
                {
                    $this->transport_error = $e->getMessage();
                }
                break;
        }
    }

    public function send($address, $title, $body, $from_name = null, $to_name = null, $server = 'master')
    {
        if ($this->transport)
        {
            $transport_error = $this->transport_error;
            $transport = $this->transport;

            $mail_config = $this->master_config;
        }
        else
        {
            switch ($server)
            {
                case 'master':
                    $transport_error = $this->master_transport_error;

                    $mail_config = $this->master_config;
                    $transport = $this->master_transport;
                    break;

                case 'slave':
                    $transport_error = $this->slave_transport_error;

                    $mail_config = $this->slave_config;
                    $transport = $this->slave_transport;
                    break;
            }
        }

        if ($transport_error)
        {
            return $transport_error;
        }

        $from_email = get_setting('from_email') ?: ($mail_config['username'] ?? '');
        if (!$from_email)
        {
            return 'Mail sender address is not configured';
        }

        $charset = trim($mail_config['charset'] ?? '') ?: 'UTF-8';

        if (strtoupper($charset) != 'UTF-8')
        {
            try
            {
                $from_name = $from_name === null ? null : convert_encoding($from_name, 'UTF-8', $charset);
                $to_name = $to_name === null ? null : convert_encoding($to_name, 'UTF-8', $charset);
                $title = convert_encoding($title, 'UTF-8', $charset);
                $body = convert_encoding($body, 'UTF-8', $charset);
            }
            catch (ValueError $error)
            {
                return $error->getMessage();
            }
        }

        if (defined('IN_SAE'))
        {
            $this->sae_option['from'] = $from_email;
            $this->sae_option['to'] = $address;
            $this->sae_option['subject'] = $title;
            $this->sae_option['content_type'] = 'HTML';
            $this->sae_option['content'] = $body;

            $this->transport->setOpt($this->sae_option);

            if (!$this->transport->send())
            {
                return $this->transport->errmsg();
            }
        }
        else
        {
            try
            {
                $zend_mail = new Zend_Mail($charset);
                $zend_mail->setBodyHtml($body);
                $zend_mail->setFrom($from_email, $from_name);
                $zend_mail->addTo($address, $to_name);
                $zend_mail->setSubject($title);
                $zend_mail->send($transport);
            }
            catch (Exception $e)
            {
                return $e->getMessage();
            }
        }
    }
}