<?php

namespace Abolaradev\Otp\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class OtpLogger
{
    /**
     * Register the OTP log channel in the logging configuration.
     *
     * @return void
     */
    public static function register(): void
    {
        $otpLogger = storage_path('logs/otp.log');

        if(File::isFile($otpLogger)){
            $logChannels = config('logging.channels');
            $otpLogChannel = [
                 'otp' => [
                        'driver' => 'single',
                        'path' => $otpLogger,
                        'level' => env('LOG_LEVEL', 'debug'),
                ],
            ];

            $channels = Arr::collapse([
                $logChannels,$otpLogChannel
            ]);

            config([
                'logging.channels' => $channels
            ]);
        }
    }

    /**
     * Create or reset the OTP log file.
     *
     * @return void
     */
    public static function create(): void
    {
        $otpLogger = storage_path('logs/otp.log');

        File::ensureDirectoryExists(dirname($otpLogger));

        File::put($otpLogger, '');
    }
}