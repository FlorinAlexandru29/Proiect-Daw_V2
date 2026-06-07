<?php
@session_start();
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
if(isset($_POST['creeaza_cont'])){
  /* if (empty($_POST['g-recaptcha-response'])){
    $_SESSION['eroare_captcha']="Te rugam sa rezolvi captcha-ul";
    header('Location:creare_cont.php');
    exit();
  } */

  if(($_POST['parola_i'])!=($_POST['parola_c']))
  {
    
    $_SESSION['POP_UP_ERROR'] = "Parolele nu coincid!";
    header('Location:creare_cont.php');
    exit();
    //afisare notificare
  }
  else{
  try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt_email = $pdo->query("select email FROM users where email='".$_POST['email']."'");
    $stmt_user = $pdo->query("select user_name FROM users where user_name='".$_POST['user_name']."'");
    if ($stmt_user->fetch(PDO::FETCH_ASSOC)) {
      $pdo = null;
      $_SESSION['POP_UP_ERROR'] = "Numele de utilizator este deja folosit!";
      header('Location:creare_cont.php');
      exit();
     } //eroare pentru user-name existent
    else if ($stmt_email->fetch(PDO::FETCH_ASSOC)) {
      $pdo = null;
      $_SESSION['POP_UP_ERROR'] = "Email-ul este deja folosit!";
      header('Location:creare_cont.php');
      exit();
    } //afisare notificare,neaparat redirectionare altfel imi baga conturi aiurea
    date_default_timezone_set('Europe/Bucharest');
    $data_creare_cont = date('Y-m-d H:i');
    $cod_activare=uniqid();
    $stmt_insert = $pdo->prepare("Insert into users(user_name,nume,email,password,data_creare,cod_activare) values (:user_name,:nume,:email,:password,:data_creare,:cod_activare)");
    $stmt_insert->execute([
      ':user_name' => $_POST['user_name'],
      ':nume' => $_POST['nume_prenume'],
      ':email' => $_POST['email'],
      ':password' => openssl_encrypt($_POST['parola_i'], 'AES-128-CTR', 'kalpsdnj', 0, '1234567891011121'),
      ':data_creare' => $data_creare_cont,
      ':cod_activare' => $cod_activare
    ]);
    if (isset($_POST['redactor'])){
      $stmt_update = $pdo->prepare("Update users set rol='redactor' where user_name=:user_name");
      $stmt_update->execute([':user_name' => $_POST['user_name']]);
    }
    $pdo = null;
    $pagina_request="creare_cont.php";

    $r_email=$_POST['email'];
    $r_user_name=$_POST['username'];
    $subject= 'Confirmare Email';
    $body="Buna <br> Pentru a confirma email-ul acceseaza link-ul de mai jos: <br>
    <a href='localhost/confirmare.php?email=".$_POST['email']."&code=".$cod_activare."'>
    localhost/confirmare.php?email=".$_POST['email']."&code=".$cod_activare."
    </a>
    <br> 
    O zi buna!
    <br>
    Va rugam sa nu raspundeti la acest email!";
    include 'tools/mailer.php';
    //afisare notificare
  } catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
}
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creare Cont</title>
    <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
    <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
    <style> @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap'); </style>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    </head>


<body>
  
<?php
  //INAINTE DE A INCARCA ORICE HTML TREBUIE SA MA ASIGUR CA NU AM DUPA EL HEADER(LOCATION:PAGINA)!!! EXEMPLU: HEADERUL DE USER
    if (isset($_COOKIE["user_name"])) {
    
      include 'fragmente/navbar_user.php';
      if ($rol != "admin") header('Location:index.php');
    }
    else include 'fragmente/navbar_guest.php';
//redirect pe home page daca este deja autentificat
//$pagina_request_login="index.php";

?>
<main class="form-signin w-100 m-auto" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">

  <div class="container d-flex flex-wrap justify-content-center justify-content-xl-start" >
    <div class="align-self-center mx-auto my-auto pt-1 pb-4 div-creare-cont" style="width:40%;">
      <hr class="my-4">
      <form method="POST" id="creare_cont" action="creare_cont.php">
      <div class="mb-3 input-group-lg">
        <label for="nume_prenume" class="form-label">Nume si Prenume</label>
        <input type='text' id='nume_prenume' class='form-control' name='nume_prenume' required>
      </div>

      <div class="mb-3 input-group-lg">
        <label for="user_name" class="form-label">Nume de utilizator</label>
        <input type='text' id='user_name' class='form-control' name='user_name' required>     
      </div>
      <div class="mb-3 input-group-lg">
        <label for="email" class="form-label" >Email</label>
        <input type='email' id='email' class='form-control' name='email' required> 
      </div>
      <div class="mb-3 input-group-lg">
        <label for="password_1" class="form-label">Parola</label>

        <input type="password" id="password_1" class="form-control" name="parola_i" required>
      </div>
      <div class="mb-3 input-group-lg">

        <label for="password_2" class="form-label">Confirma Parola</label>
        <input type='password' id='password_2' class='form-control' name='parola_c' required>
      </div>
      <?php 
      if (isset($_COOKIE["user_name"])) {
      if ($rol=="admin") echo "
      <div class='col-12 d-flex justify-content-center'>
      <div class='form-check'>
      <input class='form-check-input' name='redactor' type='checkbox' value='redactor' id='flexCheckDefault'>
      <label class='form-check-label' for='flexCheckDefault'>
      Cont redactor
      </label>
      </div>
      </div> ";
      }
     
      ?>
      <!-- <div class="col-12 d-flex justify-content-center">
                    <div class="g-recaptcha" data-sitekey="6LdiGwskAAAAAM1k7fIQgndokrclgzCxcPV2o3Q2"></div>
    </div> -->
      <hr class="my-4">
        <input type="submit" value="Creeaza cont" name="creeaza_cont" form="creare_cont" class="mx-auto w-100 btn btn-primary shadow-primary" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
      </form>
      
    </div>
  </div>


</body>
</html>