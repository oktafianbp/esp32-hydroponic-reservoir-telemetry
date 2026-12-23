<picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/header-dark.svg">
  <source media="(prefers-color-scheme: light)" srcset="assets/header-light.svg">
  <img alt="ESP32 Hydroponic Climate and Ultrasonic Reservoir Telemetry System" src="assets/header-light.svg" width="880">
</picture>

# ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System

[![Hydroponic PHP Security & Firmware CI](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml/badge.svg)](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml)
[![Interactive Portfolio](https://img.shields.io/badge/Portfolio_Case_Study-oktafianbp.github.io-0B5D4E)](https://oktafianbp.github.io/projects/hydroponic-telemetry/)

**Embedded Ultrasonic Low-Water Interlock & Parameterized PHP/MySQL Telemetry Stack**
Author: **Oktafian Bayu Prakosa, S.T.** ([Case Study (/projects/hydroponic-telemetry/)](https://oktafianbp.github.io/projects/hydroponic-telemetry/) · [Prototype Demo (YouTube)](https://youtu.be/wnlTxblHokY) · [System Walkthrough (YouTube)](https://youtu.be/6qaqLRQbFCo) · [Lab 08 Report](https://oktafianbp.github.io/labs/08-hydroponic-reservoir-telemetry/) · [Retrospective ADR](docs/adr/0001-architecture.md) · [LinkedIn](https://linkedin.com/in/oktafianbp))

![ESP32 Hydroponic Telemetry Architecture](docs/system_architecture.svg)

---

## 1. Executive Overview

Nutrient reservoirs in hydroponic greenhouses suffer pump dry-run damage when evaporation drops water levels unnoticed, while naive PHP ingestion scripts frequently expose SQL injection and stored XSS vulnerabilities.

This project combines an **ESP32** sensing node (`HC-SR04` ultrasonic depth gauge + `DHT22` microclimate sensor + local `< 20.0 cm` / `>= 20.0 cm` status LEDs) with a session-authenticated **PHP / MySQL 8.0** backend (`login.php`, `post_data.php`, `view_data.php`, `docs/schema.sql`) hardened with `FILTER_VALIDATE_FLOAT`, prepared MySQLi statements, `htmlspecialchars()` XSS escaping, and environment-injected DB credentials.

---

## 2. Evidence-Tier Verification Matrix

| Verification Scope | Evidence Tier | Verified Outcome & Boundary |
| :--- | :---: | :--- |
| **Ultrasonic Reservoir Interlock (`20.0 cm`)** | **Bench / Recorded Demo** | `HC-SR04` time-of-flight (`distance = duration * 0.034 / 2`, `2 s` cycle) drives safe LED (`< 20.0 cm` -> `CUKUP`) and low-water alert LED (`>= 20.0 cm` -> `KURANG`); verified in hardware demo videos |
| **PHP SQLi/XSS Hygiene & MySQL Schema** | **Automated CI** | `php -l` across PHP endpoints + `tests/test_security_and_thresholds.py` verify `getenv('DB_PASS')`, prepared statements, and `htmlspecialchars()` alongside [`docs/schema.sql`](docs/schema.sql) |
| **ESP32 Firmware Build** | **Automated CI** | `arduino-cli` compiles `hydroponic-iot-monitor.ino` for `esp32:esp32:esp32` (`DHT sensor library`, `Adafruit Unified Sensor`) |
| **Reservoir & Climate Stress Curves (Lab 08)** | **Simulation** | `notebooks/08_hydroponic_ultrasonic_interlock_and_climate.ipynb` models evaporation and threshold dynamics |

---

## 3. Arc42 / C4 Architecture, Pinout & Database Schema

```mermaid
flowchart LR
  ESP["ESP32 + HC-SR04 + DHT22"] -->|">= 20.0 cm Alert"| CUT["Local Low-Water LED (GPIO 14)"]
  ESP -->|"HTTP POST (2 s)"| API["post_data.php (FILTER_VALIDATE_FLOAT + Prepared MySQLi)"]
  API --> DB["MySQL 8.0 sensor_data (users + data tables)"]
  DB --> UI["view_data.php (Session Auth + XSS Escaped)"]
```

### Hardware Pinout Summary

Annotated pinout reference (`pinout_08_hydroponic_telemetry.svg`, also archived at `docs/pinout_08_hydroponic_telemetry.svg`) is published on the [Hydroponic Telemetry Case Study page](https://oktafianbp.github.io/projects/hydroponic-telemetry/?view=pinout).

| Peripheral | ESP32 Pin | Firmware Constant (`hydroponic-iot-monitor.ino`) | Role |
| :--- | :--- | :--- | :--- |
| **DHT22 Climate Sensor** | `GPIO 15` | `DHTPIN 15`, `DHTTYPE DHT22` | Ambient temperature (deg C) and relative humidity (%) |
| **HC-SR04 Ultrasonic Sensor** | `GPIO 23` (TRIG), `GPIO 22` (ECHO) | `TRIG_PIN 23`, `ECHO_PIN 22` | Reservoir clearance distance (`cm`); `>= 20.0 cm` triggers `KURANG` |
| **Status Indicators** | `GPIO 12` (Safe LED), `GPIO 14` (Alert LED) | `LED_PIN1 12`, `LED_PIN2 14` | Immediate local tank-level indication |

### Database Schema (`docs/schema.sql`)

[`docs/schema.sql`](docs/schema.sql) provisions database `sensor_data` with exact InnoDB tables queried by the PHP endpoints:
* `users` (`id`, `username`, `password`, `created_at`) for `login.php`
* `data` (`id`, `temperature`, `humidity`, `distance`, `led1_status`, `led2_status`, `status_air`, `timestamp`) with `idx_data_timestamp` for `post_data.php` and `view_data.php`

---

## 4. Retrospective Architecture Decision Record (MADR v4.0)

* [ADR-0001 (Retrospective)](docs/adr/0001-architecture.md): Environment-injected DB credentials, prepared MySQLi statements, `docs/schema.sql`, and Rev B electrical/auth hardening.

---

## 5. Known Limitations & Rev B Engineering Roadmap

1. **Rev B 5 V -> 3.3 V Resistor Divider on `HC-SR04` `ECHO` (`GPIO 22`):** Standard `5 V` `HC-SR04` modules output a `5 V` pulse on `ECHO` directly into ESP32 `GPIO 22` (`3.3 V` max). **Rev B** inserts a `1k / 2k` voltage divider on `ECHO -> GPIO 22` or migrates to a native `3.3 V` `HC-SR04P` sensor.
2. **Rev B Authentication & Transport Security:** `login.php` currently checks unsalted SHA-256 hex digests, and `post_data.php` accepts unauthenticated HTTP POST frames. **Rev B** migrates user passwords to PHP `password_hash()` (Argon2id/bcrypt), enforces HTTPS TLS, and requires an HMAC/bearer API token on `post_data.php`.
3. **Rev B Waterproof Sensing & Closed-Loop Pump Relay:** Replace open-capsule `HC-SR04` with waterproof `JSN-SR04T` and add an opto-isolated pump cut-off relay on low water.

---

## 6. Documentation Map (Diataxis) & Local Verification

### Tutorial (Quickstart)

1. Import [`docs/schema.sql`](docs/schema.sql) into MySQL 8.0 and export environment variables from `.env.example` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. Run PHP lint and Python security checks locally:
   ```bash
   php -l login.php
   php -l post_data.php
   php -l view_data.php
   python -m unittest discover -s tests -v
   ```

### How-To Guides

* Flash `hydroponic-iot-monitor.ino` after updating Wi-Fi SSID/password and `serverName` locally (never commit live credentials).
* Launch [Colab Lab 08](https://colab.research.google.com/github/oktafianbp/esp32-hydroponic-reservoir-telemetry/blob/main/notebooks/08_hydroponic_ultrasonic_interlock_and_climate.ipynb) to inspect simulated reservoir interlock curves.

### Reference

* [`docs/schema.sql`](docs/schema.sql) · [`docs/openapi.yaml`](docs/openapi.yaml) · [`docs/colab_08_hydroponic_interlock.svg`](docs/colab_08_hydroponic_interlock.svg) · [`docs/colab_08_summary.json`](docs/colab_08_summary.json)
* [SECURITY.md](SECURITY.md) · [CHANGELOG.md](CHANGELOG.md) · [GitLab Mirror](https://gitlab.com/oktafianbp)

### Explanation

Combining prepared MySQLi statements, `FILTER_VALIDATE_FLOAT`, and an explicit MySQL 8.0 schema keeps the ingestion boundary clean and auditable while the Rev B roadmap addresses GPIO voltage protection and production auth hardening.

## License

Released under the [MIT License](LICENSE). Copyright (c) 2026 Oktafian Bayu Prakosa, S.T.
