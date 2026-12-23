# ADR-0001: Environment-Injected DB Credentials, Prepared MySQLi & Rev B Hardening (Retrospective ADR)

- **Status:** Accepted with Rev B Hardware & Auth Roadmap (Retrospective ADR, updated 2026-12-22)
- **Owner:** Oktafian Bayu Prakosa, S.T.

## Context & Decision

Remove hardcoded database secrets from PHP endpoints (`login.php`, `post_data.php`, `view_data.php`) in favor of environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`), `FILTER_VALIDATE_FLOAT` payload validation, parameterized MySQLi prepared statements, `htmlspecialchars()` XSS escaping, and an explicit MySQL 8.0 schema (`docs/schema.sql`).

## Known Limitations & Rev B Roadmap

- **Rev B 5 V -> 3.3 V Ultrasonic Echo Protection:** Standard `HC-SR04` modules powered at `5 V` drive `5 V` pulses on `ECHO` directly into ESP32 `GPIO 22` (`3.3 V` max). **Rev B** requires a `1k / 2k` resistor voltage divider on `ECHO -> GPIO 22` or migrating to a native `3.3 V` `HC-SR04P` module.
- **Rev B Password Hashing & API Auth:** Upgrade `login.php` from unsalted SHA-256 to `password_hash()` (Argon2id/bcrypt) and add HMAC/bearer token authentication on `post_data.php` over HTTPS.

## Consequences

Eliminates SQL injection, stored XSS, and hardcoded credentials while documenting exact Rev B electrical and authentication hardening steps.
