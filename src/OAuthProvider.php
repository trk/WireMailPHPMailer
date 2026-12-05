<?php

declare(strict_types=1);

namespace Totoglu\WireMailPHPMailer;

use function ProcessWire\__;

/**
 * Supported OAuth2 Providers for XOAUTH2 SMTP authentication
 */
enum OAuthProvider: string
{
	case Google = 'google';
	case Yahoo = 'yahoo';
	case Microsoft = 'microsoft';
	case Azure = 'azure';

	/**
	 * Translated human-readable provider label
	 */
	public function label(): string
	{
		$translated = match ($this) {
			self::Google => __('Google', __FILE__),
			self::Yahoo => __('Yahoo', __FILE__),
			self::Microsoft => __('Microsoft', __FILE__),
			self::Azure => __('Microsoft Azure (Greew)', __FILE__),
		};

		return is_string($translated) ? $translated : $this->name;
	}

	/**
	 * Composer package name required for this provider
	 */
	public function packageName(): string
	{
		return match ($this) {
			self::Google => 'league/oauth2-google',
			self::Yahoo => 'hayageek/oauth2-yahoo',
			self::Microsoft => 'stevenmaguire/oauth2-microsoft',
			self::Azure => 'greew/oauth2-azure-provider',
		};
	}

	/**
	 * Fully-qualified provider class name
	 */
	public function providerClass(): string
	{
		return match ($this) {
			self::Google => '\\League\\OAuth2\\Client\\Provider\\Google',
			self::Yahoo => '\\Hayageek\\OAuth2\\Client\\Provider\\Yahoo',
			self::Microsoft => '\\Stevenmaguire\\OAuth2\\Client\\Provider\\Microsoft',
			self::Azure => '\\Greew\\OAuth2\\Client\\Provider\\Azure',
		};
	}

	/**
	 * Options passed to getAuthorizationUrl()
	 *
	 * @return array<string, mixed>
	 */
	public function authorizationOptions(): array
	{
		return match ($this) {
			self::Google => [
				'prompt' => 'consent',
				'scope' => ['https://mail.google.com/'],
			],
			self::Azure => [
				'scope' => [
					'https://outlook.office.com/SMTP.Send',
					'offline_access',
				],
			],
			self::Yahoo, self::Microsoft => [],
		};
	}

	/**
	 * Whether the underlying Composer package for this provider is installed
	 */
	public function isInstalled(): bool
	{
		return class_exists($this->providerClass());
	}

	/**
	 * Whether the required client credentials are provided
	 */
	public function hasRequiredCredentials(string $clientId, string $clientSecret): bool
	{
		return $clientId !== '' && ($clientSecret !== '' || $this === self::Azure);
	}

	/**
	 * Instantiate the underlying OAuth2 provider if its package is installed
	 *
	 * @param array{clientId?: string, clientSecret?: string, redirectUri?: string, tenantId?: string, extra?: array<string, mixed>} $config
	 */
	public function createProvider(array $config): ?object
	{
		$clientId = $config['clientId'] ?? '';
		$clientSecret = $config['clientSecret'] ?? '';
		$redirectUri = $config['redirectUri'] ?? '';
		$tenantId = $config['tenantId'] ?? 'common';
		$extra = $config['extra'] ?? [];

		if (!$this->hasRequiredCredentials($clientId, $clientSecret) || !$this->isInstalled()) {
			return null;
		}

		$class = $this->providerClass();

		$baseArgs = [
			'clientId' => $clientId,
			'clientSecret' => $clientSecret,
			'redirectUri' => $redirectUri,
		];

		$providerArgs = match ($this) {
			self::Google => ['accessType' => 'offline'],
			self::Azure => [
				'tenantId' => $tenantId !== '' ? $tenantId : 'common',
				'defaultEndPointVersion' => '2.0',
			],
			self::Yahoo, self::Microsoft => [],
		};

		$args = array_replace($baseArgs, $providerArgs, $extra);

		return new $class($args);
	}
}
