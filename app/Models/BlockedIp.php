<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * An address that may not use one particular account.
 *
 * @property int $id
 * @property int $user_id
 * @property string $ip_address
 */
#[Fillable(['user_id', 'ip_address'])]
class BlockedIp extends Model
{
    public const UPDATED_AT = null;

    /**
     * Write an address one way, so different spellings of IPv6 still match.
     */
    public static function normalize(string $ip): string
    {
        $binary = filter_var($ip, FILTER_VALIDATE_IP) ? inet_pton($ip) : false;

        return $binary === false ? $ip : (string) inet_ntop($binary);
    }

    public static function blocks(User $user, ?string $ip): bool
    {
        return $ip !== null && self::query()
            ->where('user_id', $user->id)
            ->where('ip_address', self::normalize($ip))
            ->exists();
    }
}
