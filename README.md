# WireMailPHPMailer

> **Documentation:** [docs.totoglu.com/wire-mail-phpmailer/](https://docs.totoglu.com/wire-mail-phpmailer/)

A robust, modern integration of the popular [PHPMailer](https://github.com/PHPMailer/PHPMailer) library for the ProcessWire CMS/CMF. This module transparently extends the core `WireMail` class, allowing you to use advanced mailing features via familiar API calls, or access the native `PHPMailer` instance directly for fine-grained control.

## Requirements

- **ProcessWire:** `3.0.210` or newer
- **PHP:** `8.4` or newer (Strict Types enforced)

## Installation

```bash
composer require trk/processwire-php-mailer
php vendor/bin/wire module:install --name=WireMailPHPMailer
```

Or install manually:

1. Copy the module files into your `site/modules/WireMailPHPMailer/` directory.
2. In the ProcessWire admin, go to **Modules \> Refresh**.
3. Locate **WireMailPHPMailer** under the *WireMail* section and click **Install**.
4. Configure your SMTP, Sendmail, or PHP Mail settings directly via the module's configuration screen.

*(Note: The module comes pre-packaged with the PHPMailer library in the `vendor` directory. You do not need to run Composer manually unless you are doing custom developmental modifications.)*

## Usage

You can use the module through the standard ProcessWire `WireMail` API or access the underlying `PHPMailer` instance directly.

### 1. The Classic WireMail Way (Recommended)

This approach seamlessly integrates into existing ProcessWire core API workflows.

```php
<?php

declare(strict_types=1);

namespace ProcessWire;

$mail = $this->wire()->mail->new();

$mail->from('from@example.com')
	->fromName('Sender Name')
	->to('to@example.com')
	->cc('cc@example.com')
	->bcc('bcc@example.com')
	->subject('Your Subject Here')
	->body('This is the plain-text message body.')
	->bodyHTML('<h1>This is the HTML message body</h1>')
	->send();
```

### 2. The Native PHPMailer Way

If you need advanced configuration, inline embeds, or specific PHPMailer features, you can interact with the `PHPMailer` instance directly.

> **Note:** Calling `$wireMail->getInstance()->send()` directly bypasses `WireMailPHPMailer::___send()` guards (`$config->demo` blocking, DSN error redaction, and automatic `resetMessageState(true)`). Prefer `$this->wire()->mail->new()->send()` whenever possible.

```php
<?php

declare(strict_types=1);

namespace ProcessWire;

/** @var WireMailPHPMailer $wireMail */
$wireMail = $this->wire()->modules->get('WireMailPHPMailer');

$mail = $wireMail->getInstance();

$mail->addAddress('email@domain.ltd', 'Recipient Name');
$mail->isHTML(true);
$mail->Subject = 'Advanced PHPMailer Usage';
$mail->Body = '<h1>Hello World</h1><p>ProcessWire + PHPMailer</p>';
$mail->AltBody = 'Hello World - ProcessWire + PHPMailer';

if ($mail->send()) {
	echo 'Message has been sent.';
} else {
	echo 'Message could not be sent. Mailer Error: ' . $this->wire()->sanitizer->entities($mail->ErrorInfo);
}
```

## Features & Configuration

The module provides an extensive settings page in the ProcessWire admin (`Modules > Configure > WireMailPHPMailer`):

| Setting | Type | Default | Description |
|---|---|---|---|
| `Mailer` | `string` | `mail` | Transport backend: `mail`, `sendmail`, or `smtp`. |
| `dsn` | `string` | `''` | Write-only SMTP DSN (`smtp://` or `smtps://`) overriding discrete SMTP host/port/TLS/auth fields. |
| `Host` | `string` | `localhost` | SMTP host(s), semicolon-delimited for fallback. |
| `Port` | `int` | `587` | SMTP server port (`587` TLS, `465` SSL). |
| `SMTPSecure` | `string` | `tls` | Encryption mode (`tls`, `ssl`, or empty). |
| `SMTPAuth` | `bool` | `false` | Enable SMTP authentication using `Username`/`Password` or XOAUTH2. |
| `AuthType` | `string` | `''` | Auth mechanism (`CRAM-MD5`, `LOGIN`, `PLAIN`, `XOAUTH2`). |
| `OAuthProvider` | `string` | `google` | OAuth2 provider (`google`, `yahoo`, `microsoft`, `azure`). |
| `DKIM_domain` | `string` | `''` | DKIM signing domain paired with selector, identity, and private key. |
| `Debugoutput` | `string` | `error_log` | Debug output sink (`error_log`, `echo`, or `html`; redacting closure active when `SMTPDebug > 0`). |
| `_clear_secrets` | `array` | `[]` | Checkboxes to explicitly clear any stored write-only secret on save. |

## XOAUTH2 (Google, Microsoft, Yahoo, Azure) Support

WireMailPHPMailer supports natively injecting XOAUTH2 authentication directly into ProcessWire's unified `WireMail` flow via the underlying PHPMailer engine.

Because OAuth2 providers are heavy, this module allows you to selectively install the right provider package to the root workspace using Composer, keeping the module core lightweight.

### 1. Install an OAuth2 Provider Library
From your ProcessWire project root (where the main `composer.json` is located), require the provider:
- **For Google:** `composer require league/oauth2-google`
- **For Yahoo:** `composer require hayageek/oauth2-yahoo`
- **For Microsoft:** `composer require stevenmaguire/oauth2-microsoft`
- **For Azure:** `composer require greew/oauth2-azure-provider`

### 2. Configure XOAUTH2 Settings
1. Go to **Modules > Configure > WireMailPHPMailer**.
2. Select **XOAUTH2** under `Auth Type`.
3. Fill out the **OAuth2 Settings** block that appears below it:
   - Select the **OAuth Provider** (Google, Yahoo, Microsoft, or Azure).
   - Enter your **OAuth Email** (the account initiating sending).
   - Provide your **Client ID** and **Client Secret**.
   - *(Azure Only)* Specify your **Tenant ID** (or leave default `common`).
4. **Save** the module settings.

### 3. Generate a Refresh Token
After saving your `Client ID` and `Client Secret`, an **Authorize via {Provider}** button will appear in the settings.
1. Click the authorization button.
2. Follow the prompt to consent and log into your provider account.
3. You will be redirected back securely to the module's setup page, where the module automatically pulls and saves your **Refresh Token**.

That's it! WireMailPHPMailer will intercept ProcessWire's Mail sends and handle token refreshes in the background natively.

## Support & Links

- [`API.md`](API.md) — Full public API and `OAuthProvider` reference
- [`AGENTS.md`](AGENTS.md) — Internal architecture and security invariants
- [PHPMailer Documentation & Wiki](https://github.com/PHPMailer/PHPMailer/wiki)
- [PHPMailer Advanced Examples](https://github.com/PHPMailer/PHPMailer/tree/master/examples)

## Hooks, Security & Permissions

- **Hookable send:** `WireMailPHPMailer::send()` (`___send()`) returns the sent recipient count (`0` on failure or `$config->demo`) and resets message state in `finally`.

```php
<?php

declare(strict_types=1);

namespace ProcessWire;

$wire->addHookAfter('WireMailPHPMailer::send', function (HookEvent $event): void {
	$sentCount = (int) $event->return;
	if ($sentCount === 0) {
		$event->wire()->log->save('mail-audit', 'Outbound email failed or was blocked.');
	}
});
```

- **Write-only secrets:** `dsn`, `Password`, `OAuthClientSecret`, `OAuthRefreshToken`, `DKIM_passphrase`, and `DKIM_private_string` are masked before `Inputfield::render`, preserved on blank saves, and can be cleared via `_clear_secrets`.
- **Transport & path hardening:** `Debugoutput` defaults to `'error_log'` (redacting SMTP `AUTH`/`334`/XOAUTH2 credentials and DSN secrets whenever `SMTPDebug > 0`), SMTP DSNs restrict schemes to `smtp`/`smtps` with allowlisted header-sanitized query keys, and attachments reject stream wrappers, symlinks, `..` traversal, and `site/config*.php`.
- **Demo mode:** When `$config->demo` is enabled, outbound email delivery, OAuth2 token callbacks, and admin `_test_email` sends are blocked.

## License

MIT License.