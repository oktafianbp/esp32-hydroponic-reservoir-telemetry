#include <WiFi.h>
#include <HTTPClient.h>
#include <DHT.h>

// Definisi pin dan tipe sensor
#define DHTPIN 15
#define DHTTYPE DHT22

#define TRIG_PIN 23
#define ECHO_PIN 22

// Definisi pin untuk LED
#define LED_PIN1 12
#define LED_PIN2 14

// Kredensial WiFi - GANTI dengan milikmu sendiri sebelum upload / commit
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";

// URL server PHP - sesuaikan dengan alamat server lokal/hosting-mu
const char* serverName = "http://YOUR_SERVER_IP/sensor_data/post_data.php";

DHT dht(DHTPIN, DHTTYPE);

void setup() {
  Serial.begin(115200);
  dht.begin();

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  // Inisialisasi pin untuk LED
  pinMode(LED_PIN1, OUTPUT);
  pinMode(LED_PIN2, OUTPUT);

  // Menghubungkan ke WiFi
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.println("Connecting to WiFi...");
  }
  Serial.println("Connected to WiFi");
}

void loop() {
  // Membaca suhu dan kelembapan dari DHT22
  float humidity = dht.readHumidity();
  float temperature = dht.readTemperature();

  // Membaca jarak dari sensor ultrasonik
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);
  long duration = pulseIn(ECHO_PIN, HIGH);
  float distance = duration * 0.034 / 2;

  // Menampilkan data di Serial Monitor
  Serial.print("Temperature: ");
  Serial.print(temperature);
  Serial.print(" *C, Humidity: ");
  Serial.print(humidity);
  Serial.print(" %, Distance: ");
  Serial.print(distance);
  Serial.println(" cm");

  // Mengendalikan LED berdasarkan jarak
  if (distance < 20) {
    digitalWrite(LED_PIN1, HIGH); // LED 1 menyala jika jarak kurang dari 20 cm (ukuran air tercapai)
    digitalWrite(LED_PIN2, LOW);  // LED 2 mati jika jarak kurang dari 20 cm
  } else {
    digitalWrite(LED_PIN1, LOW);  // LED 1 mati jika jarak lebih dari atau sama dengan 20 cm
    digitalWrite(LED_PIN2, HIGH); // LED 2 menyala jika jarak lebih dari atau sama dengan 20 cm (ukuran air belum tercapai)
  }

  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    // Menghubungkan ke server
    http.begin(serverName);

    // Mengatur header HTTP
    http.addHeader("Content-Type", "application/x-www-form-urlencoded");

    // Menyiapkan data untuk dikirim
    String httpRequestData = "temperature=" + String(temperature) + "&humidity=" + String(humidity) + "&distance=" + String(distance);

    // Mengirim request
    int httpResponseCode = http.POST(httpRequestData);

    // Memeriksa kode respons
    if (httpResponseCode > 0) {
      String response = http.getString();
      Serial.println(httpResponseCode);
      Serial.println(response);
    } else {
      Serial.print("Error on sending POST: ");
      Serial.println(httpResponseCode);
    }

    // Mengakhiri koneksi
    http.end();
  } else {
    Serial.println("WiFi Disconnected");
  }

  // Menunggu sebelum pembacaan berikutnya
  delay(2000);
}
