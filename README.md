<picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/header-dark.svg">
  <source media="(prefers-color-scheme: light)" srcset="assets/header-light.svg">
  <img alt="ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System" src="assets/header-light.svg" width="880">
</picture>

# ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System

[![Hydroponic PHP Security & Firmware CI](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml/badge.svg)](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml)
[![Interactive Portfolio](https://img.shields.io/badge/Portfolio_Case_Study-oktafianbp.github.io-047857)](https://oktafianbp.github.io/#work-embedded)

End-to-end embedded sensing and web telemetry stack combining an **ESP32** controller (`DHT22` microclimate + `HC-SR04` ultrasonic depth gauge + `<= 20 cm` hardware low-water safety interlock) with a session-authenticated **PHP / MySQL** dashboard hardened with parameterized prepared statements, XSS output escaping, and environment-injected DB configuration.

* **Live Hardware Demonstration:** [Watch Prototype Demo (YouTube)](https://youtu.be/wnlTxblHokY) · [System Walkthrough (YouTube)](https://youtu.be/6qaqLRQbFCo) · [Zero-Login Colab Lab 08 Report](https://oktafianbp.github.io/labs/08-hydroponic-reservoir-telemetry/) · [Open in Google Colab](https://colab.research.google.com/github/oktafianbp/esp32-hydroponic-reservoir-telemetry/blob/main/notebooks/08_hydroponic_ultrasonic_interlock_and_climate.ipynb)

![ESP32 Hydroponic Telemetry Architecture](docs/system_architecture.svg)

## Key Engineering Features

* **Reservoir Protection Interlock:** Evaluates `HC-SR04` ultrasonic time-of-flight (`distance = duration * 0.034 / 2`) every `2 s` and switches status indicators when tank depth drops below safe threshold (`distance >= 20 cm` triggers refill alert).
* **Microclimate Acquisition:** Samples greenhouse ambient temperature and relative humidity via `DHT22` on `GPIO 15`.
* **Security-Hardened PHP Endpoints:** Environment-based DB configuration (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`), `FILTER_VALIDATE_FLOAT` ingestion checks, MySQLi prepared statements across all endpoints (`login.php`, `post_data.php`, `view_data.php`), and `htmlspecialchars()` output escaping.

## Deployment & CI Verification

1. Copy `.env.example` values into web-server environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. Provision MySQL tables (`users`, `data`) and flash `hydroponic-iot-monitor.ino` with local Wi-Fi credentials.
3. CI automatically runs `php -l` syntax checks and security/threshold tests on every commit.

## Author & Portfolio

* **Oktafian Bayu Prakosa, S.T.** ([Live Portfolio](https://oktafianbp.github.io/#work-embedded) · [LinkedIn](https://www.linkedin.com/in/oktafianbp/))

---

## Architecture Overview

```mermaid
flowchart LR
  ESP["ESP32 + HC-SR04 + DHT22"] -->|"<= 20cm Alert"| CUT["Local Low-Water Indicator"]
  ESP -->|"HTTPS POST"| API["post_data.php (Prepared SQLi Safe)"]
  API --> DB["MySQL Dashboard (Session + XSS Escaped)"]
```

## Governance, Decisions & Dual-Forge Mirror

* **Architecture Decision Record:** [ADR 0001](docs/adr/0001-architecture.md)
* **Security & Changelog:** [SECURITY.md](SECURITY.md) | [CHANGELOG.md](CHANGELOG.md)
* **GitLab Dual-Forge Profile:** [gitlab.com/oktafianbp](https://gitlab.com/oktafianbp) (automated push sync via `.github/workflows/mirror-gitlab.yml`)

<!-- DIATAXIS_V7_START -->
---

## 1. Tutorial (Quickstart)

1. Copy `.env.example` variables and provision the `users` / `data` MySQL schema.
2. Run `python -m unittest discover -s tests -v` and `php -l` across PHP endpoints.
## 2. How-To Guides

- Configure environment credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) rather than hardcoding secrets.
- Inspect the `<= 20 cm` ultrasonic tank interlock logic before adjusting tank geometry.

## 3. Reference

- [OpenAPI 3.1 Specification](docs/openapi.yaml)
- [ADR 0001](docs/adr/0001-architecture.md)
- PHP endpoints (`login.php`, `post_data.php`, `view_data.php`) with prepared MySQLi statements
## 4. Explanation

Separating parameter-bound SQL ingestion (`FILTER_VALIDATE_FLOAT`) from XSS-escaped operator views ensures embedded ESP32 telemetry cannot become an injection vector on shared PHP hosts.
<!-- DIATAXIS_V7_END -->
