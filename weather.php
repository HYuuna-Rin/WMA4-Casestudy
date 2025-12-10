<?php
// OpenWeatherMap simple proxy using only hardcoded city names + country code
// No Wikipedia or Geocoding API usage.
// Usage examples:
//   weather.php?city=Manila,PH
//   weather.php?city=Vigan,PH
//   weather.php?city=Intramuros (will default to PH)

header('Content-Type: text/html; charset=utf-8');

$apiKey = 'fad27a9d8fefda9f470d783ef7822a78';
$rawCity = isset($_GET['city']) ? trim($_GET['city']) : '';

if ($rawCity === '') {
    echo '<div>City not provided.</div>';
    exit;
}

// Map specific spots from the UI to nearest city names (hardcoded)
$spotMap = [
    'banaue rice terraces' => 'Banaue,PH',
    'callao cave' => 'Peñablanca,PH',
    'calle crisologo' => 'Vigan,PH',
    'corregidor island' => 'Cavite City,PH',
    'intramuros' => 'Manila,PH',
    'mount pinatubo' => 'Botolan,PH',
    'mount pulag' => 'Bokod,PH',
    'pagsanjan falls' => 'Cavinti,PH',
    'sagada' => 'Sagada,PH',
    'taal volcano' => 'Talisay,PH',
    'biri island' => 'Biri,PH',
    'boracay' => 'Malay,PH',
    'camiguin island' => 'Mambajao,PH',
    'chocolate hills' => 'Carmen,PH',
    'kalanggaman islands' => 'Palompon,PH',
    'kawasan falls' => 'Badian,PH',
    'mag-aso falls' => 'Kabankalan,PH',
    'magellan cross' => 'Cebu City,PH',
    'panay island' => 'Roxas City,PH',
    'panglao island' => 'Panglao,PH',
    'dahilayan forest park' => 'Manolo Fortich,PH',
    'dinagat islands' => 'San Jose,PH',
    'hinatuan enchanted river' => 'Hinatuan,PH',
    'lake lanao' => 'Marawi,PH',
    'lake sebu' => 'Lake Sebu,PH',
    'macaraeg macapagal ancestral house' => 'Iligan City,PH',
    'mount apo' => 'Davao City,PH',
    'philippine eagle center' => 'Davao City,PH',
    'samal island' => 'Samal,PH',
    'tinuy-an falls' => 'Bislig,PH',
];

$cityKey = mb_strtolower(trim($rawCity));
$q = isset($spotMap[$cityKey]) ? $spotMap[$cityKey] : $rawCity;

// Ensure a country code is appended (default to PH)
if (stripos($q, ',PH') === false && stripos($q, ', PH') === false && strpos($q, ',') === false) {
    $q .= ',PH';
}

$opts = [
    'http' => [
        'method' => 'GET',
        'timeout' => 7,
        'header' => "Accept: application/json\r\n"
    ]
];
$context = stream_context_create($opts);

$url = 'https://api.openweathermap.org/data/2.5/weather?q=' . urlencode($q) . '&appid=' . urlencode($apiKey) . '&units=metric';
$response = @file_get_contents($url, false, $context);

if ($response === false) {
    echo '<div>Weather data unavailable.</div>';
    exit;
}

$data = json_decode($response, true);
if (!is_array($data) || !isset($data['main'])) {
    $msg = isset($data['message']) ? htmlspecialchars($data['message']) : 'Invalid response';
    echo '<div>Weather error: ' . $msg . '</div>';
    exit;
}

$name = isset($data['name']) ? $data['name'] : htmlspecialchars($q);
$temp = isset($data['main']['temp']) ? round($data['main']['temp']) : '—';
$feels = isset($data['main']['feels_like']) ? round($data['main']['feels_like']) : '—';
$hum = isset($data['main']['humidity']) ? intval($data['main']['humidity']) : '—';
$cond = isset($data['weather'][0]['description']) ? $data['weather'][0]['description'] : '—';

?>
<div style="font-size:0.95rem; line-height:1.4; color:#111;">
  <strong>Current Weather:</strong> <?php echo htmlspecialchars($name); ?><br>
  Temperature: <?php echo htmlspecialchars($temp); ?>°C
  &nbsp;•&nbsp; Feels like: <?php echo htmlspecialchars($feels); ?>°C
  &nbsp;•&nbsp; Humidity: <?php echo htmlspecialchars($hum); ?>%
  <br>
  Condition: <?php echo htmlspecialchars(ucwords($cond)); ?>
</div>
