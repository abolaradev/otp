<?php

namespace Abolaradev\Otp\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class OtpInstallCommand extends Command
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'otp:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the OTP feature into the application';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $this->newLine();

        $this->components->task('Publishing OTP resources', function () {
            $this->callSilent('vendor:publish', [
                '--tag' => 'otp',
            ]);
        });

        $this->components->task('Installing default OTP channels', function () {
            $channels = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'stubs' . DIRECTORY_SEPARATOR . 'channels';

            $files = File::files($channels);

            $channelDirectory = app_path('Otp/Channels');

            if (! File::isDirectory($channelDirectory)) {
                File::makeDirectory($channelDirectory, recursive: true);
            }

            foreach ($files as $file) {
                $fileName = $file->getFilename();
                $filePath = $file->getPathname();

                $stub = File::get($filePath);

                $channelPath = Str::of($fileName)
                    ->start($channelDirectory . DIRECTORY_SEPARATOR)
                    ->remove('.stub');

                File::put($channelPath, $stub);
            }
        });

        $this->components->task('Creating OTP log file', function () {
            $otpLogger = storage_path('logs/otp.log');

            File::ensureDirectoryExists(dirname($otpLogger));

            File::put($otpLogger, '');
        });

        $this->newLine();

        $this->components->info('OTP has been successfully installed.');

        return self::SUCCESS;
    }
}