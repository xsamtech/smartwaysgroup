<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PasswordResetCodes
{
    public const VALID_MINUTES = 10;

    public function issue(User $user): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_resets')->where('email', $user->email)->delete();
        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => $code,
            'created_at' => now(),
        ]);

        return $code;
    }

    public function consume(User $user, string $code): bool
    {
        return DB::table('password_resets')
            ->where('email', $user->email)
            ->where('token', $code)
            ->where('created_at', '>', now()->subMinutes(self::VALID_MINUTES))
            ->delete() > 0;
    }
}
