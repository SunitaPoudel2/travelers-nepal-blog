<?php
require_once '../api/config_api.php';

/**
 * Make API call using cURL
 * @param string $url - API endpoint URL
 * @return array|false - Decoded JSON response or false on failure
 */
function makeApiCall($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200 && $response) {
        return json_decode($response, true);
    }

    return false;
}

/**
 * Get weather data for a city
 * @param string $city - City name
 * @return array|false - Weather data or false on failure
 */
function getWeatherData($city) {
    $url = WEATHER_API_URL . "?q=" . urlencode($city) . "&appid=" . WEATHER_API_KEY . "&units=metric";
    return makeApiCall($url);
}

/**
 * Get weather by coordinates
 * @param float $lat - Latitude
 * @param float $lon - Longitude
 * @return array|false - Weather data or false on failure
 */
function getWeatherByCoords($lat, $lon) {
    $url = WEATHER_API_URL . "?lat={$lat}&lon={$lon}&appid=" . WEATHER_API_KEY . "&units=metric";
    return makeApiCall($url);
}

/**
 * Format temperature
 * @param float $temp - Temperature in Celsius
 * @return string - Formatted temperature
 */
function formatTemperature($temp) {
    return round($temp) . "°C";
}

/**
 * Get weather icon URL
 * @param string $icon - Icon code from API
 * @return string - Complete icon URL
 */
function getWeatherIcon($icon) {
    return "https://openweathermap.org/img/wn/{$icon}@2x.png";
}
?>
