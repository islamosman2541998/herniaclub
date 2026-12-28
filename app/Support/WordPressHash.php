<?php

namespace App\Support;

/**
 * Checks passwords imported from WordPress, so old accounts can sign in with the same password.
 * After a successful check the caller re-hashes the password with Laravel (bcrypt) and the old hash is gone.
 *
 * Formats: "$wp$2y$…" (WordPress 6.8+: bcrypt of an HMAC-SHA384 of the password),
 * "$P$…" / "$H$…" (phpass portable, WordPress before 6.8) and a bare 32-character MD5 (very old sites).
 */
class WordPressHash
{
    private const ITOA64 = './0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

    public static function isLegacy(string $hash): bool
    {
        return str_starts_with($hash, '$wp$') || str_starts_with($hash, '$P$') || str_starts_with($hash, '$H$')
            || (strlen($hash) === 32 && ctype_xdigit($hash));
    }

    public static function check(string $password, string $hash): bool
    {
        if (str_starts_with($hash, '$wp$')) {
            $prehash = base64_encode(hash_hmac('sha384', $password, 'wp-sha384', true));

            return password_verify($prehash, substr($hash, 3));
        }
        if (str_starts_with($hash, '$P$') || str_starts_with($hash, '$H$')) {
            return hash_equals($hash, self::phpass($password, $hash));
        }
        if (strlen($hash) === 32 && ctype_xdigit($hash)) {
            return hash_equals(strtolower($hash), md5($password));
        }

        return false;
    }

    /** phpass "portable" hash (crypt_private) for the given setting/salt. */
    public static function phpass(string $password, string $setting): string
    {
        $fail = str_starts_with($setting, '*0') ? '*1' : '*0';
        $countLog2 = strpos(self::ITOA64, $setting[3] ?? '');
        if ($countLog2 === false || $countLog2 < 7 || $countLog2 > 30) {
            return $fail;
        }
        $salt = substr($setting, 4, 8);
        if (strlen($salt) !== 8) {
            return $fail;
        }
        $count = 1 << $countLog2;
        $hash = md5($salt.$password, true);
        do {
            $hash = md5($hash.$password, true);
        } while (--$count);

        return substr($setting, 0, 12).self::encode64($hash, 16);
    }

    private static function encode64(string $input, int $count): string
    {
        $output = '';
        $i = 0;
        do {
            $value = ord($input[$i++]);
            $output .= self::ITOA64[$value & 0x3F];
            if ($i < $count) {
                $value |= ord($input[$i]) << 8;
            }
            $output .= self::ITOA64[($value >> 6) & 0x3F];
            if ($i++ >= $count) {
                break;
            }
            if ($i < $count) {
                $value |= ord($input[$i]) << 16;
            }
            $output .= self::ITOA64[($value >> 12) & 0x3F];
            if ($i++ >= $count) {
                break;
            }
            $output .= self::ITOA64[($value >> 18) & 0x3F];
        } while ($i < $count);

        return $output;
    }
}
