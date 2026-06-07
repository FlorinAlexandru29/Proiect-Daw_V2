<?php


if ($_FILES["FileUpload1"]["error"] != 4) {

  if ($_FILES["FileUpload1"]["size"] > 25000000) {
    $_SESSION["POP_UP_ERROR"] = "Eroare salvare poza profil. Poza depaseste 25MB ";
    header('Location:account_information.php');
    exit();
  }
  $mimetype = mime_content_type($_FILES['FileUpload1']['tmp_name']);
  if (in_array($mimetype, array('image/jpeg', 'image/gif', 'image/png', 'image/jpg', 'image/jfif','image/webp'))) {
    $allowed = array('gif', 'png', 'jpg', 'jpeg', 'jfif','webp');
    $filename = strtolower($_FILES['FileUpload1']['name']);
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    if (!in_array($ext, $allowed)) {
      $_SESSION["POP_UP_ERROR"] = "Fisierul incarcat trebuie sa aiba una din urmatoarele extensii :PNG,JPEG,JPG";
      header('Location:account_information.php');
      exit();
    }
    $check = getimagesize($_FILES["FileUpload1"]["tmp_name"]);
    if ($check === false) {
      $_SESSION["POP_UP_ERROR"] = "Fisierul incarcat nu este o imagine.";
      header('Location:account_information.php');
      exit();
    }
  } else {
    $_SESSION["POP_UP_ERROR"] = "Fisierul incarcat este invalid";
    header('Location:account_information.php');
    exit();
  }
// TODO If row_profile_pic = 1 delete photo and then upload

  $file = $_FILES['FileUpload1'];

  $fileName = "profile_pics/" . $_POST["user_name"] . ".jpg";

  $url =
    $_ENV['SUPABASE_URL']
    . "/storage/v1/object/"
    . $_ENV['SUPABASE_BUCKET_NAME']
    . "/"
    . $fileName;

  $fileContents = file_get_contents($file['tmp_name']);

  $ch = curl_init($url);

  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $fileContents,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
      "Authorization: Bearer " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
      "apikey: " . $_ENV['SUPABASE_SERVICE_ROLE_KEY'],
      "Content-Type: " . $mimetype,
      "x-upsert: true"
    ]
  ]);

  $response = curl_exec($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  $success = ($httpCode >= 200 && $httpCode < 300);

  if ($success) {

    if ($_row['profile_pic'] == 0) {

      try {

        $dsn =
          "pgsql:host=" . $_ENV['DBHost']
          . ";port=" . $_ENV['DBPort']
          . ";dbname=" . $_ENV['DBName']
          . ";sslmode=require";

        $pdo = new PDO(
          $dsn,
          $_ENV['DBUsername'],
          $_ENV['DBPassword'],
          [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
          ]
        );

        $username = openssl_decrypt(
          $_POST["user_name"],
          "AES-128-CTR",
          "kalpsdnj",
          0,
          '1234567891011121'
        );

        $stmt = $pdo->prepare("
        UPDATE users
        SET profile_pic = 1
        WHERE user_name = :username
      ");

        $stmt->execute([
          ':username' => $username
        ]);
      } catch (PDOException $e) {
        $_SESSION["POP_UP_ERROR"] = "Connection failed: " . $e->getMessage();
        exit();
      }
    }

    $_SESSION['POP_UP_SUCCESS'] = "Poza de profil a fost actualizata cu succes! Te rugam sa reimprospatezi pagina pentru a vedea schimbarile.";

    header('Location:account_information.php');
    exit();
  } else {

    $_SESSION["POP_UP_ERROR"] =
      "Eroare upload Supabase: HTTP ". $httpCode. " - ". $response;
    header('Location:account_information.php');
    exit();
  }
} else {
  $_SESSION["POP_UP_ERROR"] = "Niciun fisier incarcat.";
  header('Location:account_information.php');
  exit();
}
