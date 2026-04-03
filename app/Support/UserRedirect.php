<?php

namespace App\Support;

use App\Models\User;

class UserRedirect
{
    public static function afterLogin(?User $user): string
    {
        if (! $user) {
            return url('/');
        }

        if ($user->canAccessDashboard()) {
            return url('/admin');
        }

        return route('frontend.account');
    }
}
