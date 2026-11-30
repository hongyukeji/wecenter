<?php

if (!defined('IN_ANWSION')) {
    exit();
}

/** Implements the public-account message format expected by WeChat. */
class Services_Weixin_Prpcrypt
{
    private string|false $key;

    public function __construct(string $encodingAesKey)
    {
        $this->key = strlen($encodingAesKey) === 43 ? base64_decode($encodingAesKey . '=', true) : false;
    }

    public function encrypt(string $text, string $appid): array
    {
        if ($this->key === false || strlen($this->key) !== 32) {
            return array(Services_Weixin_ErrorCode::$IllegalAesKey, null);
        }

        $message = random_bytes(16) . pack('N', strlen($text)) . $text . $appid;
        $encoded = (new Services_Weixin_PKCS7Encoder)->encode($message);
        $encrypted = openssl_encrypt($encoded, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, substr($this->key, 0, 16));

        return $encrypted === false
            ? array(Services_Weixin_ErrorCode::$EncryptAESError, null)
            : array(Services_Weixin_ErrorCode::$OK, base64_encode($encrypted));
    }

    public function decrypt(string $encrypted, string $appid): array
    {
        if ($this->key === false || strlen($this->key) !== 32) {
            return array(Services_Weixin_ErrorCode::$IllegalAesKey, null);
        }

        $ciphertext = base64_decode($encrypted, true);
        if ($ciphertext === false || $ciphertext === '' || strlen($ciphertext) % 32 !== 0) {
            return array(Services_Weixin_ErrorCode::$DecryptAESError, null);
        }

        $plain = openssl_decrypt($ciphertext, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, substr($this->key, 0, 16));
        if ($plain === false) {
            return array(Services_Weixin_ErrorCode::$DecryptAESError, null);
        }

        $message = (new Services_Weixin_PKCS7Encoder)->decode($plain);
        if ($message === false || strlen($message) < 20) {
            return array(Services_Weixin_ErrorCode::$IllegalBuffer, null);
        }

        $length = unpack('N', substr($message, 16, 4))[1];
        if ($length > strlen($message) - 20) {
            return array(Services_Weixin_ErrorCode::$IllegalBuffer, null);
        }

        $actualAppId = substr($message, 20 + $length);
        if ($actualAppId === '' || ($appid !== '' && !hash_equals($appid, $actualAppId))) {
            return array(Services_Weixin_ErrorCode::$ValidateAppidError, null);
        }

        return array(Services_Weixin_ErrorCode::$OK, substr($message, 20, $length), $actualAppId);
    }
}
