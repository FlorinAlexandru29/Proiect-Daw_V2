<?php

require_once realpath(__DIR__ . "/../vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();
if (isset($_POST['add_comm']))
{   
    try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    } catch (PDOException $e) {
      echo "Connection failed: " . $e->getMessage();
      exit();
    }
    
    date_default_timezone_set('Europe/Bucharest');
    $data_comentariu = date('Y-m-d H:i');
    //problema -> daca userul se deconecteaza (i.e ii expira cookie-ul, o sa dea fail insertul)

    $stmt=$pdo->prepare("INSERT INTO comments (id_comment,id_postare,user_name,data_comentariu,comentariu,reply) VALUES (?,?,?,?,?,?)");
    $stmt->execute([uniqid(),$_POST['post_id'],openssl_decrypt ($_POST["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121'),
    $data_comentariu,$_POST['comm'],$_POST['reply']]);
    /* echo uniqid()." ".$_POST['post_id']." ".openssl_decrypt ($_POST["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121')." ".
    $data_comentariu." ".$_POST['comm']." ".$_POST['reply']; */
    $header="Location:../postare.php?id=".$_POST['post_id'];
    header($header);
    exit();
}

?>