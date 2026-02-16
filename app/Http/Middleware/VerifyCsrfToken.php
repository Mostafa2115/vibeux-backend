<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs التي سيتم استثناءها من التحقق من CSRF.
     */
    protected $except = [
        'register',
        'login',
        'logout',
        'users/*',
        'projects/*',
        'surveys/*',
        'ux-stages/*'
    ];
}
