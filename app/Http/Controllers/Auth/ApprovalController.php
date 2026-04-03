<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsByUserType;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    use RedirectsByUserType;
    use RedirectsUsers;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Request $request)
    {
        return $request->user()->is_approved
            ? redirect($this->redirectPath())
            : view('auth.awaits-approval');
    }
}
