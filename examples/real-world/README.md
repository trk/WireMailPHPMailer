# Aegean Voyages Real-World Example Pack (WireMailPHPMailer)

Production-ready transactional mail examples for **Aegean Voyages** (`aegeanvoyages.example`) using `WireMailPHPMailer` (PHPMailer v7).

## Files

- `charter-confirmation-mail.php`: Sends a multi-recipient HTML + plain-text charter booking confirmation with `cc`, `bcc`, safe local PDF attachment, and DSN credential redaction on error logs.
- `oauth2-and-dkim-config.php`: Demonstrates inspecting `OAuthProvider` availability (`Google`, `Microsoft`, `Azure`, `Yahoo`) and using `setMailer()` for zero-network Pest tests.
