<?php

namespace App\Repositories\Admin;

interface AdminInterface
{
    public function saveLoginHistory(): bool;
}
