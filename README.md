# reCAPTCHA

A simple, plug-and-play Laravel package for rendering and validating Google reCAPTCHA widgets in your forms.

Instead of wiring up script tags, HTTP verification requests, and custom validation rules manually, enable reCAPTCHA and
protect any form with a single Blade component and a FormRequest trait.

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
    - [1. Configure environment variables](#1-configure-environment-variables)
    - [2. Render the widget and script stack](#2-render-the-widget-and-script-stack)
    - [3. Validate the form request](#3-validate-the-form-request)
- [Configuration](#configuration)
    - [Environment variables](#environment-variables)
    - [Customizing](#customizing-configservicesphp)
    - [Publishing the Blade view](#publishing-the-blade-view)
- [Usage](#usage)
    - [Blade component](#blade-component)
    - [Standalone validation rule](#standalone-validation-rule)
    - [Programmatic verification](#programmatic-verification)
- [Contributions](#contributions)
- [License](#license)

## Requirements

- PHP 8.4 or higher
- Laravel 13 or higher

## Installation

Install the package via Composer:

```bash
composer require xumaflux/recaptcha
```

Laravel will register the package automatically.

## Quick Start

### 1. Configure environment variables

reCAPTCHA is disabled by default. To turn it on, add your keys to `.env`:

```env
RECAPTCHA_ENABLED=true
RECAPTCHA_SITE_KEY=your_site_key
RECAPTCHA_SECRET_KEY=your_secret_key
```

### 2. Render the widget and script stack

Ensure your layout renders the `scripts` Blade stack (where the Google reCAPTCHA script is pushed once):

```blade
<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
</head>
<body>
    @yield('content')

    @stack('scripts')
</body>
</html>
```

Then place `<x-recaptcha />` inside your form:

```blade
<form method="POST" action="/contact">
    @csrf
    <input type="email" name="email" />
    <x-recaptcha />
    <button type="submit">Submit</button>
</form>
```

### 3. Validate the form request

Add the `HasRecaptcha` trait to your `FormRequest`:

```php
use Illuminate\Foundation\Http\FormRequest;
use Xumaflux\Recaptcha\Concerns\HasRecaptcha;

class ContactFormRequest extends FormRequest
{
    use HasRecaptcha;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email'],
        ];
    }
}
```

When `RECAPTCHA_ENABLED=true`, the trait automatically validates the `g-recaptcha-response` field. When disabled, the
widget is not rendered and validation is skipped.

## Configuration

### Environment variables

reCAPTCHA is configured through the following environment variables:

- `RECAPTCHA_ENABLED` (default: `false`): enables or disables reCAPTCHA rendering and validation globally.
- `RECAPTCHA_SITE_KEY` (default: empty): your Google reCAPTCHA site key.
- `RECAPTCHA_SECRET_KEY` (default: empty): your Google reCAPTCHA secret key.
- `RECAPTCHA_TIMEOUT` (default: `5`): request timeout in seconds when verifying tokens with Google.

If your application uses configuration caching, run `php artisan config:clear` (or `php artisan config:cache` in
production) after changing environment variables.

### Customizing `config/services.php`

No separate configuration file is required. The package recursively merges its defaults under `services.recaptcha`, so
you may override any individual key in your application's `config/services.php`:

```php
'recaptcha' => [
    'enabled' => filter_var(env('RECAPTCHA_ENABLED', false), FILTER_VALIDATE_BOOL),
    'site_key' => env('RECAPTCHA_SITE_KEY', ''),
    'secret_key' => env('RECAPTCHA_SECRET_KEY', ''),
    'timeout' => filter_var(env('RECAPTCHA_TIMEOUT', 5), FILTER_VALIDATE_INT, [
        'options' => ['default' => 5, 'min_range' => 1],
    ]),
],
```

### Publishing the Blade view

If you want to customize the component markup or script stack name, publish the view using Artisan:

```bash
php artisan vendor:publish --provider="Xumaflux\Recaptcha\RecaptchaServiceProvider"
```

This copies the component template to `resources/views/vendor/recaptcha/components/recaptcha.blade.php`.

## Usage

### Blade component

Any HTML attributes passed to `<x-recaptcha />` are merged onto the widget container, including `class` and Google
reCAPTCHA `data-*` options:

```blade
<x-recaptcha class="my-4" data-theme="dark" data-size="compact" />
```

The widget language (`hl`) defaults to your application's current locale (converted to BCP 47 hyphen format, e.g.
`pt_BR` to `pt-BR`). You can override it per component:

```blade
<x-recaptcha hl="es" />
```

### Standalone validation rule

You can use `RecaptchaRule` directly outside of a `FormRequest`:

```php
use Xumaflux\Recaptcha\Rules\RecaptchaRule;

$request->validate([
    'g-recaptcha-response' => ['bail', 'required', 'string', new RecaptchaRule()],
]);
```

### Programmatic verification

Use the `Recaptcha` service directly when you need manual control:

```php
use Xumaflux\Recaptcha\Recaptcha;

if (Recaptcha::isEnabled()) {
    $isValid = Recaptcha::verify($request->string('g-recaptcha-response')->toString());
}
```

## Contributions

Found a bug or want to propose an improvement? Feel free to open an issue or submit a pull request.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).
