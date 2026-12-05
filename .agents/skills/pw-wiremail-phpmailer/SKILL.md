---
name: pw-wiremail-phpmailer
description: "Use when sending emails via ProcessWire WireMailPHPMailer (PHPMailer v7), configuring SMTP/DSN/Sendmail/XOAUTH2/DKIM settings, testing mail delivery with FakePHPMailer, or troubleshooting outbound mail security and demo-mode guards."
---

# ProcessWire WireMailPHPMailer Skill

Use `WireMailPHPMailer` through ProcessWire's native `$this->wire()->mail` API to send plain-text, HTML, multipart, CC/BCC, and attachment emails backed by PHPMailer v7.

## Quick Usage

```php
<?php

declare(strict_types=1);

namespace ProcessWire;

$mail = $this->wire()->mail->new();
$sent = $mail
	->to('recipient@example.com', 'Recipient Name')
	->cc('copy@example.com')
	->bcc('archive@example.com')
	->from('noreply@example.com', 'Site Name')
	->subject('Order Confirmation')
	->body('Your order is confirmed.')
	->bodyHTML('<p>Your order is confirmed.</p>')
	->send();
```

## Configuration & Security Guardrails

- **SMTP DSN:** Use `smtp://` or `smtps://` only. Query parameters are restricted to safe transport options (`SMTPAutoTLS`, `Timeout`, `SMTPKeepAlive`, `AuthType`, `Helo`, `CharSet`, `Encoding`, `SMTPDebug`) with header-sensitive values CRLF-sanitized.
- **XOAUTH2:** Use `Totoglu\WireMailPHPMailer\OAuthProvider` (`google`, `yahoo`, `microsoft`, `azure`) with the matching optional Composer package installed.
- **Attachments:** Only non-symlink local files without `..` traversal, stream wrappers, or `site/config*.php` paths are accepted.
- **Debug & Demo Mode:** `Debugoutput` defaults to `'error_log'`. When `$config->demo` is enabled, outbound sends, OAuth2 callbacks, and admin test emails are blocked.
- **Testing:** Inject `FakePHPMailer` via `$mail->setMailer($fake)` and run `php vendor/bin/wire test site/modules/WireMailPHPMailer/tests --json`.
- **Full API Reference:** See `site/modules/WireMailPHPMailer/API.md` for all public method signatures and configuration contracts.
