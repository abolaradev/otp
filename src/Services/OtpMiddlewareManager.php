<?php

namespace Abolaradev\Otp\Services;

use Abolaradev\Otp\Middleware\EnsuringOtpIssuance;
use Illuminate\Routing\Route;

class OtpMiddlewareManager
{
    /**
     * Register the OTP middleware alias.
     *
     * @return void
     */
    private static function register(): void
    {
        $router = app('router');

        $router->aliasMiddleware('otp', EnsuringOtpIssuance::class);
    }

    /**
     * Register the OTP middleware macro on the Route class.
     *
     * The macro allows attaching the OTP issuance middleware
     * to individual routes with an optional purpose argument.
     *
     * @return void
     */
    private static function macro(): void
    {
        Route::macro('otp', function (?string $purpose = null) {
            $purpose ??= config('otp.token_purpose');

            return $this->middleware(
                EnsuringOtpIssuance::class . ':' . $purpose
            );
        });
    }

    /**
     * Apply OTP middleware registrations and macros.
     *
     * @return void
     */
    public static function apply(): void
    {
        self::register();
        self::macro();
    }
}