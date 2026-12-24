<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class IntakeFormData
{
    public static function forUser($userId): array
    {
        if (! $userId) {
            return ['error' => 'Unauthorized', 'status' => 401, 'recordList' => [], 'default_time' => null];
        }

        return [
            'message' => 'Chat Intake Form Get Successfully',
            'status' => 200,
            'recordList' => DB::table('intakeform')->where('userId', $userId)->get()->map(fn ($row) => (array) $row)->all(),
            'default_time' => DB::table('systemflag')->where('name', 'defaultcalltime')->value('value'),
        ];
    }
}