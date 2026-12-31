<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'news/*/view',             // only counts a reader, and must also work on a page that was open for hours
        'saas/payment-return/*',   // payment gateway posts the merchant's browser back here (verified server-side)
    ];
}
