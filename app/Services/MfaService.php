<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;

class MfaService
{
    protected string $issuer = 'Reagansoft Church Cloud';

    public function enable(User $user): array
    {
        $secret = $this->generateSecret();
        $recoveryCodes = $this->generateRecoveryCodes();

        $user->update([
            'two_factor_secret' => Crypt::encryptString($secret),
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => null,
        ]);

        return [
            'secret' => $secret,
            'uri' => $this->provisioningUri($user, $secret),
            'recovery_codes' => $recoveryCodes,
        ];
    }

    public function confirm(User $user, string $code): bool
    {
        if (! $user->two_factor_secret) {
            return false;
        }

        $secret = Crypt::decryptString($user->two_factor_secret);
        if (! $this->verify($secret, $code)) {
            return false;
        }

        $user->update(['two_factor_confirmed_at' => now()]);

        return true;
    }

    public function disable(User $user): void
    {
        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }

    public function verify(string $secret, string $code): bool
    {
        $code = preg_replace('/\D/', '', $code) ?? '';
        if (strlen($code) !== 6) {
            return false;
        }

        $binarySecret = $this->base32Decode($secret);
        $counter = (int) floor(time() / 30);

        for ($offset = -1; $offset <= 1; $offset++) {
            $expected = $this->totp($binarySecret, $counter + $offset);
            if (hash_equals($expected, $code)) {
                return true;
            }
        }

        return false;
    }

    public function generateSecret(int $bytes = 20): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = random_bytes($bytes);
        $buffer = 0;
        $bits = 0;
        $secret = '';

        foreach (unpack('C*', $binary) ?: [] as $byte) {
            $buffer = ($buffer << 8) | $byte;
            $bits += 8;

            while ($bits >= 5) {
                $secret .= $alphabet[($buffer >> ($bits - 5)) & 31];
                $bits -= 5;
            }
        }

        return $secret;
    }

    public function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(substr(Str::uuid()->toString(), 0, 8)).'-'.strtoupper(bin2hex(random_bytes(4)));
        }

        return $codes;
    }

    public function provisioningUri(User $user, string $secret): string
    {
        $label = rawurlencode($this->issuer.':'.$user->email);

        return "otpauth://totp/{$label}?secret=".rawurlencode($secret)
            .'&issuer='.rawurlencode($this->issuer)
            .'&algorithm=SHA1&digits=6&period=30';
    }

    protected function totp(string $key, int $counter): string
    {
        $packed = pack('N2', ($counter >> 32) & 0xFFFFFFFF, $counter & 0xFFFFFFFF);
        $hash = hash_hmac('sha1', $packed, $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $binary = substr($hash, $offset, 4);
        $value = unpack('N', $binary);

        if (! $value) {
            throw new RuntimeException('Unable to calculate one-time code.');
        }

        return str_pad((string) (($value[1] & 0x7FFFFFFF) % 1000000), 6, '0', STR_PAD_LEFT);
    }

    protected function base32Decode(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper($secret);
        $buffer = 0;
        $bits = 0;
        $binary = '';

        foreach (str_split($secret) as $character) {
            $position = strpos($alphabet, $character);
            if ($position === false) {
                continue;
            }

            $buffer = ($buffer << 5) | $position;
            $bits += 5;

            if ($bits >= 8) {
                $binary .= chr(($buffer >> ($bits - 8)) & 0xFF);
                $bits -= 8;
            }
        }

        return $binary;
    }
}
