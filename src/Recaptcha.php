<?php

declare(strict_types=1);

namespace Xumaflux\Recaptcha;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

final readonly class Recaptcha
{
    /**
     * Determine whether reCAPTCHA is enabled in the application configuration.
     *
     * @return bool
     */
    public static function isEnabled(): bool
    {
        return Config::boolean('services.recaptcha.enabled', false);
    }

    /**
     * Verify a reCAPTCHA token against Google's siteverify endpoint.
     *
     * @param string $token
     * @return bool
     * @throws \InvalidArgumentException
     * @throws \UnexpectedValueException
     */
    public static function verify(string $token): bool
    {
        if (($token = trim($token)) === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout(Config::integer('services.recaptcha.timeout', 5))
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => self::getSecretKey(),
                    'response' => $token,
                ]);
        } catch (ConnectionException) {
            return false;
        }

        return $response->successful() && $response->json('success') === true;
    }

    /**
     * Retrieve and validate the reCAPTCHA secret key.
     *
     * @return non-empty-string
     * @throws \InvalidArgumentException
     * @throws \UnexpectedValueException
     */
    private static function getSecretKey(): string
    {
        $value = trim(Config::string('services.recaptcha.secret_key', ''));

        if ($value === '') {
            throw new UnexpectedValueException('The reCAPTCHA secret key is not configured.');
        }

        return $value;
    }
}
