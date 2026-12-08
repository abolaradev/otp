<?php

namespace Abolaradev\Otp\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

use function Laravel\Prompts\note;

class MakeOtpChannelCommand extends Command
{
    protected $signature = "otp:channel {channel}";

    protected $description = "Create a new OTP notification channel.";

    /**
     * Generate the template for the OTP notification channel class.
     *
     * @return string The generated PHP class template.
     */
    protected function template(): string
    {
        $channelClassName = Str::studly($this->argument('channel'));
        $stubPath = dirname(__DIR__,2)."\stubs\channel.php.stub";
        $stub = file_get_contents($stubPath);
        $channelClass = str_replace('{{ class }}',$channelClassName , $stub);
        
        return $channelClass;
    }

    /**
     * Execute the OTP notification channel creation command.
     *
     * Creates the Channels directory when it does not exist and generates
     * the requested OTP notification channel class.
     *
     * @return int The command exit status.
     */
    public function handle(): int
    {
        $channelDirectory = app_path('Otp\Channels');

        if (!File::isDirectory($channelDirectory)) {
            File::makeDirectory(
                path: $channelDirectory,
                recursive: true
            );
        }

        $channelPath = Str::of($this->argument('channel'))
                          ->studly()
                          ->start($channelDirectory . DIRECTORY_SEPARATOR)
                          ->finish('.php');

        if(File::isFile($channelPath)) {
            $this->components->error('OTP Notification Channel already exists!');
        }else{
            File::put($channelPath,$this->template());
            $this->components->info('OTP Notification Channel created successfully!');
        }

        note("at: [$channelPath]");

        return self::SUCCESS;
    }
}