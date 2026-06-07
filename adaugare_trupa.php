<?php
@Session_start();
require_once realpath(__DIR__ . "/vendor/autoload.php");

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
require_once "vendor/autoload.php";

use Google\Cloud\Storage\StorageClient;

if (isset($_POST["add_band"])) {

foreach ($_FILES['file']['tmp_name'] as $key => $tmp_name) {
    if ($_FILES['file']['error'][$key] == 4) {
        $_SESSION['POP_UP_ERROR'] = "Eroare upload fisier pentru trupa " . $_POST['band_name'] . ". Asigurati-va ca ati selectat un fisier valid.";
        header('Location:adaugare_trupa.php');
        exit();
    }
    else {
        $mimetype = mime_content_type($tmp_name);
        if (!in_array($mimetype, array('image/jpeg', 'image/gif', 'image/png', 'image/jiff', 'image/webp', 'image/jpg'))) {
            $_SESSION['POP_UP_ERROR'] = "Fisierul incarcat pentru trupa " . $_POST['band_name'] . " este invalid. Asigurati-va ca incarcati doar imagini JPEG, PNG sau GIF.";
            header('Location:adaugare_trupa.php');
            exit();
        }
        if (filesize($tmp_name) > 25000000) {
            $_SESSION['POP_UP_ERROR'] = "Eroare upload fisier pentru trupa " . $_POST['band_name'] . ". Fisierul depaseste limita de 25MB.";
            header('Location:adaugare_trupa.php');
            exit();
        }
    }
}

$bandName = str_replace(' ', '_',$_POST['band_name']);

foreach ($_FILES['file']['tmp_name'] as $key => $tmp_name) {
    

    $fileContents = file_get_contents($tmp_name);

    $photoNumber = $key + 1;

    $filePath = "bands/" . $bandName . "/photo_" . $photoNumber . ".jpg";

    $url =
        $_ENV['SUPABASE_URL']
        . "/storage/v1/object/"
        . $_ENV['SUPABASE_BUCKET_NAME']
        . "/"
        . $filePath;

    $mimeType = mime_content_type($tmp_name);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $fileContents,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
            "apikey: " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
            "Content-Type: " . $mimeType,
            "x-upsert: true"
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($httpCode < 200 || $httpCode >= 300) {
      $_SESSION['POP_UP_ERROR'] = "Eroare upload fisier pentru trupa " . $_POST['band_name'] . ". Cod HTTP: " . $httpCode;
      header('Location:adaugare_trupa.php');
      exit();
    }
}
  try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $stmt = $pdo->prepare("INSERT INTO trupe(nume,gen,an_infiintare,oras,descriere) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([str_replace(' ', '_', $_POST['band_name']), $_POST['gen'], $_POST['year'], $_POST['oras'], $_POST['descriere']]);
    $_SESSION['POP_UP_SUCCESS'] = "Trupa a fost adaugata cu succes!";
  } catch (PDOException $e) {
    $_SESSION['POP_UP_ERROR'] = "Connection failed: " . $e->getMessage();
  }
  // sfarsit inserare baza de date

}
?>
<?php
if (isset($_POST['logout'])) {     //scriptul de logout
  setcookie("user_name", "guest", time() - 259200, '/');
  header('Location:index.php');
}
if (isset($_COOKIE["user_name"])) {

  include 'fragmente/navbar_user.php';
  if ($rol != "admin") header('Location:index.php');
} ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Adaugare Trupa</title>
  <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
  <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap');
  </style>
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
  <main class="form-signin w-100 m-auto" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
    <div class="container d-flex flex-wrap justify-content-center justify-content-xl-start">
      <div class="align-self-center mx-auto my-auto pt-1 pt-md-4 pb-4 div-creare-cont" style="width:40%;">
        <hr class="my-4">
        <form method="POST" id="form-adaugrare-trupa" action="adaugare_trupa.php" enctype='multipart/form-data'>
          <div class="mb-3 input-group-lg">

            <label for="band_name" class="form-label">Nume Trupa</label>
            <input type='text' id='band_name' class='form-control' name='band_name' required>
          </div>

          <div class="mb-3 input-group-lg">
            <label class="form-label">Selecteaza genul</label>
            <select id="gen" name="gen" class="form-select" aria-label="Default select example">
              <option value="rock">rock</option>
              <option value="pop">pop</option>
              <option value="folk">folk</option>
              <option value="rap/hip-hop">rap/hip-hop</option>
              <option value="muzica electronica">muzica electronica</option>
            </select>
          </div>

          <div class="mb-3 input-group-lg">

            <label for="oras" class="form-label">Oras</label>
            <input type="text" class='form-control' id="oras" name="oras" required>
          </div>
          <div class="mb-3 input-group-lg">

            <label for="an_infiintare" class="form-label">An infiintare</label>
            <input type="number" class='form-control' id="an_infiintare" name="year" minlength="4" required>
          </div>
          <div class="mb-3 input-group-lg">

            <label for="descriere" class="form-label">Descriere</label>
            <textarea class='form-control' id="descriere" name="descriere" rows="5" required> </textarea>
          </div>

          <div class="input-group mb-3">

            <input type="file" name="file[]" class="form-control" id="file"
              accept='image/png, image/jpeg, image/gif' multiple required>
            <label class="input-group-text" for="file">Upload</label>
          </div>

          <hr class="my-4">
          <input type="submit" value="Adauga Trupa" name="add_band" form="form-adaugrare-trupa"
            class="mx-auto w-100 btn btn-primary shadow-primary"
            style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
        </form>


</body>

</html>