<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** Checks the authenticated API account against the recorded session participants. */
class DemoSessionAccess
{
    public static function allows(string $table, $sessionId, bool $astrologerOnly = false): bool
    {
        if (!in_array($table, ['chatrequest', 'callrequest'], true) || !$sessionId) {
            return false;
        }

        $user = Auth::guard('api')->user();
        if (!$user) {
            return false;
        }

        return DB::table($table)
            ->join('astrologers', 'astrologers.id', '=', $table.'.astrologerId')
            ->where($table.'.id', $sessionId)
            ->where(function ($query) use ($table, $user, $astrologerOnly) {
                $query->where('astrologers.userId', $user->id);
                if (!$astrologerOnly) {
                    $query->orWhere($table.'.userId', $user->id);
                }
            })->exists();
    }
}
