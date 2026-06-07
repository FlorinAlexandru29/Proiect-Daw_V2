<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$result = "";
$imageUrl = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fileInput'])) {

    $file = $_FILES['fileInput'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result = "Upload error.";
    } else {

        $fileName = time() . "_" . basename($file['name']);

        $url =
            $_ENV['SUPABASE_URL']
            . "/storage/v1/object/"
            . $_ENV['SUPABASE_BUCKET_NAME']
            . "/"
            . $fileName;

        $fileContents = file_get_contents($file['tmp_name']);

        $ch = curl_init($url);

        $mimeType = mime_content_type($file['tmp_name']);


        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $fileContents,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $_ENV['SUPABASE_ANON_KEY'],
                "apikey: " . $_ENV['SUPABASE_ANON_KEY'],
                "Content-Type: " . $mimeType,
                "x-upsert: true"
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {

            $projectRef = parse_url($_ENV['SUPABASE_URL'], PHP_URL_HOST);
            $projectRef = explode('.', $projectRef)[0];

            $imageUrl =
                "https://{$projectRef}.supabase.co/storage/v1/object/public/"
                . $_ENV['SUPABASE_BUCKET_NAME']
                . "/"
                . $fileName;

            $result = "Upload successful!";
        } else {
            $result = "Upload failed.<br><pre>" . htmlspecialchars($response) . "</pre>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supabase Upload Test</title>
</head>
<body>

<h2>Upload Test (PHP + cURL)</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="fileInput" required>

    <button type="submit">
        Upload
    </button>

</form>

<hr>

<?php if ($result): ?>
    <p><?= $result ?></p>
<?php endif; ?>

<?php if ($imageUrl): ?>

    <img
        src="<?= htmlspecialchars($imageUrl) ?>"
        style="max-width:400px;"
        alt="Uploaded Image">

    <br><br>

    <a
        href="<?= htmlspecialchars($imageUrl) ?>"
        target="_blank">
        Open uploaded file
    </a>

<?php endif; ?>

</body>
</html>