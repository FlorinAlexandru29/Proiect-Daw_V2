<?php
if((isset($_POST['login']))){


try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT * FROM trupe");
    $stmt_email = $pdo->query("select email FROM users where email='".$email."'");
    $stmt_password = $pdo->query("select email FROM users where password='".openssl_encrypt($password, 'AES-128-CTR', 'kalpsdnj', 0, '1234567891011121')."'");
    if ($stmt_email->fetch(PDO::FETCH_ASSOC)) {
      if ($stmt_password->fetch(PDO::FETCH_ASSOC)) {
        echo "Login Realizat cu Succes";
        $stmt_user = $pdo->query("SELECT user_name,nume,activat,profile_pic FROM users WHERE email='".$email."'");
        $row = $stmt_user->fetch(PDO::FETCH_ASSOC);
        setcookie("user_name", openssl_encrypt($row["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121'), time()+ 259200,'/');
        setcookie("nume", openssl_encrypt($row["nume"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121'), time()+ 259200,'/');
        @session_start();

        if($row["activat"]==0) {
          $_SESSION['POP_UP_ERROR'] = "Contul tau nu este activat, te rugam sa iti activezi contul in maximum 30 de zile pentru a nu pierde accessul la contul tau!";
        }
        $pdo = null;
        $redirect_login="Location:".$pagina_request_login;
        header($redirect_login);
        exit() ;
      } 
      else { 
      $_SESSION['POP_UP_ERROR'] = "Parola este gresita!";
      $redirect_login="Location:".$pagina_request_login;
      header($redirect_login);
      exit() ;}
      }
      else {
      $_SESSION['POP_UP_ERROR'] = "Nu a putut fi gasit un user pentru acest email.";
      $redirect_login="Location:".$pagina_request_login;
      header($redirect_login);
      exit() ;
      }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
}

?>