<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes annonces</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">



    <style>
        .card-text {
            max-height: 5rem; /* Limite de hauteur pour le texte */
            overflow: hidden; /* Cache le contenu qui dépasse */
            text-overflow: ellipsis; /* Ajoute des "..." */
            display: -webkit-box; /* Nécessaire pour limiter les lignes */
            -webkit-line-clamp: 3; /* Nombre maximum de lignes à afficher */
            -webkit-box-orient: vertical; /* Définit l'orientation */
        }

        .card:hover {
            transform: scale(1.01); /* Petit effet de zoom au survol */
            transition: transform 0.1s ease;
        }
    </style>



</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="accueil.php">Trad in</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="accueil.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="annonces.php">Mes annonces</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="demandes.html">Mes demandes</a>
                </li>
            </ul>
        </div>
        <!-- Icône de profil à droite -->
        <a href="profil.php">
            <i class="bi bi-person-circle"></i>
        </a>
    </div>
</nav>



<?php

session_start();


if (!isset($_SESSION['user'])) {
    echo "  <p> Vous n'êtes pas connecté. </p>";
    exit();
}


$user = $_SESSION['user'];
$mail = $user['mail'];



$database = "trad_in";

$db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
$db_found = mysqli_select_db($db_handle, $database);




if  ($db_found){


    $sql = "SELECT * FROM annonce WHERE mail_employeur = '$mail'";
    $result = mysqli_query($db_handle, $sql);


    if(mysqli_num_rows($result) == 0) {
        echo '<div class="alert alert-warning" role="alert">';
        echo "Vous n'avez pas encore d'annonce.";
        echo '</div>';
    } else {
        echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-4">'; // Conteneur de cartes

        while ($row = mysqli_fetch_assoc($result)) {
            $description = htmlspecialchars($row['description']);
            echo '<a href="carte.php?id='.$row['id'].'" class="text-reset text-decoration-none">';
            echo '<div class="col">';
            echo '<div class="card h-100 shadow-sm" style="cursor: pointer;">'; // Carte cliquable
            echo '<div class="card-body">';
            echo '<h5 class="card-title text-primary">' . htmlspecialchars($row['intitulé']) . '</h5>';
            echo '<h6 class="card-subtitle mb-2 text-muted">' . htmlspecialchars($row['lieu']) . '</h6>';
            echo '<p class="card-text text-truncate">' . nl2br($description) . '</p>'; // Limitation du texte
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</a>';
        }

        echo '</div>'; // Fin du conteneur de cartes
    }








}else{
    echo "db not found";
}





?>





    <button class="btn btn-primary btn-lg mt-4 mb-4 d-block mx-auto" onclick="window.location.href = 'creation_annonce.php'">
        <i class="bi bi-plus-circle"></i> Créer une annonce
    </button>






<footer class="bg-dark text-white text-center py-5">
    <!-- Classe "bg-dark" : Définit un fond sombre -->
    <!-- Classe "text-white" : Définit un texte blanc sur fond sombre -->
    <!-- Classe "text-center" : Centre le texte horizontalement -->
    <!-- Classe "py-3" : Ajoute un padding vertical de 1rem -->
    <p>&copy; 2024 Trad in. Tous droits réservés.</p>
</footer>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
