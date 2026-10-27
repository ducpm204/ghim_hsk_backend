<?php

namespace App\Repositories\Admin;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminRepository implements AdminInterface
{
    public function saveLoginHistory(): bool
    {
        $user = Auth::guard('admin')->user();
        $user->last_login = Carbon::now();

        return $user->saveOrFail();
    }
}
