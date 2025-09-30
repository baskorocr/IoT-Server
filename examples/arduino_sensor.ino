#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";
const char* serverURL = "http://your-server.com/api/iot/data";
const char* apiKey = "YOUR_DEVICE_API_KEY"; // Get from web interface

void setup() {
    Serial.begin(115200);
    WiFi.begin(ssid, password);
    
    while (WiFi.status() != WL_CONNECTED) {
        delay(1000);
        Serial.println("Connecting to WiFi...");
    }
    Serial.println("Connected to WiFi!");
}

void loop() {
    sendSensorData();
    delay(5000); // Send data every 5 seconds
}

void sendSensorData() {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(serverURL);
        http.addHeader("Content-Type", "application/json");
        http.addHeader("Authorization", "Bearer " + String(apiKey));
        
        // Create sensor data
        StaticJsonDocument<300> doc;
        doc["data"]["temperature"] = random(20, 35) + (random(0, 100) / 100.0);
        doc["data"]["humidity"] = random(40, 80) + (random(0, 100) / 100.0);
        doc["data"]["pressure"] = random(1000, 1020) + (random(0, 100) / 100.0);
        doc["data"]["timestamp"] = millis();
        
        String jsonString;
        serializeJson(doc, jsonString);
        
        int httpResponseCode = http.POST(jsonString);
        
        if (httpResponseCode > 0) {
            String response = http.getString();
            Serial.println("HTTP Response: " + String(httpResponseCode));
            Serial.println("Response: " + response);
        } else {
            Serial.println("Error sending data: " + String(httpResponseCode));
        }
        
        http.end();
    } else {
        Serial.println("WiFi not connected");
    }
}
