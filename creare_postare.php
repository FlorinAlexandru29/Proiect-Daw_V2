<?php
@session_start();
require_once realpath(__DIR__ . "/vendor/autoload.php");

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


require_once "vendor/autoload.php";


if (isset($_POST["add_post"])) {
  if (($_POST['link_videoclip']) == '')
  $_POST['link_videoclip'] = 0;
  $id_postare = uniqid();
  date_default_timezone_set('Europe/Bucharest');
  $data_postare = date('Y-m-d H:i');
//postare/id_postare+nume_trupa+extensie
  try {
  $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

  $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);}
  catch (PDOException $e) {
    $_SESSION['POP_UP_ERROR'] = "Connection failed: " . $e->getMessage();
    header('Location:creare_postare.php');
    exit();
  }
  $stmt = $pdo->prepare("INSERT INTO postari (id_postare, titlu, nume_trupa, continut, data_postare, link_videoclip) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$id_postare, $_POST['post_name'], $_POST['nume_trupa'], $_POST['continut_postare'], $data_postare, $_POST['link_videoclip']]);
  $fileContents = file_get_contents($_FILES['poza_postare']['tmp_name']);
  $mimeType = mime_content_type($_FILES['poza_postare']['tmp_name']);
  $filePath = "postare/" . $id_postare . ".jpg";
  $url =
    $_ENV['SUPABASE_URL']
    . "/storage/v1/object/"
    . $_ENV['SUPABASE_BUCKET_NAME']
    . "/"
    . $filePath;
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
    $_SESSION['POP_UP_ERROR'] = "Eroare upload fisier pentru postare. Cod HTTP: " . $httpCode;
    header('Location:creare_postare.php');
    exit();
  }
  else {
    $_SESSION['POP_UP_SUCCESS'] = "Postarea a fost creata cu succes!";
    header('Location:creare_postare.php');
    exit();
  }
  // sfarsit inserare baza de date
}
if (isset($_POST['logout'])) {     //scriptul de logout
  setcookie("user_name", "guest", time() - 259200, '/');
  header('Location:index.php');
}


?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creare Postare</title>
    <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
    <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap');
    </style>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <?php

  if (isset($_COOKIE["user_name"])) {

    include 'fragmente/navbar_user.php';
    if ($rol == "cititor") header('Location:index.php');
  }

  ?>
    <main class="form-signin w-100 m-auto" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
        <div class="container d-flex flex-wrap justify-content-center justify-content-xl-start">
            <div class="align-self-center mx-auto my-auto pt-1 pt-md-4 pb-4 div-creare-cont" style="width:40%;">
                <form method="POST" id="form-adaugare-postare" action="creare_postare.php"
                    enctype='multipart/form-data'>
                    <div class="mb-3 input-group-lg">

                        <label for="post_name" class="form-label">Titlu Postare</label>
                        <input type='text' id='post_name' class='form-control' name='post_name' required>
                    </div>

                    <div class="mb-3 input-group-lg">
                        <label for="nume_trupa" class="form-label">Selecteaza Trupa</label>
                        <select id="nume_trupa" name="nume_trupa" class="form-select"
                            aria-label="Default select example">
                            <?php
              try {
                $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

                $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
                  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);

                $stmt = $pdo->query("SELECT nume FROM trupe ORDER BY nume");
                while ($row_trupe = $stmt->fetch(PDO::FETCH_ASSOC)) {
                  echo "<option value='" . $row_trupe['nume'] . "'>" . str_replace('_', ' ', $row_trupe['nume']) . "</option>";
                }
              } catch (PDOException $e) {
                echo "Connection failed: " . $e->getMessage();
              }
              ?>
                        </select>
                    </div>


                    <div class="mb-3 input-group-lg">

                        <label for="continut_postare" class="form-label">Continut Postare</label>
                        <textarea class='form-control' id="continut_postare" name="continut_postare" rows="5"
                            required> </textarea>
                    </div>


                    <div class="mb-3 input-group-lg">

                        <label for="link_videoclip" class="form-label">Link Youtube</label>
                        <input type='text' id='link_videoclip' class='form-control' name='link_videoclip'>
                    </div>


                    <div class="mb-3 input-group-lg">
                        <label class="form-label" for="poza_postare">Poza Postare</label>
                        <input type="file" name="poza_postare" class="form-control" id="poza_postare" required>

                    </div>
                    <hr class="my-4">
                    <input type="submit" value="Posteaza!" name="add_post" form="form-adaugare-postare"
                        class="mx-auto w-100 btn btn-primary shadow-primary"
                        style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
                </form>


</body>

</html>