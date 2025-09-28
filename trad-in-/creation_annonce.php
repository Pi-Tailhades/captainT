<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    // Redirect to login page if the user is not logged in
    echo "<script>window.location.href = 'connexion_html.php' </script>";
    exit();
}


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création annonce</title>
    <!-- Lien vers le CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<body>

<!-- Navigation Bootstrap -->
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





<div class="container mt-5">
    <h1 class="mb-4">Créer une annonce</h1>
    <form method="post">
        <!-- Intitulé -->
        <div class="mb-3">
            <label for="intitule" class="form-label">Intitulé</label>
            <input type="text" class="form-control" id="intitule" name="intitule" maxlength="50" placeholder="Titre de l'annonce" required>
        </div>

        <!-- Lieu -->
        <div class="mb-3">
            <label for="lieu" class="form-label">Lieu</label>
            <textarea class="form-control" id="lieu" name="lieu" rows="2" placeholder="Localisation de l'annonce" required></textarea>
        </div>

        <!-- Employeur -->
        <div class="mb-3">
            <label for="employeur" class="form-label">Employeur</label>
            <textarea class="form-control" id="employeur" name="employeur" rows="2" placeholder="Nom de l'employeur" required></textarea>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Description de l'annonce" required></textarea>
        </div>

        <!-- Bouton de soumission -->
        <button type="submit" class="btn btn-primary btn-lg mt-4 mb-4 d-block mx-auto"><i class="bi bi-plus-circle"></i>
            Créer l'annonce</button>



    </form>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-5 mt-5">
    <p>&copy; 2024 Trad in. Tous droits réservés.</p>
</footer>

<!-- Lien vers le JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

$user = $_SESSION['user'];
$mail = $user['mail'];

$database = "trad_in";
$db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
$db_found = mysqli_select_db($db_handle, $database);

// Exécution du traitement seulement si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($db_found) {
        $intitule = mysqli_real_escape_string($db_handle, $_POST['intitule']);
        $lieu = mysqli_real_escape_string($db_handle, $_POST['lieu']);
        $employeur = mysqli_real_escape_string($db_handle, $_POST['employeur']);
        $description = mysqli_real_escape_string($db_handle, $_POST['description']);

        // Debug : afficher les valeurs pour vérifier leur réception
        echo "<div class='container mt-3'>";
        echo "<p><strong>Intitulé :</strong> $intitule</p>";
        echo "<p><strong>Lieu :</strong> $lieu</p>";
        echo "<p><strong>Employeur :</strong> $employeur</p>";
        echo "<p><strong>Description :</strong> $description</p>";
        echo "</div>";

        $sql = "INSERT INTO annonce (`intitulé`, `lieu`, `employeur`, `description`, `mail_employeur`) VALUES ('$intitule', '$lieu', '$employeur', '$description', '$mail')";
        mysqli_query($db_handle, $sql);


        echo "<script> window.location.href='annonces.php';</script>";


    } else {
        echo "<div class='alert alert-danger mt-3'>Base de données non trouvée.</div>";
    }
}
?>
