
<?php


if(isset($_POST['forgot_password'])){
 $conexiune=mysqli_connect($_ENV['DBHost'], $_ENV['DBUsername'], $_ENV['DBPassword'], $_ENV['DBName']);

if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}
$cerere_user="SELECT user_name,password FROM users WHERE email='".$_POST['email']." ' ";
$result_user= mysqli_query($conexiune, $cerere_user);
if (mysqli_num_rows($result_user) > 0){
  $pagina_request="index.php";
  $row = mysqli_fetch_assoc($result_user);

  $subject="Recuperare Parola";

  $body="Pentru contul cu <br>
  username: ".$row["user_name"]."<br>
  email: ".$_POST['email']."<br>
  parola este: ".openssl_decrypt($row['password'], "AES-128-CTR", "kalpsdnj", 0, '1234567891011121');
  $r_email=$_POST['email'];
  $r_user_name=$row['user_name'];
  mysqli_close($conexiune);
  include 'tools/mailer.php';
  header('Location:index.php');

}
else echo "Nu a fost gasit un cont asociat cu acest email";
mysqli_close($conexiune);
}

?>