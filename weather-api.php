<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Menggunakan API gratis: Open-Meteo (weather) dan Nominatim (geocoding)

function fetchWeatherData($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'WeatherDashboard/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception('HTTP Error: ' . $httpCode . ' - ' . $error);
        }
        
        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('JSON decode error: ' . json_last_error_msg());
        }
        
        return $decoded;
    } else {
        // Fallback ke file_get_contents jika curl tidak tersedia
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'user_agent' => 'WeatherDashboard/1.0'
            ]
        ]);
        
        $response = file_get_contents($url, false, $context);
        
        if ($response === false) {
            throw new Exception('Failed to fetch data from weather service');
        }
        
        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('JSON decode error: ' . json_last_error_msg());
        }
        
        return $decoded;
    }
}

// Database koordinat kota untuk menghindari masalah geocoding API
$cities_db = [
    'jakarta' => ['lat' => -6.2088, 'lon' => 106.8456, 'name' => 'Jakarta, Indonesia'],
    'bandung' => ['lat' => -6.9175, 'lon' => 107.6191, 'name' => 'Bandung, Indonesia'],
    'surabaya' => ['lat' => -7.2575, 'lon' => 112.7521, 'name' => 'Surabaya, Indonesia'],
    'medan' => ['lat' => 3.5952, 'lon' => 98.6722, 'name' => 'Medan, Indonesia'],
    'semarang' => ['lat' => -6.9667, 'lon' => 110.4167, 'name' => 'Semarang, Indonesia'],
    'makassar' => ['lat' => -5.1477, 'lon' => 119.4327, 'name' => 'Makassar, Indonesia'],
    'palembang' => ['lat' => -2.9761, 'lon' => 104.7754, 'name' => 'Palembang, Indonesia'],
    'depok' => ['lat' => -6.4025, 'lon' => 106.7942, 'name' => 'Depok, Indonesia'],
    'tangerang' => ['lat' => -6.1781, 'lon' => 106.6319, 'name' => 'Tangerang, Indonesia'],
    'bekasi' => ['lat' => -6.2349, 'lon' => 106.9896, 'name' => 'Bekasi, Indonesia'],
    'lampung' => ['lat' => -5.45, 'lon' => 105.27, 'name' => 'Bandar Lampung, Indonesia'],
    'london' => ['lat' => 51.5074, 'lon' => -0.1278, 'name' => 'London, United Kingdom'],
    'tokyo' => ['lat' => 35.6762, 'lon' => 139.6503, 'name' => 'Tokyo, Japan'],
    'new york' => ['lat' => 40.7128, 'lon' => -74.0060, 'name' => 'New York, USA'],
    'paris' => ['lat' => 48.8566, 'lon' => 2.3522, 'name' => 'Paris, France'],
    'singapore' => ['lat' => 1.3521, 'lon' => 103.8198, 'name' => 'Singapore'],
    'bangkok' => ['lat' => 13.7563, 'lon' => 100.5018, 'name' => 'Bangkok, Thailand'],
    'kuala lumpur' => ['lat' => 3.1390, 'lon' => 101.6869, 'name' => 'Kuala Lumpur, Malaysia'],
    'manila' => ['lat' => 14.5995, 'lon' => 120.9842, 'name' => 'Manila, Philippines'],
    'ho chi minh' => ['lat' => 10.8231, 'lon' => 106.6297, 'name' => 'Ho Chi Minh City, Vietnam'],
    'seoul' => ['lat' => 37.5665, 'lon' => 126.9780, 'name' => 'Seoul, South Korea']
];

function getCoordinates($city) {
    global $cities_db;
    
    $city_lower = strtolower(trim($city));
    
    if (isset($cities_db[$city_lower])) {
        return $cities_db[$city_lower];
    }
    
    // Jika kota tidak ditemukan di database, gunakan Jakarta sebagai default
    return $cities_db['jakarta'];
}

function searchCities($query) {
    global $cities_db;
    
    if (empty($query)) {
        return array_slice(array_column($cities_db, 'name'), 0, 5);
    }
    
    $query_lower = strtolower($query);
    $results = [];
    
    foreach ($cities_db as $key => $city) {
        if (strpos(strtolower($city['name']), $query_lower) !== false) {
            $results[] = $city['name'];
            if (count($results) >= 5) break;
        }
    }
    
    return $results;
}

function getWeatherDescription($weathercode) {
    $descriptions = [
        0 => 'Clear sky',
        1 => 'Mainly clear',
        2 => 'Partly cloudy',
        3 => 'Overcast',
        45 => 'Fog',
        48 => 'Depositing rime fog',
        51 => 'Light drizzle',
        53 => 'Moderate drizzle',
        55 => 'Dense drizzle',
        56 => 'Light freezing drizzle',
        57 => 'Dense freezing drizzle',
        61 => 'Slight rain',
        63 => 'Moderate rain',
        65 => 'Heavy rain',
        66 => 'Light freezing rain',
        67 => 'Heavy freezing rain',
        71 => 'Slight snow fall',
        73 => 'Moderate snow fall',
        75 => 'Heavy snow fall',
        77 => 'Snow grains',
        80 => 'Slight rain showers',
        81 => 'Moderate rain showers',
        82 => 'Violent rain showers',
        85 => 'Slight snow showers',
        86 => 'Heavy snow showers',
        95 => 'Thunderstorm',
        96 => 'Thunderstorm with slight hail',
        99 => 'Thunderstorm with heavy hail'
    ];

    return $descriptions[$weathercode] ?? 'Unknown weather';
}

function getWeatherIcon($weathercode) {
    // Mapping weathercode ke icon OpenWeatherMap style (untuk kompatibilitas dengan frontend)
    $icons = [
        0 => '01d', // Clear sky
        1 => '02d', // Mainly clear
        2 => '03d', // Partly cloudy
        3 => '04d', // Overcast
        45 => '50d', // Fog
        48 => '50d', // Fog
        51 => '09d', // Drizzle
        53 => '09d',
        55 => '09d',
        61 => '10d', // Rain
        63 => '10d',
        65 => '10d',
        71 => '13d', // Snow
        73 => '13d',
        75 => '13d',
        80 => '09d', // Rain showers
        81 => '09d',
        82 => '09d',
        85 => '13d', // Snow showers
        86 => '13d',
        95 => '11d', // Thunderstorm
        96 => '11d',
        99 => '11d'
    ];

    return $icons[$weathercode] ?? '01d';
}

$action = $_GET['action'] ?? '';
$city = $_GET['city'] ?? 'Lampung';
$units = $_GET['units'] ?? 'metric';
$query = $_GET['q'] ?? '';

try {
    switch ($action) {
        case 'current':
            $coords = getCoordinates($city);
            $url = "https://api.open-meteo.com/v1/forecast?latitude=" . $coords['lat'] . "&longitude=" . $coords['lon'] . "&current_weather=true&daily=sunrise,sunset&timezone=auto";
            $data = fetchWeatherData($url);

            if (!isset($data['current_weather']) || !isset($data['daily'])) {
                throw new Exception('Weather data not available');
            }

            $current = $data['current_weather'];
            $temperature = $units === 'imperial' ? ($current['temperature'] * 9/5) + 32 : $current['temperature'];
            $wind_speed_ms = $current['windspeed'] * 0.277778; // Convert km/h to m/s

            $response = [
                'success' => true,
                'data' => [
                    'city' => explode(',', $coords['name'])[0],
                    'country' => 'ID',
                    'temperature' => round($temperature),
                    'feels_like' => round($temperature),
                    'description' => getWeatherDescription($current['weathercode']),
                    'main' => getWeatherDescription($current['weathercode']),
                    'icon' => getWeatherIcon($current['weathercode']),
                    'humidity' => 60,
                    'wind_speed' => round($wind_speed_ms, 1),
                    'pressure' => 1013,
                    'visibility' => 10,
                    'sunrise' => strtotime($data['daily']['sunrise'][0]),
                    'sunset' => strtotime($data['daily']['sunset'][0])
                ]
            ];
            break;

        case 'forecast':
            $coords = getCoordinates($city);
            $url = "https://api.open-meteo.com/v1/forecast?latitude=" . $coords['lat'] . "&longitude=" . $coords['lon'] . "&daily=temperature_2m_max,temperature_2m_min,weathercode,windspeed_10m_max,relative_humidity_2m_max&timezone=auto&forecast_days=5";
            $data = fetchWeatherData($url);

            if (!isset($data['daily'])) {
                throw new Exception('Forecast data not available');
            }

            $forecasts = [];
            $daily = $data['daily'];
            $count = count($daily['time']);

            for ($i = 0; $i < min($count, 5); $i++) {
                $temp_max = $units === 'imperial' ? ($daily['temperature_2m_max'][$i] * 9/5) + 32 : $daily['temperature_2m_max'][$i];
                $temp_min = $units === 'imperial' ? ($daily['temperature_2m_min'][$i] * 9/5) + 32 : $daily['temperature_2m_min'][$i];
                $wind_speed_ms = $daily['windspeed_10m_max'][$i] * 0.277778; // Convert km/h to m/s

                $forecasts[] = [
                    'date' => strtotime($daily['time'][$i]),
                    'temp_max' => round($temp_max),
                    'temp_min' => round($temp_min),
                    'humidity' => $daily['relative_humidity_2m_max'][$i] ?? 50,
                    'wind_speed' => round($wind_speed_ms, 1),
                    'description' => getWeatherDescription($daily['weathercode'][$i]),
                    'icon' => getWeatherIcon($daily['weathercode'][$i])
                ];
            }

            $response = [
                'success' => true,
                'data' => $forecasts
            ];
            break;

        case 'search':
            $cities = searchCities($query);
            $response = [
                'success' => true,
                'data' => $cities
            ];
            break;

        case 'favorites':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $favorites = $input['favorites'] ?? [];

                file_put_contents('favorites.json', json_encode($favorites));

                $response = [
                    'success' => true,
                    'message' => 'Favorites saved'
                ];
            } else {
                $favorites = [];
                if (file_exists('favorites.json')) {
                    $favorites = json_decode(file_get_contents('favorites.json'), true) ?? [];
                }

                $response = [
                    'success' => true,
                    'data' => $favorites
                ];
            }
            break;

        default:
            throw new Exception('Invalid action');
    }

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>