# ESP32 Hydroponic Climate & Ultrasonic Reservoir Telemetry System

End-to-end embedded sensing and web telemetry stack combining an **ESP32** field controller (`DHT22` microclimate sensor + `HC-SR04` ultrasonic reservoir depth gauge + hardware low-water safety interlock) with an authenticated **PHP & MySQL** monitoring dashboard.

## System Architecture

```text
[DHT22 Temp/Humidity] --->
[HC-SR04 Water Level] ---> [ESP32 Wi-Fi Controller] ---> (HTTP POST JSON/Form) ---> [post_data.php]
[Low-Water Interlock] <---       |                                                         |
                         [Local Pump/Alarm Guard]                                    [MySQL DB]
                                                                                           |
                                                                    [login.php -> view_data.php Dashboard]
```

## Key Engineering Features

- **Reservoir Protection Interlock:** Continuously calculates remaining nutrient tank depth via `HC-SR04` ultrasonic time-of-flight and triggers a low-level alert/cutoff state to prevent submersible pump dry-run damage.
- **Microclimate Acquisition:** Samples greenhouse ambient temperature and relative humidity using `DHT22` (`+-0.5 C`, `+-2% RH`).
- **Authenticated Web Portal:** Session-guarded PHP/MySQL dashboard (`login.php`, `logout.php`, `view_data.php`) storing timestamped telemetry logs ingested via `post_data.php`.

## Repository Layout

```text
esp32-hydroponic-reservoir-telemetry/
├── hydroponic-iot-monitor.ino     # ESP32 sensor acquisition, interlock logic & HTTP uplink
├── post_data.php                  # Telemetry ingestion endpoint
├── view_data.php                  # Authenticated telemetry dashboard
├── login.php                      # Session authentication entry
├── logout.php                     # Session termination handler
├── .gitignore
├── LICENSE
└── README.md
```

## Deployment & Configuration

1. **Database & Backend:** Provision a MySQL table for telemetry records and update database credentials in your local PHP environment (use environment variables; never commit production credentials).
2. **Firmware:** Open `hydroponic-iot-monitor.ino`, configure local Wi-Fi SSID/password and the host URL pointing to `post_data.php`, and flash to the ESP32.
3. **Verification:** Confirm HTTP `200 OK` ingestion responses on the ESP32 serial console and verify live sensor updates in `view_data.php`.

## Author & Portfolio

- **Author:** Oktafian Bayu Prakosa, S.T. (Electrical & Industrial Automation Engineer)
- **Interactive Portfolio:** https://bit.ly/oktafianbp-portfolio
- **LinkedIn:** https://www.linkedin.com/in/oktafianbp/
- **GitHub:** https://github.com/oktafianbp
