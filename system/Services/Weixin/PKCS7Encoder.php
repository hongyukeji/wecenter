<?php

if (!defined('IN_ANWSION')) {
    exit();
}

class Services_Weixin_PKCS7Encoder
{
    private const BLOCK_SIZE = 32;

    public function encode(string $text): string
    {
        $padding = self::BLOCK_SIZE - strlen($text) % self::BLOCK_SIZE;
        return $text . str_repeat(chr($padding), $padding);
    }

    public function decode(string $text): string|false
    {
        if ($text === '' || strlen($text) % self::BLOCK_SIZE !== 0) {
            return false;
        }

        $padding = ord(substr($text, -1));
        if ($padding < 1 || $padding > self::BLOCK_SIZE
            || !hash_equals(str_repeat(chr($padding), $padding), substr($text, -$padding))) {
            return false;
        }

        return substr($text, 0, -$padding);
    }
}
