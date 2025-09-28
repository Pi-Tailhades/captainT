<?php


session_start();


$database = "trad_in";

$db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
$db_found = mysqli_select_db($db_handle, $database);



if ($db_found){


    $user = $_SESSION['user'];
    $mail_env = $user['mail'];



    $_SESSION = [];
    session_unset();
    session_destroy();


    echo " <script> window.location.href = 'connexion_html.php'   </script>   ";




}else{
    echo "database not found";

}
mysqli_close($db_handle);





?>






