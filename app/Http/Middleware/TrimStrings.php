<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
    /**
     * Los campos que NO se deben recortar.
     *
     * @var array<int,string>
     */
    protected $except = [
        // 'password',
        // 'password_confirmation',
    ];
}
