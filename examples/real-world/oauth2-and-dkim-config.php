<?php

declare(strict_types=1);

namespace ProcessWire;

use PHPMailer\PHPMailer\PHPMailer;
use Totoglu\WireMailPHPMailer\OAuthProvider;

/**
 * Aegean Voyages (aegeanvoyages.example)
 * Inspect OAuth2 provider readiness and inject a custom PHPMailer test double.
 */
$provider = OAuthProvider::Google;

$readiness = [
	'provider' => $provider->value,
	'label' => $provider->label(),
	'package' => $provider->packageName(),
	'installed' => $provider->isInstalled(),
];

// Injecting a custom PHPMailer instance (e.g. for deterministic unit tests)
/** @var WireMailPHPMailer $mailer */
$mailer = $wire->modules->get('WireMailPHPMailer');
$customTransport = $mailer->getInstance(true, true);
$customTransport->Timeout = 15;
$mailer->setMailer($customTransport);
