<?php

declare(strict_types=1);

return [
    'recaptcha' => [

        /*
        |--------------------------------------------------------------------------
        | Enabled Status
        |--------------------------------------------------------------------------
        |
        | This value determines whether reCAPTCHA rendering and validation are
        | globally active. When set to false, the widget is not rendered and
        | incoming form requests skip reCAPTCHA verification.
        |
        */

        'enabled' => filter_var(env('RECAPTCHA_ENABLED', false), FILTER_VALIDATE_BOOL),

        /*
        |--------------------------------------------------------------------------
        | Site Key
        |--------------------------------------------------------------------------
        |
        | Your public Google reCAPTCHA site key used to render the widget in
        | Blade views.
        |
        */

        'site_key' => env('RECAPTCHA_SITE_KEY', ''),

        /*
        |--------------------------------------------------------------------------
        | Secret Key
        |--------------------------------------------------------------------------
        |
        | Your private Google reCAPTCHA secret key used on the server side to
        | verify tokens against Google's siteverify endpoint.
        |
        */

        'secret_key' => env('RECAPTCHA_SECRET_KEY', ''),

        /*
        |--------------------------------------------------------------------------
        | Request Timeout
        |--------------------------------------------------------------------------
        |
        | The maximum number of seconds to wait for a response from Google's
        | siteverify endpoint before failing the verification request.
        |
        */

        'timeout' => filter_var(env('RECAPTCHA_TIMEOUT', 5), FILTER_VALIDATE_INT, [
            'options' => ['default' => 5, 'min_range' => 1],
        ]),

    ],
];
