<?php

declare(strict_types=1);

namespace Xumaflux\Recaptcha;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Xumaflux\Recaptcha\Views\Recaptcha as RecaptchaComponent;

class RecaptchaServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'recaptcha');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../resources/views' => $this->app->resourcePath('views/vendor/recaptcha'),
            ]);
        }

        Blade::component(RecaptchaComponent::class, 'recaptcha');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->replaceConfigRecursivelyFrom(__DIR__ . '/../config/services.php', 'services');
    }
}
