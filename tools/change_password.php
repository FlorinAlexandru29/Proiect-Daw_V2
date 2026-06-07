<?php
if (isset($_POST['change_password'])) {

  if ((($_POST['password_i']) == ($_POST['password_s'])) or (($_POST['password_i']) == ($_POST['password_c']))) {

    $_SESSION['POP_UP_ERROR'] = "Parola noua trebuie sa fie diferita de cea veche";
    header('Location:account_information.php');
    exit();
  }

  if (($_POST['password_s']) != ($_POST['password_c'])) {
    $_SESSION['POP_UP_ERROR'] = "Parolele nu coincid";
    header('Location:account_information.php');
    exit();
  }
  try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT password from users where email='" . $row['email'] . "'");
    if ($row_password = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ((openssl_decrypt($row_password['password'], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121')) != $_POST['password_i']) {
        $_SESSION['POP_UP_ERROR'] = "Parola initiala este gresita";
        header('Location:account_information.php');
        exit();
      }
      $password_encript = openssl_encrypt($_POST['password_s'], 'AES-128-CTR', 'kalpsdnj', 0, '1234567891011121');
      $email = $row['email'];
      $stmt_update = $pdo->prepare("UPDATE users SET password=:password WHERE email=:email");
      $stmt_update->bindParam(':password', $password_encript);
      $stmt_update->bindParam(':email', $email);
      $stmt_update->execute();

      $_SESSION['POP_UP_SUCCESS'] = "Parola schimbata cu succes";
      $r_email = $email;
      $r_user_name = $email;
      $subject = 'Schimbare Parola';
      $body = "Salut <br> Parola ta a fost schimbata cu success! <br>
        Noua ta parola este: " . $_POST['password_s'] . "<br>
        In cazul in care nu ati schimbat parola, va rugam sa ne contactati in mod direct<br>
        Va rugam sa nu raspundeti la acest email!";
      $pagina_request = "account_information.php";
      include 'tools/mailer.php';
    }
  } catch (PDOException $e) {
    $_SESSION['POP_UP_ERROR'] = "Connection failed: " . $e->getMessage();
  }
}
