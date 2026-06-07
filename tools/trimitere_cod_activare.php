<?php


 if (isset($_COOKIE['user_name'])){
    $cod_activare=uniqid();

    try {
    $dsn = "pgsql:host=" . $_ENV['DBHost'] . ";port=" . $_ENV['DBPort'] . ";dbname=" . $_ENV['DBName'] . ";sslmode=require";

    $pdo = new PDO($dsn, $_ENV['DBUsername'], $_ENV['DBPassword'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $stmt = $pdo->query("SELECT email, user_name FROM users WHERE user_name='" . openssl_decrypt($_COOKIE["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121') . "'");
    $row_user = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $pdo->prepare("UPDATE users SET cod_activare='".$cod_activare."' WHERE user_name='" . openssl_decrypt($_COOKIE["user_name"], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121') . "'");
    $stmt->execute();

    $pagina_request="index.php";

    $r_email=$row_user['email'];
    $r_user_name=$row_user['user_name'];
    $subject= 'Confirmare Email';
    $body="Buna <br> Pentru a confirma email-ul acceseaza acest link <br>
    <a href='localhost/confirmare.php?email=".$row_user['email']."&code=".$cod_activare."'>
    localhost/confirmare.php?email=".$row_user['email']."&code=".$cod_activare."
    </a>
    <br> 
    O zi buna!
    <br>
    Va rugam sa nu raspundeti la acest email!";
    include 'tools/mailer.php';
    } catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    }
}


else {$_SESSION['activare_cont_fail']="Actiunea nu a putut fi realizata. Sesiunea ta a expirat. Te rugam sa te reconectezi !";
    header('Location:index.php');
    exit();}


?>