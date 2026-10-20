<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.login.index'));
