<?php
    require_once('resurse/phpmailer/class.phpmailer.php');
    $mail = new PHPMailer(true); 

    $mail->IsSMTP();
    $mail->SMTPDebug = 2;
    try {
        $mail->SMTPAuth   = true; 
        $mail->SMTPSecure = "ssl";                 
        $mail->Host       = "smtp.gmail.com";    
        $mail->Port       = 465;                  
        $mail->Username   = 'verify.stagelist@gmail.com'; 			// GMAIL username
        $mail->Password   = $_ENV['SMTP_PASS'];       // GMAIL password
        $mail->SetFrom("verify.stagelist@gmail.com", "Stage List");
        $mail->AddReplyTo($r_email, $r_user_name);
        $mail->AddAddress($r_email, $r_user_name);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();
        $_SESSION[$pagina_request] = 0;
        $header="Location:".$pagina_request;
          //INAINTE DE A INCARCA ORICE HTML TREBUIE SA MA ASIGUR CA NU AM DUPA EL HEADER(LOCATION:PAGINA)!!! EXEMPLU: HEADERUL DE USER
        header("$header");
        exit(); 
}


  catch(Exception $e){
        $_SESSION['POP_UP_ERROR']="Eroare trimitere email. Este posibil ca schimbarile sa fie efectuate. Cod Eroare: ".$e->getMessage();
          //INAINTE DE A INCARCA ORICE HTML TREBUIE SA MA ASIGUR CA NU AM DUPA EL HEADER(LOCATION:PAGINA)!!! EXEMPLU: HEADERUL DE USER
        $header="Location:".$pagina_request;
        header($header);
        exit(); 
}

    ?>