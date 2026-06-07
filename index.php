<?php

require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if(isset($_POST['logout'])){     //scriptul de logout
  setcookie("user_name", "", time()- 259200,'/');
  header('Location:index.php');
}
@session_start();

if(isset($_POST['login'])) {
  $email=$_POST['email'];
  $password=$_POST['password'];
  $pagina_request_login="index.php";
  include 'tools/login.php';}

if(isset($_POST['forgot_password'])) include 'tools/forgot_password.php'


?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home Page</title>
    <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
    <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
    <style> @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap'); </style>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
 
  <body>
  <?php 
  if (isset($_COOKIE["user_name"])) include 'fragmente/navbar_user.php';
  else {$pagina_request_login="index.php";
    include 'fragmente/navbar_guest.php';}


  ?>
   <div class="py-5 mx-auto row row-cols-1 row-cols-lg-3 g-4" style="width:80%;">
   <?php 
   //afisare trupe
try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT nume,descriere FROM trupe ORDER BY nume");
    while ($row_trupe = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $descriere_cut = str_split($row_trupe['descriere'], 120);
    	echo "<div class='col'>
      <div class='card px-0 h-100 card-hover'>
      <img src='https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/bands/".str_replace(" ", "_", $row_trupe['nume'])."/photo_1.jpg' class='card-img-top' alt='".$row_trupe['nume']."'>
      <a href='trupa.php?id=".str_replace("_","+",$row_trupe['nume'])."' class='stretched-link text-decoration-none link-dark'>
      <div class='card-body'>
      <h5 class='card-title'>".str_replace("_", " ", $row_trupe['nume'])."</h5>
      <p class='card-text'>".$descriere_cut[0]."...</p>
      </a>
      </div>
      </div>
      </div>
      ";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
    ?>
    </div>
<!-- sfarsit afisare trupe -->
  </body>
</html>


