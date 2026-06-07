<?php 

    if (isset($_SESSION['POP_UP_SUCCESS'])){
        echo "
          <div class='position-absolute top-50 start-50 translate-middle toast show align-items-center text-bg-success border-0 toast-creare-cont' role='alert' aria-live='assertive' aria-atomic='true' style='z-index:1;width:30%;font-size:1.1rem;'>
          <div class='d-flex h-100'>
          <div class='mx-auto my-auto text-center toast-body' style='width:100%;'>
              ".$_SESSION['POP_UP_SUCCESS']."
          </div>
          <button type='button' class='btn-close btn-close-white me-2 m-auto' data-bs-dismiss='toast' aria-label='Close' style='width:3%;'></button>
          </div> </div>";
          unset($_SESSION['POP_UP_SUCCESS']);
    }

    if(isset($_SESSION['POP_UP_ERROR'])){
      echo "
          <div class='position-absolute top-50 start-50 translate-middle toast show align-items-center text-bg-danger border-0 toast-creare-cont' role='alert' aria-live='assertive' aria-atomic='true' style='z-index:1;width:30%;font-size:1.1rem;'>
          <div class='d-flex h-100'>
          <div class='mx-auto my-auto text-center toast-body' style='width:100%;'>
              ".$_SESSION['POP_UP_ERROR']."
          </div>
          <button type='button' class='btn-close btn-close-white me-2 m-auto' data-bs-dismiss='toast' aria-label='Close' style='width:3%;'></button>
          </div> </div>";
          unset($_SESSION['POP_UP_ERROR']);
     }
?>

<nav class="navbar navbar-expand-lg p-2 text-bg-header sticky-top">
    <div class="container m-0 p-0">
  
      <button style="background-color:white;" type="button" class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#offcanvasstart" aria-controls="offcanvasstart" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse w-100 flex-grow-1" id="navbarSupportedContent">
        <ul class="nav col-lg-auto justify-content-start mb-md-0" style="flex: 1 0 0%;">
          <li><a href="../index.php" class="btn px-3 btn-primary me-2">Home</a></li>
          <li><a href="../contact.php" class="btn px-3 rounded-pill btn-outline-header me-2">Contact</a></li>

<?php   
try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT nume, rol, profile_pic, activat FROM users WHERE user_name='".openssl_decrypt ($_COOKIE["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121')."'");
    $row_user = $stmt->fetch(PDO::FETCH_ASSOC);
    $rol=$row_user['rol'];
    if ($rol!="cititor")
                  {
        echo "
        <li><a href='creare_postare.php' class='btn px-3 rounded-pill btn-outline-header me-2'>Adaugare Pagina</a></li>";
        if  ($rol=='admin')
        echo "<li><a href='../adaugare_trupa.php' class='btn px-3 rounded-pill btn-outline-header me-2'>Adaugare Trupa</a></li>
        <li><a href='../creare_cont.php' class='btn px-3 rounded-pill btn-outline-header me-2'>Creare Cont (ADMIN ONLY) </a></li>
        <li><a href='tools/user_management.php' class='btn px-3 rounded-pill btn-outline-header me-2'>User Management (ADMIN ONLY) </a></li>
        ";

                  }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
        ?>
          
          
        </ul>
        <ul class="nav col-lg-auto me-lg-auto justify-content-end mb-md-0" style="flex: 1 0 0%;">
         <div class="dropdown text-end">
            <a href="#" class="d-block link-username text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <?php 
                if ($row_user['profile_pic']==1) $poza_profil_logat= "https://qogiyhibrzwbmmjavdai.supabase.co/storage/v1/object/public/Lure-Prod-Bucket/profile_pics/" . $_COOKIE["user_name"] . ".jpg";
                  else $poza_profil_logat="../resurse/profile_pics/guest.png";
                              echo "<img src='".$poza_profil_logat."' width='40' height='40' class='rounded-circle me-2'>";                            
                          
                              if ($row_user['activat']==1) $cont_activat=1;
                              else $cont_activat=0;
                          echo 'Bun venit, '.openssl_decrypt ($_COOKIE["nume"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121').'!'; ?>
                
                            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="account_information.php">Informatii Cont</a></li>
              <li><hr class="dropdown-divider"></li>
              <li style='height:34px!important'>
          <FORM  method='POST' action='index.php'>
          <INPUT class='dropdown-item' TYPE='submit' name='logout' VALUE='Logout'>
          </form>
                </li>
            </ul>
          </div>
        </ul>
    </div>
  </nav>
  <!-- Pop-up pentru bara de navigare -->
  <div class=" offcanvas offcanvas-start" tabindex="-1" id="offcanvasstart" aria-labelledby="offcanvasstartLabel" style="width:50%; max-width:400px !important;">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a href="../index.php" class="nav-link">Acasa</a>
        </li>
          <li class="nav-item">
            <a href="../contact.php" class="nav-link">Contact</a>
        </li>
        <?php 
        if ($rol!="cititor")
                  {
        echo "
        <li class='nav-item'>
          <a href='../creare_postare.php' class='nav-link'>Adaugare Pagina</a>
        </li>";
        if  ($rol=="admin")
        echo "<li class='nav-item'>
        <a href='../adaugare_trupa.php' class='nav-link'>Adaugare Trupa</a>
      </li>
      <li class='nav-item'>
        <a href='../creare_cont.php' class='nav-link'>Creare Cont (ADMIN ONLY)</a>
      </li>
      <li class='nav-item'>
        <a href='tools/user_management.php' class='nav-link'>User Management (ADMIN ONLY)</a>
      </li>
      
      
      
      ";

                  }
        ?>
        
        
      </ul>
    <div id="div-login-mobile" class="container ms-0 p-0">
        <div class="mb-3">
            <p class="fs-5 d-block link-username text-dark text-decoration-none">
                <?php 
                echo "<img src='".$poza_profil_logat."' width='40' height='40' class='rounded-circle me-2'>";    
                    echo 'Bun venit, '.openssl_decrypt ($_COOKIE["nume"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121').'!';
                     ?>
            </p>
        </div>
        <div class="mb-0">
          <a href="account_information.php" class="btn w-100 rounded-pill btn-primary ">Informatii Cont</a>
        </div>
        
      </div>
    </div>
    <div class="offcanvas-header border-top " style="max-width: 400px !important;">
        <FORM class="w-100"  method='POST' action='index.php'>
            <INPUT class='btn rounded-pill btn-warning me-2 w-100' TYPE='submit' name='logout' VALUE='Logout'>
            </form>
    </div>      
  </div>