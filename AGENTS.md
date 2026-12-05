---
description: "Use when modifying or extending ProcessWire\\WireMailPHPMailer (Totoglu\\WireMailPHPMailer) — PHPMailer v7 transport, SMTP DSN allowlisting, XOAUTH2 OAuthProvider, DKIM signing, write-only secret config masking, or outbound email tests."
---

# AI Agent Architecture Guidelines for `WireMailPHPMailer`

## Context Pointers

- **Public method signatures, `OAuthProvider` enum, and configuration contract:** read [`API.md`](API.md).
- **Consumer usage, SMTP/DSN/XOAUTH2 recipes, and security guardrails:** read [`.agents/skills/pw-wiremail-phpmailer/SKILL.md`](.agents/skills/pw-wiremail-phpmailer/SKILL.md).

## Internal Module Architecture (`site/modules/WireMailPHPMailer/`)

1. **Standalone Layering Boundary (`tests/Unit/LayeringTest.php`):**
   - Depends only on ProcessWire core (`>= 3.0.210`), PHP `>= 8.4`, and bundled `phpmailer/phpmailer: ^7.2`.
   - Zero references to sibling or upper-layer `site/modules/*` modules.
   - Single-point `WireClassLoader::addNamespace('Totoglu\\WireMailPHPMailer', __DIR__ . '/src/')` in `__construct()` (no `require_once` cross-file shims between `WireMailPHPMailerConfig.php` and `WireMailPHPMailer.module.php`).

2. **Security & Transport Invariants:**
   - **S1 Debug Leakage:** Default `Debugoutput` is `'error_log'`; `Debugoutput` is allowlisted to `['echo', 'html', 'error_log']`. Whenever `SMTPDebug > 0`, `Debugoutput` is wrapped in a redacting closure covering `AUTH XOAUTH2`, `AUTH PLAIN`, `AUTH LOGIN`, `AUTH CRAM-MD5`, `334` challenge response lines, `Authorization: Bearer`, and `redactDsnCredentials()`, while non-CLI non-debug/non-superuser requests suppress direct echo and route output to `WireLog`.
   - **S2 Write-Only Admin Secrets:** `dsn` (`type="password"`), `Password`, `OAuthClientSecret`, `OAuthRefreshToken`, `DKIM_passphrase`, and `DKIM_private_string` are masked in `getInputfields()` and preserved on blank POST saves.
   - **S3 DSN Allowlist:** `sanitizeSmtpDsn()` restricts schemes to `smtp` / `smtps` and filters query parameters to `ALLOWED_DSN_QUERY_KEYS` (blocking `action_function`, `Sendmail`, `SMTPOptions`, `Debugoutput`, `DKIM_*`).
   - **S4 Exception & State Safety:** `getInstance()` runs inside `___send()`'s `try/finally` block, redacting DSN credentials in logged errors and always calling `resetMessageState(true)`.
   - **S5/S6/S7:** Local attachments and `DKIM_private` reject stream wrappers, `\0`, `..`, symlinks, and (for attachments) `site/config*.php`; transport/DKIM header properties pass through `sanitizeHeaderValue()`; `$config->demo` blocks both `___send()` and `_test_email`.

3. **Translations & Sequential Verification Gates:**
   - Keep all 6 `languages/{en,tr,de,fr,es,ru}.csv` packs synchronized with `LanguagePorter::exportCsv` (`tests/Unit/LanguagePacksTest.php`), and start every test file with `<?php // __(file-not-translatable)`.
   - Run sequentially:
     1. `php vendor/bin/wire version --json`
     2. `php vendor/bin/wire boost:validate --module=WireMailPHPMailer --strict --json`
     3. `./vendor/bin/phpstan analyse -c site/modules/WireMailPHPMailer/phpstan.neon --no-progress --memory-limit=1G`
     4. `php vendor/bin/wire test site/modules/WireMailPHPMailer/tests --json`
