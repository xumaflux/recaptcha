<?php

declare(strict_types=1);

namespace Xumaflux\Recaptcha\Views;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\View\Component;
use UnexpectedValueException;
use Xumaflux\Recaptcha\Recaptcha as RecaptchaService;

class Recaptcha extends Component
{
    /**
     * Create a new component instance.
     *
     * @param string|null $hl
     */
    public function __construct(
        private readonly ?string $hl = null,
    ) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View
     * @throws \InvalidArgumentException
     * @throws \UnexpectedValueException
     */
    public function render(): View
    {
        return $this->view('recaptcha::components.recaptcha', [
            'hl' => $this->getHl(),
            'siteKey' => $this->getSiteKey(),
        ]);
    }

    /**
     * Determine if the component should be rendered.
     *
     * @return bool
     */
    public function shouldRender(): bool
    {
        return RecaptchaService::isEnabled();
    }

    /**
     * Get the language code used to render the reCAPTCHA widget.
     *
     * @return string
     */
    private function getHl(): string
    {
        $locale = trim($this->hl ?? '');

        return str_replace('_', '-', $locale !== '' ? $locale : App::currentLocale());
    }

    /**
     * Get the reCAPTCHA site key from the configuration.
     *
     * @return non-empty-string
     * @throws \InvalidArgumentException
     * @throws \UnexpectedValueException
     */
    private function getSiteKey(): string
    {
        $value = trim(Config::string('services.recaptcha.site_key', ''));

        if ($value === '') {
            throw new UnexpectedValueException('The reCAPTCHA site key is not configured.');
        }

        return $value;
    }
}
