<?php

class core_crypt
{
    private const PREFIX = 'v1-';
    private const CIPHER = 'aes-256-gcm';
    private const NONCE_LENGTH = 12;
    private const TAG_LENGTH = 16;

    public function encode(string $data, #[SensitiveParameter] ?string $key = null, string $purpose = 'generic'): string
    {
        $nonce = random_bytes(self::NONCE_LENGTH);
        $ciphertext = openssl_encrypt($data, self::CIPHER, $this->key($key), OPENSSL_RAW_DATA, $nonce, $tag, $purpose, self::TAG_LENGTH);
        if ($ciphertext === false) {
            throw new RuntimeException('Could not encrypt forum token');
        }

        return self::PREFIX . bin2hex($nonce . $tag . $ciphertext);
    }

    public function decode(mixed $token, #[SensitiveParameter] ?string $key = null, string $purpose = 'generic'): string|false
    {
        if (!is_string($token) || strlen($token) > 16384 || !str_starts_with($token, self::PREFIX)) {
            return false;
        }

        $encoded = substr($token, strlen(self::PREFIX));
        if (strlen($encoded) < 2 * (self::NONCE_LENGTH + self::TAG_LENGTH)
            || strlen($encoded) % 2 !== 0 || !ctype_xdigit($encoded)) {
            return false;
        }

        $payload = hex2bin($encoded);

        $nonce = substr($payload, 0, self::NONCE_LENGTH);
        $tag = substr($payload, self::NONCE_LENGTH, self::TAG_LENGTH);
        $ciphertext = substr($payload, self::NONCE_LENGTH + self::TAG_LENGTH);
        return openssl_decrypt($ciphertext, self::CIPHER, $this->key($key), OPENSSL_RAW_DATA, $nonce, $tag, $purpose);
    }

    public function decodeArray(mixed $token, #[SensitiveParameter] ?string $key = null, string $purpose = 'generic'): array|false
    {
        $payload = $this->decode($token, $key, $purpose);
        if ($payload === false) {
            return false;
        }

        $data = json_decode($payload, true, 16);
        return is_array($data) ? $data : false;
    }

    private function key(#[SensitiveParameter] ?string $secret): string
    {
        $secret ??= G_COOKIE_HASH_KEY;
        if ($secret === '') {
            throw new LogicException('Forum token key is empty');
        }

        return hash_hkdf('sha256', $secret, 32, 'HongYu token v1');
    }
}
