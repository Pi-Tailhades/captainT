<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trad in</title>
    <!-- Lien vers le CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">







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
                    <a class="nav-link active" aria-current="page" href="accueil.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="annonces.php">Mes annonces</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="demandes.html">Mes demandes</a>
                </li>
            </ul>
        </div>
        <!-- Icône de profil à droite -->
        <a href="profil.php">
            <i class="bi bi-person-circle"></i>
        </a>
    </div>
</nav>



<section class="container mt-4">



    <?php


    session_start();

    $user = $_SESSION['user'];
    $mail = $user['mail'];


    if (isset($_GET['id'])) {
        $id = $_GET['id'];

    }



    $database = "trad_in";

    $db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
    $db_found = mysqli_select_db($db_handle, $database);

    if  ($db_found){


        $sql = "select * from annonce where id = $id";
        $result = mysqli_query($db_handle, $sql);


        while ($row = mysqli_fetch_assoc($result)) {
            $description = htmlspecialchars($row['description']);

            echo '<div class="col">';
            echo '<div class="card h-100 shadow-sm" style="cursor: pointer;">'; // Carte cliquable
            echo '<div class="card-body">';
            echo '<h5 class="card-title text-primary">' . htmlspecialchars($row['intitulé']) . '</h5>';
            echo '<h6 class="card-subtitle mb-2 text-muted">' . htmlspecialchars($row['lieu']) . '</h6>';
            echo '<p class="card-text ">' . nl2br($description) . '</p>';
            echo '</div>';
            echo '<div class="card-footer text-end">';
            echo '<small class="text-muted">Publié par : ' . htmlspecialchars($row['employeur']) . '</small>';
            echo '</div>';
            echo '</div>';
            echo '</div>';



            if ($row['mail_employeur'] == $mail) {
                echo "<button class='btn btn-warning mt-3 ms-3'>Editer l'annonce</button>";
            }



        }


    }

    ?>




</section>






<!-- Footer -->
<footer class="bg-dark text-white text-center py-5 mt-5">
    <p>&copy; 2024 Trad in. Tous droits réservés.</p>
</footer>

<!-- Lien vers le JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>