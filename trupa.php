<?php 
require_once "vendor/autoload.php";

require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if(isset($_GET["id"]))
{
  $trupa=str_replace(" ","_",$_GET["id"]);
  try {
  $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

  $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);

  $stmt = $pdo->query("SELECT * FROM trupe WHERE nume='".$trupa."'");
  if($row_trupa = $stmt->fetch(PDO::FETCH_ASSOC)) {
     $url =$_ENV['SUPABASE_URL']. "/storage/v1/object/list/". $_ENV['SUPABASE_BUCKET_NAME'];
    $payload = json_encode(["prefix" => "bands/" . $row_trupa['nume'] . "/"]);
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
    $data = json_decode($response, true);
    $photo_count = count($data);
  }
  else {
  echo "Trupa nu a fost gasita.";
  header('Location:index.php');
  exit();}
} catch (PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
  //sfarsit interogare baza de date
  
}
else {
  header('Location:index.php');
  exit();}

if(isset($_POST['login-expanded'])) {
  $email=$_POST['email_expanded'];
  $password=$_POST['password_expanded'];
  $pagina_request_login="trupa.php?id=".$_GET["id"];
  include 'tools/login.php';}

if(isset($_POST['login-mobile'])){ 
  $email=$_POST['email_mobile'];
  $password=$_POST['password_mobile'];
  $pagina_request_login="trupa.php?id=".$_GET["id"];
  include 'tools/login.php';}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="ISO-8859-1">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $row_trupa['nume']; ?>
    </title>
    <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
    <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
    <style> @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap'); </style>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://kit.fontawesome.com/fb2a34bcfa.js" crossorigin="anonymous"></script>
    </head>
    <style>

.carousel-inner .carousel-item img{
max-height:400px;
min-height:400px;
object-position:center;
overflow:hidden;
}

@media (max-width:1000px){
  .carousel-inner .carousel-item img{
/* max-height:300px;
min-height:300px;*/
object-position:center;
overflow:hidden;
}
}
@media (max-width:700px){
  .carousel-inner .carousel-item img{
max-height:300px;
min-height:300px;
object-position:center;
overflow:hidden;
}
}

@media(max-width:768px){
    h3,h5{
    font-size: 1rem !important;}
  .event-img{display:none;}
  .container_text{
    width:100% !important; 
    
  }
  .accordion-body , .accordion-body >.container_evenimente{
    height:150px !important;
  }
  .bg-img{height:60% !important;}


.carousel .carousel-inner{

height:auto;
 }
}
@media (max-width: 2000px){
.container-xl, .container-lg, .container-md, .container-sm, .container {
    max-width: 100%;
}}


.container_evenimente {
    width: 100%;
    height: 250px;
    position: absolute;
    background: #72bcd4;
    border-bottom-right-radius: 1rem !important;
    border-top-right-radius: 1rem !important;
}
.accordion-body{
  position:relative;
  height:250px;
}
.bg-img {
    width: 100%;
    position:absolute;
    bottom:0px;
    left:0px;
    height:80%;
}
.event-img {
    position:absolute;
    bottom:0px;
    right:0px;
    border-bottom-right-radius: 1rem !important;
    border-top-right-radius: 1rem !important;
}
.container_text{
  width:75%;
}


    </style>
<?php

if(isset($_POST['logout'])){     //scriptul de logout
  setcookie("user_name", "guest", time()- 259200,'/');
  header('Location:index.php');
}
@session_start();



if(isset($_POST['forgot_password'])) include 'tools/forgot_password.php';
if (isset($_COOKIE["user_name"])) include 'fragmente/navbar_user.php';
else {$pagina_request_login="trupa.php?id=".$_GET["id"];
  include 'fragmente/navbar_guest.php';}
?>
    <main class="form-signin w-100 m-auto" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
        <div class="container d-flex flex-wrap justify-content-center justify-content-xl-start mt-1" >
          <div class="align-self-center mx-auto my-auto pt-md-4 pb-4 container-trupa">
            <div id="carouselExampleControls" class="carousel slide pb-3" data-bs-ride="carousel">
                <div class="carousel-inner">
                  
               <?php 
                echo "
               <div class='carousel-item active'>
               <img src='https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/bands/" . $row_trupa['nume'] . "/photo_1.jpg' class='d-block w-100' alt='...'>
             </div>";
             for($i=2;$i<=$photo_count;$i++){
              echo "
               <div class='carousel-item'>
               <img src='https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/bands/" . $row_trupa['nume'] . "/photo_" . $i . ".jpg' class='d-block w-100' alt='...'>
             </div>";
             }
               ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
                </div>
        <?php 
       echo "<p>".str_replace("_", " ", $row_trupa["nume"])."</p>
       <div class='d-flex justify-content-between flex-wrap'>
       <p> Oras: ".$row_trupa['oras']."</p>
       <p> Gen: ".$row_trupa['gen']."</p>
       <p> An Infiintare: ".$row_trupa['an_infiintare']."</p>
       </div>
       <p>".$row_trupa["descriere"]."</p>
       "; 
        ?>
        <hr class="my-4">
        <?php 
        try {
        $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

        $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        exit();
        }
         
        $result_postare=$pdo->query("SELECT * FROM postari WHERE nume_trupa='".$trupa."' ORDER BY data_postare desc");
        $i=1;
          while ($row_postare = $result_postare->fetch(PDO::FETCH_ASSOC)) {
            if ($i%2==1){
              $continut_cut = str_split($row_postare['continut'], 200);
              echo "
              <a href='postare.php?id=".$row_postare['id_postare']."' class='text-decoration-none link-dark'>
              <div class='my-3 mx-auto row row-cols-1 row-cols-lg-2 g-4 shadow p-3 bg-body rounded-5 card-hover'>
              <div class='col mt-0'>
                     <img class='d-block w-100 h-100 rounded-3' style='max-height:300px;' src='https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/postare/".$row_postare["id_postare"].".jpg'>          
                    </div>
              <div class='col my-auto flex-column d-flex align-items-start'>
                
                  <h4>".$row_postare['titlu']." </h4>
                  <p>".substr($row_postare['data_postare'], 0, -3)."</p>
                  <p> ".$continut_cut[0]."...</p>
                    
              </div>
              </div>
              </a>
              <hr class='my-4'>
              ";
            }
            else {$continut_cut = str_split($row_postare['continut'], 200);
              echo "
              <div class='my-3 mx-auto row g-4 shadow p-3 bg-body rounded-5 card-hover' style='min-height:200px;'>
              <a href='postare.php?id=".$row_postare['id_postare']."' class='text-decoration-none link-dark'>
              <div class='my-auto flex-column d-flex align-items-start'>
              <h4>".$row_postare['titlu']."</h4>
              <p>".substr($row_postare['data_postare'], 0, -3)."</p>
              <p> ".$continut_cut[0]."...</p> 
              </div>   
              </a>   
              </div>
              <hr class='my-4'>
              ";

            }
            $i=$i+1;
          }
        ?>
      </div>
      </div>
      </main>