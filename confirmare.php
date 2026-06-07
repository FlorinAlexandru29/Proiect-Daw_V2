<?php
@session_start();
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
if((isset($_GET["email"]))&&(isset($_GET["code"])))
{

try {
  $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

  $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);

  $stmt = $pdo->query("SELECT email, activat, cod_activare FROM USERS WHERE email='".$_GET["email"]."' AND cod_activare='".$_GET["code"]."'");
  if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if ($row['activat'] == 1) {
      $_SESSION['POP_UP_ERROR']="Contul este deja activat";
      header('Location:index.php');
      exit();
    }
    $stmt_update = $pdo->prepare("UPDATE users SET activat='1' WHERE email='".$_GET["email"]."' AND cod_activare='".$_GET["code"]."'");
    $stmt_update->execute();
    $_SESSION['POP_UP_SUCCESS']="Contul tau a fost confirmat cu success!";
    header('Location:index.php');
    exit();
    // User found
  } else {
    // User not found
    $_SESSION['POP_UP_ERROR']="Cod Invalid, userul nu a fost gasit";
    header('Location:index.php');
    exit();
  }
} catch (PDOException $e) {
  $_SESSION['POP_UP_ERROR']="Connection failed: " . $e->getMessage();
}
}

else {$_SESSION['POP_UP_ERROR']="Cod Invalid";
header('Location:index.php');
exit();}
?>