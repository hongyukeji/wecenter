<?php

if (!defined('IN_ANWSION'))
{
	exit();
}

/**
 * XMLParse class
 *
 * 提供提取消息格式中的密文及生成回复消息格式的接口.
 */
class Services_Weixin_XMLParse
{

	/**
	 * 提取出xml数据包中的加密消息
	 * @param string $xmltext 待提取的xml字符串
	 * @return string 提取出的加密消息字符串
	 */
	public function extract($xmltext)
	{
        $failure = array(Services_Weixin_ErrorCode::$ParseXmlError, null, null);
        if (!is_string($xmltext) || $xmltext === '') {
            return $failure;
        }

        $xml = new DOMDocument();
        if (!@$xml->loadXML($xmltext, LIBXML_NONET) || $xml->doctype || $xml->documentElement?->tagName !== 'xml') {
            return $failure;
        }

        $encrypt = $xml->getElementsByTagName('Encrypt')->item(0);
        if (!$encrypt || $encrypt->nodeValue === '') {
            return $failure;
        }

        $recipient = $xml->getElementsByTagName('ToUserName')->item(0);
        return array(Services_Weixin_ErrorCode::$OK, $encrypt->nodeValue, $recipient?->nodeValue);
	}

	/**
	 * 生成xml消息
	 * @param string $encrypt 加密后的消息密文
	 * @param string $signature 安全签名
	 * @param string $timestamp 时间戳
	 * @param string $nonce 随机字符串
	 */
	public function generate($encrypt, $signature, $timestamp, $nonce)
	{
		$format = "<xml>
<Encrypt><![CDATA[%s]]></Encrypt>
<MsgSignature><![CDATA[%s]]></MsgSignature>
<TimeStamp>%s</TimeStamp>
<Nonce><![CDATA[%s]]></Nonce>
</xml>";
		return sprintf($format, $encrypt, $signature, $timestamp, $nonce);
	}

}


?>