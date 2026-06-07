<?php
@session_start();

require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if (isset($_GET["id"])) {
  try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
  } catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
  }
  $stmt=$pdo->query("SELECT * FROM postari WHERE id_postare='".$_GET["id"]."'");
  
  if (!$row_postare = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION['POP_UP_ERROR'] = "Postarea nu putut fi gasita";
    header('Location:index.php');
    exit();
  } //in cazul in care id-ul nu exista
} else {
  $_SESSION['POP_UP_ERROR'] = "Postarea nu putut fi gasita";
    header('Location:index.php');
  exit();
}

if (isset($_POST['login-expanded'])) {
  $email = $_POST['email_expanded'];
  $password = $_POST['password_expanded'];
  $pagina_request_login = "postare.php?id=" . $_GET["id"];
  include 'tools/login.php';
}

if (isset($_POST['login-mobile'])) {
  $email = $_POST['email_mobile'];
  $password = $_POST['password_mobile'];
  $pagina_request_login = "postare.php?id=" . $_GET["id"];
  include 'tools/login.php';
}

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Postare</title>
  <link href="resurse/bootstrap/bootstrap.css" rel="stylesheet">
  <script src="resurse/bootstrap/bootstrap.bundle.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap');
  </style>
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<?php
if (isset($_POST['logout'])) {     //scriptul de logout
  setcookie("user_name", "guest", time() - 259200, '/');
  header('Location:index.php');
}

if (isset($_POST['forgot_password'])) include 'tools/forgot_password.php';

if (isset($_COOKIE["user_name"])) include 'fragmente/navbar_user.php';
else {
  $pagina_request_login = "postare.php?id=" . $_GET["id"];
  include 'fragmente/navbar_guest.php';
}
?>
<style>
  @media screen and (max-width: 1000px) {
    .row-cols-1>* {
      flex: 0 0 auto;
      width: 100%;
    }

    iframe {
      max-height: 400px !important;
    }
  }

  @media screen and (max-width: 600px) {
    iframe {
      max-height: 300px !important;
    }

    .corp {
      width: 95% !important;
    }
  }

  @media screen and (max-width: 1000px) {
    iframe {
      max-height: 300px !important;
    }

    .corp {
      width: 85% !important;
    }
  }
</style>
<script>
  function show_reply(indice) {
    document.getElementById("reply-comm" + indice).style.display = "flex";
  }

  function hide_reply(indice) {
    document.getElementById("reply-comm" + indice).style.display = "none";
  }
</script>
<main class="form-signin w-100 m-auto" style="font-family: 'Montserrat', sans-serif;font-size: 1.2rem !important;">
  <div class="pt-5 mx-auto row row-cols-1 row-cols-lg-2 g-4 corp" style="width:60%;">
    <div class="col">
      <?php

      echo "   <img class='d-block w-100 h-auto' style='max-height:500px;' 
                src=https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/postare/" . $row_postare["id_postare"] . ".jpg>
                ";
      ?>

    </div>
    <div class="col mt-auto mb-0 flex-column d-flex align-items-start">
      <?php
      echo "<h4>" . $row_postare['titlu'] . " </h4>
                <p>Data Postare: " . $row_postare['data_postare'] . "</p>
                "

      ?>

      <!--TOTO DISPLAY THE AUTHOR <p>Autor: Florin Anghelescu</p> -->
    </div>
    <hr class="my-4 my-0 w-100">
  </div>
  <div class="pt-2 mx-auto row row-cols-1 row-cols-lg-2 g-4 corp" style="width:60%;">
    <p class="align-items-start" style="width:80%">
      <?php
      echo $row_postare['continut'];
      ?>
    </p>
    <?php
    if ($row_postare['link_videoclip'] != 0) {
      $link_videoclip = str_replace("watch?v=", "embed/", $row_postare['link_videoclip']);
      echo "
            <iframe class='pb-5' style='width:100%;max-height:500px;' height='500px' 
            src='" . $link_videoclip . "?rel=0' title='YouTube video player' frameborder='0' 
            allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' 
            allowfullscreen></iframe>
            ";
    }
    ?>
    <hr class="my-4 w-100">
    <section class="gradient-custom w-100">
      <div class="container">
        <div class="row d-flex justify-content-center">
          <div class="col p-0">
            <div class="card">
              <div class="card-body p-4">
                <h4 class="text-center mb-4 pb-2">Comentarii</h4>
                <div class="row">
                  <div class="col">
                    <!--inceput casuta comentariu-->
                    <?php
                    if (isset($_COOKIE['user_name'])) {
                      if ($cont_activat == 1) {
                        echo "
              <div class='row mb-5'>
              <div class='d-flex flex-start'  >
                
                  <img class='me-3 rounded-circle shadow-1-strong'
                    src='" . $poza_profil_logat . "' alt='avatar'
                    width='65' height='65' />
                
                <div class='flex-grow-1 flex-shrink-1'>
                  
                    <div class='d-flex align-items-start'>
                      <p class='mb-1'>
                        " . $row_user['nume'] . "
                      </p>
                    </div>
                    <form method='POST' action='tools/adaugare_comentariu.php' id='form-adaugare-comentariu'>
                    <textarea class='form-control' name='comm' rows='5' style='resize: none;' required></textarea>
                  </div>
                </div>
                <div class='d-flex col justify-content-end mt-2'>
                <input type='hidden' name='user_name' value='" . $_COOKIE["user_name"] . "'>
                <input type='hidden' name='post_id' value='" . $row_postare['id_postare'] . "'>
                <input type='hidden' name='reply' value='no'>
                <button type='submit' form='form-adaugare-comentariu' name='add_comm' class='d-flex align-items-center btn btn-primary rounded-pill'><span class='small'>Send</span><i class='bx bxs-send fs-lg ms-2'></i></button>
                </form>
                </div>
                </div>";
                      } else echo "<p> Trebuie sa iti activezi contul pentru a adauga un comentariu </p>";
                    } else echo "<p> Trebuie sa te autentifici pentru a adauga un comentariu </p>";
                  try {
                  $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

                  $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                  ]);
                  } catch (PDOException $e) {
                    echo "Connection failed: " . $e->getMessage();
                    exit();
                  }
                  $stmt=$pdo->query("SELECT * FROM comments cm
                  INNER JOIN users u ON u.user_name = cm.user_name
                  WHERE cm.id_postare = '". $_GET["id"]."' AND cm.reply='no' 
                  ORDER BY data_comentariu desc");

                    if ($stmt->rowCount() > 0 ) {
                      while ($row_comentariu= $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $buton_show_value = "onclick=\"show_reply('" . $row_comentariu['id_comment'] . "')\"";
                        $buton_hide_value = "onclick=\"hide_reply('" . $row_comentariu['id_comment'] . "')\"";
                        if ($row_comentariu['profile_pic'] == 1) $poza_profil = "https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/profile_pics/".openssl_encrypt($row_comentariu['user_name'], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121').".jpg";
                        else $poza_profil = "resurse/profile_pics/guest.png";
                        echo "
                <div class='d-flex flex-start mb-4'>
                <img class='rounded-circle shadow-1-strong me-3' src='" . $poza_profil . "' alt='avatar' width='65' height='65'>
                <div class='flex-grow-1 flex-shrink-1'>
                  <div>
                    <div class='d-flex justify-content-between align-items-center'>
                      <p class='mb-1'>
                        " . $row_comentariu['nume'] . " <span class='small'>- " . $row_comentariu['data_comentariu'] . "</span>
                      </p>
                      
                      <button class='d-flex align-items-center btn btn-outline-primary rounded-pill btn-sm' " . $buton_show_value . "><i class='bx bx-share fs-lg me-2'></i><span class='small'> reply</span></button>
                    
                    </div>
                    <p class='small mb-0'>
                    " . $row_comentariu['comentariu'] . "
                    </p>
                  </div>";
                  $stmt=$pdo->query("SELECT * FROM comments cm 
                  INNER JOIN users u ON u.user_name = cm.user_name 
                  WHERE cm.id_postare = '".$_GET["id"]."' AND cm.reply='".$row_comentariu['id_comment']."' 
                  ORDER BY data_comentariu desc
                  ");
                  while ($row_reply=$stmt->fetch(PDO::FETCH_ASSOC)) {

                  if ($row_reply['profile_pic'] == 1) $poza_profil = "https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/profile_pics/" . $_COOKIE["user_name"] . ".jpg";
                  else $poza_profil = "resurse/profile_pics/guest.png";

                            echo "<div class='d-flex flex-start mt-4'>
                      
                        <img class='me-3 rounded-circle shadow-1-strong' src='" . $poza_profil . "' alt='avatar' width='65' height='65'>
                    
                      <div class='flex-grow-1 flex-shrink-1'>
                        <div>
                          <div class='d-flex justify-content-between align-items-center'>
                            <p class='mb-1'>
                            " . $row_reply['nume'] . " <span class='small'>- " . $row_reply['data_comentariu'] . "</span>
                            </p>
                          </div>
                          <p class='small mb-0'>
                          " . $row_reply['comentariu'] . "
                          </p>
                        </div>
                      </div>
                    </div>
                      ";
                          }
                        if (isset($_COOKIE['user_name'])) {
                          if ($cont_activat == 1) {
                            echo "
      <!-- ultimul comentariu-->
      <div class='row' id='reply-comm" . $row_comentariu['id_comment'] . "'style='display:none !important;'>
      <form method='POST' action='tools/adaugare_comentariu.php' id='form-reply-" . $row_comentariu['id_comment'] . "'>
      <input type='hidden' name='user_name' value='" . $_COOKIE["user_name"] . "'>
      <input type='hidden' name='post_id' value='" . $row_postare['id_postare'] . "'/>
      <input type='hidden' name='reply' value='" . $row_comentariu['id_comment'] . "'/>

      <div class='d-flex flex-start mt-4'>
          <img class='me-3 rounded-circle shadow-1-strong' src='" . $poza_profil_logat . "' alt='avatar' width='65' height='65'>
        <div class='flex-grow-1 flex-shrink-1'>
          <div>
            <div class='d-flex justify-content-between align-items-center'>
              <p class='mb-1'>
              " . $row_user['nume'] . "
              </p>
            </div>
            <textarea class='form-control' name='comm' rows='5' style='resize: none;' required></textarea>
          </div>
        </div>
      </div>
        <div class='d-flex col justify-content-end mt-2'>
          <button class='d-flex align-items-center btn btn-outline-danger rounded-pill' style='margin-left:65px;' " . $buton_hide_value . "><span class='small'>Cancel</span><i class='bx bx-message-x fs-lg ms-2'></i></button>
          <button type='submit' form='form-reply-" . $row_comentariu['id_comment'] . "' name='add_comm' class='ms-5 d-flex align-items-center btn btn-primary rounded-pill'><span class='small'>Send</span><i class='bx bxs-send fs-lg ms-2'></i></button>
       </form>
          </div>
        </div>
      <!-- form reply-->
    </div>
  </div>
    
    ";
                          } else echo "<p class='mt-5' id='reply-comm" . $row_comentariu['id_comment'] . "'style='display:none !important;'> Trebuie sa iti activezi contul pentru a adauga un comentariu </div> </div>";
                        } else echo "<p class='mt-5' id='reply-comm" . $row_comentariu['id_comment'] . "'style='display:none !important;'> Trebuie sa te autentifici pentru a adauga un comentariu </div> </div>";
                      }
                    } else echo "<p> Nu exista comentarii momentan </p>";

                    ?>

                    <!--sf casuta comentariu-->


                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>