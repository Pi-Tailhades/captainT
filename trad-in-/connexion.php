<?php


session_start();

$database = "trad_in";

$db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
$db_found = mysqli_select_db($db_handle, $database);





if($db_found){


    $mail = $_POST['mail'];
    $mdp_user = $_POST['mdp'];





    $sql = "select * from `users` where mail = '$mail'";
    $result = mysqli_query($db_handle, $sql);


    if(mysqli_num_rows($result) == 0){
        echo " <script>alert('Mail erroné')</script> ";
        echo " <script>  window.location.href = 'connexion_html.php'  </script>";

    }
    else{

        $row = mysqli_fetch_assoc($result);

        $motDePasseHache = $row['mdp'];


        if (password_verify($mdp_user, $motDePasseHache)) {


            $_SESSION['user'] = [
                'statut' => '0',
                'mail' => $mail
            ];
            echo "<script> window.location.href = 'accueil.php' </script>";

        }else{
            echo " <script>alert('mot de passe erroné')</script> ";
            echo " <script>  window.location.href = 'connexion_html.php'  </script>";

        }

    }




}else{
    echo " <script>window.location.href = '/404.html'</script>";
}














