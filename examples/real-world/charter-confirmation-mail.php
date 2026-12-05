<?php

declare(strict_types=1);

namespace ProcessWire;

/**
 * Aegean Voyages (aegeanvoyages.example)
 * Send a charter option confirmation with CC, BCC, and a safe PDF itinerary attachment.
 *
 * @var WireMailTools $mail
 * @var WireLog $log
 */
$mailer = $wire->mail->new();

$itineraryPdf = $wire->config->paths->assets . 'brochures/aegean-horizon-gocek.pdf';

$mailer
	->to('guest@aegeanvoyages.example', 'Elena Rossi')
	->cc('broker@aegeanvoyages.example', 'Aegean Booking Desk')
	->bcc('archive@aegeanvoyages.example')
	->from('bookings@aegeanvoyages.example', 'Aegean Voyages')
	->subject('Booking Option Confirmed: M/Y Aegean Horizon (Gocek)')
	->body("Your 7-night option hold from Gocek Marina is confirmed.\nPlease review the attached itinerary.")
	->bodyHTML('<p>Your 7-night option hold from <strong>Gocek Marina</strong> is confirmed.</p>');

if (is_file($itineraryPdf) && !is_link($itineraryPdf)) {
	$mailer->attachment($itineraryPdf, 'Aegean-Horizon-Itinerary.pdf');
}

$sentCount = $mailer->send();

if ($sentCount === 0) {
	$safeError = WireMailPHPMailer::redactDsnCredentials('SMTP delivery failed for booking confirmation.');
	$wire->log->save('mail-errors', $safeError);
}
