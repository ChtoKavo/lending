<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Тестируем API регистрации
$ch = curl_init();

$data = [
    'name' => 'Test User',
    'email' => 'test' . time() . '@example.com',
    'password' => 'test123456',
    'phone' => '+7 (999) 999-99-99'
];

curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/register_api.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Code: " . $httpcode . "\n";
echo "Response: " . $response . "\n";

if ($httpcode == 500) {
    echo "\n✗ Ошибка 500!\n";
} elseif ($httpcode == 201) {
    echo "\n✓ Регистрация успешна!\n";
}
?>
