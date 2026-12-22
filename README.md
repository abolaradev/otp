# Laravel OTP

A simple and flexible Laravel package for generating, sending, storing, and verifying One-Time Passwords (OTP) through configurable delivery channels.

## Features

* Automatic OTP generation with configurable length and expiration
* Support for different OTP purposes
* Separate APIs for OTP issuance and verification
* Built-in Log, SMS.ir, and Mail channels
* Support for custom OTP channels
* Securely hash OTP tokens before storing them in cache
* Prevent issuing a new OTP while an active token exists
* Built-in rate limiting for OTP issuance and verification
* Localized and customizable OTP exceptions
* Retrieve the remaining TTL of an active OTP
* Built-in Blade Timer Component for OTP countdown

## Installation

Install the package using Composer:

```bash
composer require abolaradev/otp -W
```

Install the built-in OTP channels and logger:

```bash
php artisan otp:install
```

Running the `otp:install` command performs the following steps:

1. **Publishes package resources**, including:
   - Configuration file to `config/otp.php`
   - Assets to `public/vendor/otp`
   - Language files to `lang/vendor/otp`

2. **Installs the built-in OTP channels** (SMS, Mail, and Log) into `app/Otp/Channels`.

3. **Creates the OTP log file** at `storage/logs/otp.log` and register the `otp` logger in `config/logging.php`.

## Configuration

After publishing the configuration file, you can configure the package through `config/otp.php`:

```php
<?php

use App\Channels\LogChannel;
use App\Channels\MailChannel;
use App\Channels\SmsIrChannel;

return [

    'default' => env('OTP_DEFAULT_CHANNEL', 'log'),

    'token_length' => env('OTP_TOKEN_LENGTH', 6),

    'token_purpose' => env('OTP_TOKEN_PURPOSE', 'default'),

    'token_expiration' => env('OTP_TOKEN_EXPIRATION', 120),

    'rate_limiter' => [
        'max_attempts' => env('OTP_RATE_LIMIT_MAX_ATTEMPTS', 5),
        'decay_seconds' => env('OTP_RATE_LIMIT_DECAY_SECONDS', 3600),
    ],

    'queue' => true,

    'channels' => [

        'log' => [
            'driver' => LogChannel::class,
        ],

        'sms' => [
            'smsir' => [
                'driver' => SmsIrChannel::class,
                'api_key' => env('SMSIR_API_KEY'),
                'template_id' => env('SMSIR_TEMPLATE_ID'),
            ],
        ],

        'mail' => [
            'driver' => MailChannel::class,
        ],

    ],

];
```

## Usage

### Sending an OTP

```php
use Abolaradev\Otp\Facades\Otp;

Otp::to('09123457890')
    ->dispatch();
```

The OTP code is generated automatically during dispatch.

### Setting the OTP Length

```php
Otp::to('09123457890')
    ->length(5)
    ->dispatch();
```

Leading zeros are supported.

### Setting the OTP Expiration

The expiration time is specified in seconds:

```php
Otp::to('09123457890')
    ->expiration(180)
    ->dispatch();
```

### Setting the OTP Purpose

```php
Otp::to('09123457890')
    ->purpose('login')
    ->dispatch();
```

### Selecting a Channel

```php
Otp::to('09123457890')
    ->channel('smsir')
    ->dispatch();
```

These options can also be configured globally in `config/otp.php`.

## Verifying an OTP

```php
Otp::from('09123457890')
    ->purpose('login')
    ->token('123456')
    ->verify();
```

After successful verification, the OTP is consumed and cannot be reused.

# Channels

The package provides the following built-in channels:

* **Log** — stores OTP information in `storage/logs/otp.log`
* **SMS.ir** — sends OTP messages through SMS.ir
* **Mail** — sends OTP messages through Laravel's mail notification system

The built-in channels are installed using:

```bash
php artisan otp:install
```

There is no need to publish the channel classes separately.

## Channel Configuration

Channel-specific settings are configured through the `channels` key in `config/otp.php`:

```php
'channels' => [

    'log' => [
        'driver' => LogChannel::class,
    ],

    'sms' => [
        'smsir' => [
            'driver' => SmsIrChannel::class,
            'api_key' => env('SMSIR_API_KEY'),
            'template_id' => env('SMSIR_TEMPLATE_ID'),
        ],
    ],

    'mail' => [
        'driver' => MailChannel::class,
    ],

],
```

The default channel can be configured using:

```php
'default' => env('OTP_DEFAULT_CHANNEL', 'log'),
```

# Creating a Custom Channel

Create a custom OTP channel using:

```bash
php artisan otp:channel {your-channel-name}
```

The generated channel class is stored in:

```text
app/Channels
```

The generated class follows this structure:

```php
namespace App\Channels;

use Abolaradev\Otp\Interfaces\ShouldOtpChannel;
use Abolaradev\Otp\Notifications\OtpNotification;

class MySmsChannel implements ShouldOtpChannel
{
    /**
     * Send the OTP notification through the custom OTP channel.
     *
     * Resolves the OTP payload from the notification and provides access
     * to the recipient and OTP token for custom delivery implementation.
     *
     * @param object $notifiable The entity receiving the notification.
     * @param OtpNotification $notification The OTP notification instance.
     *
     * @return void
     */
    public function send( object $notifiable,OtpNotification $notification): void
    {
        $otp = $notification->toOtpPayload($notifiable);

        $recipient = $otp->getRecipient();
        $token = $otp->getToken();

        // Implement the delivery logic for this channel ...
    }
}
```

## Registering a Custom Channel

Add your custom channel to the appropriate channel group in `config/otp.php`.

For example, for a custom SMS channel:

```php
'channels' => [

    'sms' => [

        'smsir' => [
            'driver' => SmsIrChannel::class,
            'api_key' => env('SMSIR_API_KEY'),
            'template_id' => env('SMSIR_TEMPLATE_ID'),
        ],

        'mysms' => [
            'driver' => MySmsChannel::class,
        ],

    ],

],
```

Then use the channel when dispatching an OTP:

```php
Otp::to('09123457890')
    ->channel('mysms')
    ->dispatch();
```

You can also make your custom channel the default:

```php
'default' => env('OTP_DEFAULT_CHANNEL', 'mysms'),
```


## Middleware

The OTP package provides a dedicated middleware to protect OTP verification pages from unauthorized direct access.

This middleware ensures that users can only access an OTP verification page if an OTP has already been successfully issued to them.

In other words, users cannot directly navigate to a verification page unless an OTP has been sent as part of the corresponding verification process.

You can apply this middleware using either the `otp()` route macro or Laravel's standard `middleware()` method.

### Using the `otp()` Route Macro

```php
Route::livewire('/verify', 'pages::auth.user.verify')
    ->name('verify')
    ->otp('user-login');

// Admin verification
Route::livewire('/admin/verify', 'pages::auth.admin.verify')
    ->name('verify-2')
    ->otp('admin-login');
```

### Using the Standard Middleware Method

Alternatively, you can use Laravel's built-in `middleware()` method:

```php
Route::livewire('/verify', 'pages::auth.user.verify')
    ->name('verify')
    ->middleware('otp:user-login');
```

### Purpose Parameter

The `purpose` parameter identifies a specific OTP verification flow.

**Important:** The purpose specified in the verification middleware must match the purpose used when issuing the OTP.

For example, if you issue an OTP using:

```php
Otp::to($phone)
    ->purpose('user-login')
    ->dispatch();
```

Your verification route must use the same purpose:

```php
Route::livewire('/verify', 'pages::auth.user.verify')
    ->otp('user-login');
```

Examples of different purposes:

- `user-login`: Used for user authentication.
- `admin-login`: Used for administrator authentication.

This separation ensures that an OTP issued for one purpose cannot authorize access to a verification page configured for another purpose.

### Unauthorized Access

If a user attempts to access a protected OTP verification page without a valid OTP issuance associated with the specified purpose, the middleware denies access and returns an HTTP **404 Not Found** response.

This helps prevent unauthorized users from directly accessing verification pages and avoids unnecessarily disclosing the availability of the OTP verification process.

### Default Purpose

If no purpose is provided, the middleware uses the default purpose defined in the package configuration:

```php
'token_purpose' => 'default',
```

Make sure that the purpose used when issuing the OTP matches the purpose configured for the verification route.


# Rate Limiting

Rate limiting is applied separately to OTP issuance and verification.

Configure the limits in `config/otp.php`:

```php
'rate_limiter' => [
    'max_attempts' => env('OTP_RATE_LIMIT_MAX_ATTEMPTS', 5),
    'decay_seconds' => env('OTP_RATE_LIMIT_DECAY_SECONDS', 3600),
],
```

The limit is checked independently for:

* OTP issuance
* OTP verification


# Queue Notifications

The package supports asynchronous OTP notification delivery through Laravel's Queue system.

To enable or disable this feature, configure the `queue` option in `config/otp.php`:

```php
'queue' => true,
```

When enabled, OTP notifications are dispatched to the queue and processed asynchronously by a Laravel Queue Worker.

When disabled, OTP notifications are sent synchronously during the request.

Make sure your Laravel Queue connection is properly configured and a Queue Worker is running when this feature is enabled.

# Exceptions

OTP operations throw `OtpException` when an error occurs.

```php
try {
    Otp::to('09123457890')->dispatch();
} catch (OtpException $e) {
    $this->addError('recipient', $e->getMessage());
}
```

### Customizing Exception Messages

Language files are available under:

```text
lang/vendor/otp/en/exceptions.php
lang/vendor/otp/fa/exceptions.php
```

You can also retrieve a translated message:

```php
$e->getTranslatedMessage(locale: 'fa');
```

# OTP Timer

Get the remaining OTP TTL:

```php
$this->ttl = Otp::timeToLive(
    '09123457890',
    'login'
);
```

Then use the Blade component:

```blade
<x-otp::timer :ttl="$ttl" />
```

To display only the remaining seconds:

```blade
<x-otp::timer :ttl="$ttl" secondsOnly />
```

---

If you find this package useful, please don't forget to give it a ⭐ on GitHub. ❤️

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) for information on how to report security vulnerabilities.

## Credits

* [abolaradev](https://github.com/abolaradev)
* [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
