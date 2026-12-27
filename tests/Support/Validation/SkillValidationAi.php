<?php

declare(strict_types=1);

namespace CodebarAg\CodingGuidelines\Tests\Support\Validation;

/**
 * Reads the provider-neutral settings of the AI skill validation:
 * AI_PROVIDER, AI_API_KEY, AI_MODEL and AI_URL.
 */
final class SkillValidationAi
{
    public const string DEFAULT_PROVIDER = 'azure';

    public const string DEFAULT_MODEL = 'gpt-6-2-sol';

    public static function provider(): string
    {
        return self::read('AI_PROVIDER') ?? self::DEFAULT_PROVIDER;
    }

    public static function key(): ?string
    {
        return self::read('AI_API_KEY');
    }

    /**
     * The model name. With Azure this is the name of the deployment.
     */
    public static function model(): string
    {
        return self::read('AI_MODEL') ?? self::DEFAULT_MODEL;
    }

    /**
     * The base URL of the provider. An Azure Foundry URL may be given with or
     * without the trailing "/openai/v1": the SDK appends that part itself.
     */
    public static function url(): ?string
    {
        $url = self::read('AI_URL');

        if ($url === null) {
            return null;
        }

        $url = rtrim($url, '/');

        if (self::provider() === 'azure') {
            $url = (string) preg_replace('#/openai(/v1)?$#', '', $url);
        }

        return $url;
    }

    /**
     * The reason the validation cannot run, or null when it can.
     */
    public static function missing(): ?string
    {
        if (self::key() === null) {
            return 'AI_API_KEY is not set';
        }

        if (self::provider() === 'azure' && self::url() === null) {
            return 'AI_URL is not set (required for the azure provider)';
        }

        return null;
    }

    /**
     * The config values that point the Laravel AI SDK at the chosen provider.
     *
     * @return array<string, string>
     */
    public static function config(): array
    {
        $provider = self::provider();
        $config = [];

        if (self::key() !== null) {
            $config["ai.providers.{$provider}.key"] = self::key();
        }

        if (self::url() !== null) {
            $config["ai.providers.{$provider}.url"] = self::url();
        }

        if ($provider === 'azure') {
            $config['ai.providers.azure.deployment'] = self::model();
        }

        return $config;
    }

    private static function read(string $name): ?string
    {
        $value = env($name);

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return trim($value);
    }
}
