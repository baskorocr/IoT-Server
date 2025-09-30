#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <DHT.h>

// WiFi credentials
const char* ssid = "Wokwi-GUEST";
const char* password = "";

// Server configuration
const char* serverURL = "https://testproxy.dharmap.com/api/iot/data";
const char* authToken = "Hcea15OZdYJHwq3cOxmjJScCLQjlm1WzuZX5PL4ozM6ny45qhOIvLEsYfT8taUNy";

// DHT sensor
#define DHT_PIN 4
#define DHT_TYPE DHT22
DHT dht(DHT_PIN, DHT_TYPE);

// Device ID
const char* deviceId = "ESP32_001";

void setup() {
  Serial.begin(115200);
  dht.begin();
  
  // Connect to WiFi
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.println("Connecting to WiFi...");
  }
  Serial.println("WiFi connected!");
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    // Read sensor data
    float temperature = dht.readTemperature();
    float humidity = dht.readHumidity();
    
    if (!isnan(temperature) && !isnan(humidity)) {
      sendSensorData(temperature, humidity);
    }
  }
  
  delay(5000); // Send data every 5 seconds
}

void sendSensorData(float temp, float hum) {
  HTTPClient http;
  http.begin(serverURL);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Authorization", "Bearer " + String(authToken));
  
  // Create JSON payload
  StaticJsonDocument<200> doc;
  doc["data"]["device_id"] = deviceId;
  doc["data"]["temperature"] = temp;
  doc["data"]["humidity"] = hum;
  doc["data"]["timestamp"] = "2025-09-30T" + String(millis()/1000) + "Z";
  
  String jsonString;
  serializeJson(doc, jsonString);
  
  int httpResponseCode = http.POST(jsonString);
  
  if (httpResponseCode > 0) {
    String response = http.getString();
    Serial.println("Response: " + response);
  } else {
    Serial.println("Error: " + String(httpResponseCode));
  }
  
  http.end();
}
