<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');
require_once __DIR__ . '/../includes/functions_api.php';


$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['city']) && !empty($_GET['city'])) {
        $city = trim($_GET['city']);
        $weatherData = getWeatherData($city);

        if ($weatherData) {
            $response['success'] = true;
            $response['data'] = [
                'city' => $weatherData['name'],
                'country' => $weatherData['sys']['country'],
                'temperature' => $weatherData['main']['temp'],
                'description' => $weatherData['weather'][0]['description'],
                'icon' => $weatherData['weather'][0]['icon'],
                'humidity' => $weatherData['main']['humidity'],
                'pressure' => $weatherData['main']['pressure'],
                'wind_speed' => $weatherData['wind']['speed'],
                'coordinates' => [
                    'lat' => $weatherData['coord']['lat'],
                    'lon' => $weatherData['coord']['lon']
                ]
            ];
        } else {
            $response['message'] = 'City not found or API error';
        }

    } elseif (isset($_GET['lat']) && isset($_GET['lon'])) {
        $lat = floatval($_GET['lat']);
        $lon = floatval($_GET['lon']);
        $weatherData = getWeatherByCoords($lat, $lon);

        if ($weatherData) {
            $response['success'] = true;
            $response['data'] = [
                'city' => $weatherData['name'],
                'country' => $weatherData['sys']['country'],
                'temperature' => $weatherData['main']['temp'],
                'description' => $weatherData['weather'][0]['description'],
                'icon' => $weatherData['weather'][0]['icon'],
                'humidity' => $weatherData['main']['humidity'],
                'pressure' => $weatherData['main']['pressure'],
                'wind_speed' => $weatherData['wind']['speed'],
                'coordinates' => [
                    'lat' => $weatherData['coord']['lat'],
                    'lon' => $weatherData['coord']['lon']
                ]
            ];
        } else {
            $response['message'] = 'Location not found or API error';
        }

    } else {
        $response['message'] = 'Please provide city name or coordinates';
    }
}

echo json_encode($response);
?>