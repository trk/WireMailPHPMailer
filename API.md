# WireMailPHPMailer API Reference

`WireMailPHPMailer` extends `ProcessWire\WireMail` (`Module`, `ConfigurableModule`) to integrate **PHPMailer v7** into ProcessWire with SMTP, Sendmail, PHP `mail()`, DSN configuration, DKIM signing, and XOAUTH2 support.

---

## 1. Main Module: `ProcessWire\WireMailPHPMailer`

Resolve via `$mail = $this->wire()->mail->new();` or `$mail = $this->wire()->modules->get('WireMailPHPMailer');`.

| Method | Signature | Return | Description |
|---|---|---|---|
| `WireMailPHPMailer.info.php` | `WireMailPHPMailer.info.php` | `array<string, mixed>` | Static metadata (`version: 155`, `singular: false`, `autoload: false`, `requires: ProcessWire>=3.0.210, PHP>=8.4.0`). |
| `init` | `$mail->init()` | `void` | Initializes default mail properties and module state. |
| `to` | `$mail->to(string\|array\|null $email = null, ?string $name = null)` | `static` | Set recipient(s); passing `null` also clears CC and BCC recipients. |
| `cc` | `$mail->cc(string\|array\|null $email = null, ?string $name = null)` | `static` | Set or clear CC recipient(s). |
| `bcc` | `$mail->bcc(string\|array\|null $email = null, ?string $name = null)` | `static` | Set or clear BCC recipient(s). |
| `attachment` | `$mail->attachment(string\|array\|null $value, string $filename = '')` | `static` | Attach local file(s); rejects stream wrappers, null bytes, `..` segments, symlinks, and `site/config*.php`. |
| `set` | `$mail->set(string $key, mixed $value)` | `static` | Supports standard `WireMail` keys plus `cc`, `bcc`, `attachments`, and PHPMailer config overrides. |
| `get` | `$mail->get(string $key)` | `mixed` | Return a stored email property (`cc`, `bcc`, `attachments`, or parent `WireMail` key). |
| `getArray` | `$mail->getArray()` | `array<string, mixed>` | Return all email data including `cc` and `bcc`. |
| `setMailer` | `$mail->setMailer(?PHPMailer $mailer)` | `static` | Inject a custom `PHPMailer` transport or test double. |
| `getInstance` | `$mail->getInstance(bool $initialize = true, bool $exceptions = false)` | `PHPMailer` | Build or reset and configure a `PHPMailer` instance from module settings. |
| `redactDsnCredentials` | `WireMailPHPMailer::redactDsnCredentials(string $text)` | `string` | Redacts `smtp://` / `smtps://` userinfo credentials (including email-shaped usernames) from log/error strings. |
| `___send` | `$mail->send()` | `int` | Hookable send method; returns sent recipient count (`0` on failure or `$config->demo`), always resets state in `finally`. |

---

## 2. OAuth2 Provider Enum: `Totoglu\WireMailPHPMailer\OAuthProvider`

Backed `string` enum with cases: `Google ('google')`, `Yahoo ('yahoo')`, `Microsoft ('microsoft')`, `Azure ('azure')`.

| Method | Return | Description |
|---|---|---|
| `label()` | `string` | Translated human-readable provider label. |
| `packageName()` | `string` | Composer package name required for XOAUTH2 with this provider. |
| `providerClass()` | `string` | Fully-qualified upstream OAuth2 client provider class. |
| `authorizationOptions()` | `array<string, mixed>` | Provider-specific options passed to `getAuthorizationUrl()`. |
| `isInstalled()` | `bool` | Whether the optional Composer provider package is autoloadable. |
| `hasRequiredCredentials(string $clientId, string $clientSecret)` | `bool` | Checks required client credentials (`clientSecret` optional for `Azure`). |
| `createProvider(array $config)` | `?object` | Instantiates the provider client when credentials and package are present. |

---

## 3. Configuration: `ProcessWire\WireMailPHPMailerConfig`

- Extends `ProcessWire\ModuleConfig` (`getInputfields(): InputfieldWrapper`) with fieldsets: `TabGeneral`, `TabRouting`, `TabTransport` (`Sendmail`, `SMTP`, `OAuth2`), `TabDKIM`, `TabAdvanced`, `TabTest`.
- **Write-only secrets:** `dsn`, `Password`, `OAuthClientSecret`, `OAuthRefreshToken`, `DKIM_passphrase`, and `DKIM_private_string` are masked before `Inputfield::render` and preserved on blank POST saves unless checked in `_clear_secrets`.
- **Security defaults:** `Debugoutput` defaults to `'error_log'`; `dsn` uses `type="password"` and allows only `smtp`/`smtps` schemes with allowlisted query keys; `$config->demo` blocks both `___send()` and `_test_email`.
