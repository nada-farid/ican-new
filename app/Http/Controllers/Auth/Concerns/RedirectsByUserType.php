<?php

namespace App\Http\Controllers\Auth\Concerns;

use App\Support\UserRedirect;

trait RedirectsByUserType
{
    public function redirectTo()
    {
        return UserRedirect::afterLogin(auth()->user());
    }
}
