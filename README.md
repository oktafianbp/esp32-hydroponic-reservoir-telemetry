<picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/header-dark.svg">
  <source media="(prefers-color-scheme: light)" srcset="assets/header-light.svg">
  <img alt="ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System" src="assets/header-light.svg" width="880">
</picture>

# ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System

[![Hydroponic PHP Security & Firmware CI](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml/badge.svg)](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml)
[![Interactive Portfolio](https://img.shields.io/badge/Portfolio_Case_Study-oktafianbp.github.io-0B5D4E)](https://oktafianbp.github.io/projects/hydroponic-telemetry/)

## 10-Second Executive Summary

End-to-end embedded sensing and web telemetry stack combining an **ESP32** controller (`DHT22` microclimate + `HC-SR04` ultrasonic depth gauge + `>= 20.0 cm` hardware low-water safety interlock) with a session-authenticated **PHP / MySQL** dashboard hardened under **OWASP Top 10:2025** principles (parameterized prepared statements, XSS output escaping, and environment-injected DB configuration).

* **Live Hardware Demonstration & Lab:** [Project Case Study](https://oktafianbp.github.io/projects/hydroponic-telemetry/) · [Watch Prototype Demo (YouTube)](https://youtu.be/wnlTxblHokY) · [System Walkthrough (YouTube)](https://youtu.be/6qaqLRQbFCo) · [Zero-Login Colab Lab 08 Report](https://oktafianbp.github.io/labs/08-hydroponic-reservoir-telemetry/) · [Open in Google Colab](https://colab.research.google.com/github/oktafianbp/esp32-hydroponic-reservoir-telemetry/blob/main/notebooks/08_hydroponic_ultrasonic_interlock_and_climate.ipynb)

![ESP32 Hydroponic Telemetry Architecture](docs/system_architecture.svg)

---

## 1. Architecture, Reconciled Specs & Verified Test Results

| Subsystem | Hardware / Protocol | Verified Threshold / Outcome |
| :--- | :--- | :--- |
| **Reservoir Depth Interlock** | `HC-SR04` ultrasonic sensor (`GPIO 23 / 22`) | Time-of-flight `distance = duration * 0.034 / 2` every `2 s`; triggers refill warning LED at `>= 20.0 cm` |
| **Microclimate Acquisition** | `DHT22` sensor (`GPIO 15`) | Samples greenhouse ambient temperature and relative humidity with thermal alert awareness (`>= 32 °C`) |
| **Hardened Ingestion API** | `post_data.php` (`FILTER_VALIDATE_FLOAT`, MySQLi `prepare()`) | Parameter-bound ingestion with environment-injected DB credentials (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) |
| **Authenticated Operator UI** | `login.php` + `view_data.php` (`htmlspecialchars()`) | Session regeneration on sign-in, XSS-escaped telemetry log, `2 s` live refresh |

### Engineering Decisions & Trade-Offs

* **Ultrasonic Non-Contact Sensing vs Float Switch:** Using `HC-SR04` non-contact time-of-flight avoids mineral scaling and mechanical sticking in nutrient-rich hydroponic reservoirs while triggering the refill interlock cleanly at `>= 20.0 cm` clearance.
* **Parameterized MySQLi + Env Secrets:** Separating parameter-bound ingestion from XSS-escaped operator views prevents SQLi/XSS vectors on shared PHP hosts with zero hardcoded database passwords.

---

## 2. Deployment & CI Verification

1. Copy `.env.example` values into web-server environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. Provision MySQL tables (`users`, `data`) and flash `hydroponic-iot-monitor.ino` with local Wi-Fi credentials.
3. CI automatically runs `php -l` syntax checks and security/threshold tests on every commit.

```bash
python -m unittest discover -s tests -v
```

## Author & Portfolio

* **Oktafian Bayu Prakosa, S.T.** ([Project Case Study](https://oktafianbp.github.io/projects/hydroponic-telemetry/) · [Zero-Login Lab 08](https://oktafianbp.github.io/labs/08-hydroponic-reservoir-telemetry/) · [LinkedIn](https://www.linkedin.com/in/oktafianbp/))

---

## Architecture Overview

```mermaid
flowchart LR
  ESP["ESP32 + HC-SR04 + DHT22"] -->|">= 20.0 cm Alert"| CUT["Local Low-Water Indicator"]
  ESP -->|"HTTPS POST"| API["post_data.php (Prepared SQLi Safe)"]
  API --> DB["MySQL Dashboard (Session + XSS Escaped)"]
```

## Governance, Decisions & Dual-Forge Mirror

* **Architecture Decision Record:** [ADR 0001](docs/adr/0001-architecture.md)
* **Security & Changelog:** [SECURITY.md](SECURITY.md) | [CHANGELOG.md](CHANGELOG.md)
* **GitLab Dual-Forge Profile:** [gitlab.com/oktafianbp](https://gitlab.com/oktafianbp) (automated push sync via `.github/workflows/mirror-gitlab.yml`)

<!-- DIATAXIS_V7_START -->
---

## 3. Documentation Map (Diataxis)

### Tutorial (Quickstart)

1. Copy `.env.example` variables and provision the `users` / `data` MySQL schema.
2. Run `python -m unittest discover -s tests -v` and `php -l` across PHP endpoints.

### How-To Guides

- Configure environment credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) rather than hardcoding secrets.
- Inspect the `>= 20.0 cm` ultrasonic tank interlock logic before adjusting tank geometry.

### Reference

- [OpenAPI 3.1 Specification](docs/openapi.yaml)
- [ADR 0001](docs/adr/0001-architecture.md)
- PHP endpoints (`login.php`, `post_data.php`, `view_data.php`) with prepared MySQLi statements

### Explanation

Separating parameter-bound SQL ingestion (`FILTER_VALIDATE_FLOAT`) from XSS-escaped operator views ensures embedded ESP32 telemetry cannot become an injection vector on shared PHP hosts.
<!-- DIATAXIS_V7_END -->
