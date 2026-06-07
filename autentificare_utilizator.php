<?php
@session_start();
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
  /* if (empty($_POST['g-recaptcha-response'])){
    $_SESSION['eroare_captcha']="Te rugam sa rezolvi captcha-ul";
    header('Location:creare_cont.php');
    exit();
  } */
$pagina_request="autentificare_utilizator.php";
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


<body class="min-vh-100 d-flex flex-column">
  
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
<main class="form-signin w-100 d-flex flex-grow-1" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
  <!-- Pop-up pentru pierdere parola -->
<div class="offcanvas offcanvas-top" style="height:25vh !important;" tabindex="-1" id="offcanvastop" aria-labelledby="offcanvastopLabel">
  <div class="offcanvas-header justify-content-center">
    <h4 class="offcanvas-title ms-5" id="offcanvastopLabel">Introdu adresa de email aferenta contului tau</h4>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body container mx-0 d-flex align-items-center" style="min-width:100% !important;">
    <div class="row w-100">
      <div class="d-flex justify-content-end" style="flex:2 0 0%;">
    <form id="form-forgot-password" class="form-floating w-50" method="POST" action="index.php">
      <input type="email" name="email" class="form-control" id="floatingInput" placeholder="placeholder" required>
      <label for="floatingInput">Adresa de email</label>
    
    </div>
    <div class="" style="flex:1 0 0%;">
      <input type="submit" form="form-forgot-password" class="mt-2 float-start btn btn-primary" name="forgot_password" value="Trimite">
    </div>
      
      </div>
      </div>
    </form>
  </div>
  <div class="container d-flex flex-wrap justify-content-center justify-content-xl-start" >
    <div class="align-self-center mx-auto my-auto pt-1 pb-4 div-creare-cont" style="width:40%;">
      <hr class="my-4">
      <form method="POST" id='login-form' method='POST' action='index.php'>
      <div class="mb-3 input-group-lg">
        <label for="email" class="form-label" >Email</label>
        <input type='email' id='email' class='form-control' name='email' required>
      </div>
      <div class="mb-3 input-group-lg">
        <label for="password_1" class="form-label">Parola</label>

        <input type="password" id="password_1" class="form-control" name="password" required>
      </div>
      <!-- <?php
      ?> -->
      <!-- <div class="col-12 d-flex justify-content-center">
                    <div class="g-recaptcha" data-sitekey="6LdiGwskAAAAAM1k7fIQgndokrclgzCxcPV2o3Q2"></div>
    </div> -->
    <div class="mb-1">
                <a href="#" class="d-block link-danger text-decoration-none" data-bs-toggle="offcanvas" data-bs-target="#offcanvastop" aria-controls="offcanvastop">
                  Ti-ai uitat parola? </a>
                  
    </div>
      <hr class="my-4">
        <input type="submit" value="Autentificare" name="login" form="login-form" class="mx-auto w-100 btn btn-warning shadow-primary" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
      </form>
      
    </div>
  </div>


</body>
</html>