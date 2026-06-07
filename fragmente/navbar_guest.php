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
    <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
      <ul class="nav col-lg-auto me-lg-auto justify-content-start mb-md-0">
        <li><a href="index.php" class="btn px-3 btn-primary me-2">Home</a></li>
        <li><a href="contact.php" class="btn px-3 rounded-pill btn-outline-header me-2">Contact</a></li>
      </ul>
      <ul class="nav col-lg-auto justify-content-end mb-md-0">
        <li><a href="creare_cont.php" class="btn rounded-pill btn-warning me-2">Creeaza Cont</a></li>
        <li><a href="autentificare_utilizator.php" class="btn rounded-pill btn-warning">Autentificare</a></li>
      </ul>
</form>
  </div>
</nav>
<!-- Pop-up pentru bara de navigare -->
<div class="fs-5 offcanvas offcanvas-start" tabindex="-1" id="offcanvasstart" aria-labelledby="offcanvasstartLabel" style="width:50%; max-width:400px !important;">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column justify-content-between">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item">
        <a href="index.php" class="nav-link">Acasa</a>
      </li>
      <li class="nav-item">
        <li class="nav-item">
          <a href="contact.php" class="nav-link">Contact</a>
        </li>
      </li>
    </ul>

    <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100">
      <a href="creare_cont.php" class="btn rounded-pill btn-warning mb-2 w-100" id="butoncreeaza">Creeaza Cont</a>
      <a href="autentificare_utilizator.php" class="btn rounded-pill btn-warning w-100" id="butoncreeaza">Autentificare</a>
    </ul>    
</div>
</div>