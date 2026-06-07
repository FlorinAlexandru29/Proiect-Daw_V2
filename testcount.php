<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


$url =
  $_ENV['SUPABASE_URL']
  . "/storage/v1/object/list/"
  . $_ENV['SUPABASE_BUCKET_NAME'];

$payload = json_encode([
    "prefix" => "bands/Lamb_Of_God/"
]);

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
        "apikey: " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
        "Content-Type: application/json"
    ]
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

$fileCount = count($data);
echo "Files in folder: " . $fileCount;

?>