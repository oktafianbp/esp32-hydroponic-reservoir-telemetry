# ESP32 Hydroponic Climate & Ultrasonic Reservoir Monitor

[![Hydroponic PHP Security & Firmware CI](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml/badge.svg)](https://github.com/oktafianbp/esp32-hydroponic-reservoir-telemetry/actions/workflows/ci.yml)

Embedded hydroponic tank monitor combining an ESP32 ultrasonic depth interlock (`HC-SR04`) and `DHT22` climate sensor with a session-authenticated PHP/MySQL dashboard.

* **Case Study & Pinout:** [oktafianbp.github.io/projects/hydroponic-telemetry/](https://oktafianbp.github.io/projects/hydroponic-telemetry/)
* **Hardware Demo:** [Prototype Demo (YouTube)](https://youtu.be/wnlTxblHokY) · [System Walkthrough (YouTube)](https://youtu.be/6qaqLRQbFCo)
* **Companion Simulation Lab:** [Lab 08 Report](https://oktafianbp.github.io/labs/08-hydroponic-reservoir-telemetry/)

## What It Does

* Samples reservoir clearance every `2 s` using an `HC-SR04` (`distance = duration * 0.034 / 2`) alongside ambient temperature and humidity from a `DHT22`.
* Drives immediate local status LEDs: `< 20.0 cm` sets `CUKUP` (normal water level, Green LED) and `>= 20.0 cm` sets `KURANG` (low water alert, Red LED).
* Sends readings via HTTP POST to [`post_data.php`](post_data.php), which validates floats (`FILTER_VALIDATE_FLOAT`), writes via prepared MySQLi statements into `sensor_data.data`, and renders escaped history in [`view_data.php`](view_data.php) behind [`login.php`](login.php).

## Hardware Pinout

| Peripheral | ESP32 Pin | Firmware Constant (`hydroponic-iot-monitor.ino`) | Role |
| :--- | :--- | :--- | :--- |
| **DHT22 Sensor** | `GPIO 15` | `DHTPIN 15`, `DHTTYPE DHT22` | Temperature (`°C`) and relative humidity (`%`) |
| **HC-SR04 Ultrasonic** | `GPIO 23` (TRIG), `GPIO 22` (ECHO) | `TRIG_PIN 23`, `ECHO_PIN 22` | Tank clearance (`cm`); `>= 20.0 cm` triggers `KURANG` |
| **Status LEDs** | `GPIO 12` (Safe), `GPIO 14` (Alert) | `LED_PIN1 12`, `LED_PIN2 14` | Local reservoir-level indicators |

Annotated wiring diagram: [`docs/pinout_08_hydroponic_telemetry.svg`](docs/pinout_08_hydroponic_telemetry.svg).

## Database & Local Verification

1. Import [`docs/schema.sql`](docs/schema.sql) into MySQL 8.0 (`sensor_data` database with `users` and `data` tables) and set environment variables from `.env.example` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. Run syntax and security checks locally:
   ```bash
   php -l login.php
   php -l post_data.php
   php -l view_data.php
   python -m unittest discover -s tests -v
   ```
3. Before flashing [`hydroponic-iot-monitor.ino`](hydroponic-iot-monitor.ino), set your local Wi-Fi credentials and server IP without committing secrets. GitHub Actions compiles the sketch with `arduino-cli` (`esp32:esp32:esp32`).

## Known Limitations (Next Revision)

1. **`HC-SR04` `ECHO` voltage divider:** Standard 5 V `HC-SR04` modules drive 5 V onto `GPIO 22` (3.3 V rated). Insert a `1 kOhm / 2 kOhm` divider on `ECHO -> GPIO 22` or switch to a 3.3 V `HC-SR04P` / waterproof `JSN-SR04T`.
2. **Auth & transport hardening:** `login.php` uses SHA-256 hex hashes and `post_data.php` accepts unauthenticated local-LAN HTTP POST frames. For internet-facing deployment, migrate passwords to `password_hash()` (Argon2id/bcrypt), require HTTPS, and add an HMAC/bearer API token on `post_data.php`.
3. **Closed-loop pump cutoff:** Add an opto-isolated relay to cut the circulation pump automatically on low water.

## License

Released under the [MIT License](LICENSE).
