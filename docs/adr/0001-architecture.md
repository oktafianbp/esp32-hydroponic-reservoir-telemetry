# ADR 0001: Environment-Injected DB Credentials & Prepared MySQLi Statements

* **Status:** Accepted (2026-12-06)
* **Owner:** Oktafian Bayu Prakosa, S.T.

## Context & Decision

Remove hardcoded DB secrets from PHP endpoints in favor of environment variables, FILTER_VALIDATE_FLOAT validation, prepared statements, and htmlspecialchars output escaping.

## Consequences

Protects telemetry ingestion and session views against credential leakage, SQL injection, and stored XSS.
