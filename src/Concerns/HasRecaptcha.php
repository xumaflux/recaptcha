<?php

declare(strict_types=1);

namespace Xumaflux\Recaptcha\Concerns;

use Xumaflux\Recaptcha\Recaptcha;
use Xumaflux\Recaptcha\Rules\RecaptchaRule;

/**
 * @phpstan-require-extends \Illuminate\Foundation\Http\FormRequest
 * @phpstan-ignore trait.unused
 */
trait HasRecaptcha
{
    /**
     * Get the validation rules for this form request.
     *
     * @return array<array-key, mixed>
     */
    protected function validationRules(): array
    {
        $rules = parent::validationRules();

        if (! Recaptcha::isEnabled()) {
            return $rules;
        }

        $rules['g-recaptcha-response'] = ['bail', 'required', 'string', new RecaptchaRule()];

        return $rules;
    }
}
