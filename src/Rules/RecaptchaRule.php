<?php

declare(strict_types=1);

namespace Xumaflux\Recaptcha\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Xumaflux\Recaptcha\Recaptcha;

readonly class RecaptchaRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param string $attribute
     * @param mixed $value
     * @param \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString $fail
     * @return void
     * @throws \InvalidArgumentException
     * @throws \UnexpectedValueException
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! Recaptcha::verify($value)) {
            $fail('The reCAPTCHA verification failed.');
        }
    }
}
