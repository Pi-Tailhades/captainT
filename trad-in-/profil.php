<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>window.location.href = 'connexion_html.php' </script>";
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <a href="profil.php" class="text-dark">
            <i class=" bi-person-circle "></i>
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header text-center bg-primary text-white">
            <h2>Profil Utilisateur</h2>
        </div>
        <div class="card-body text-center">
            <?php
            $user = $_SESSION['user'];
            $mail_env = $user['mail'];

            $database = "trad_in";
            $db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
            $db_found = mysqli_select_db($db_handle, $database);

            if ($db_found) {
                $sql = "SELECT * FROM users WHERE mail = '$mail_env'";
                $result = mysqli_query($db_handle, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $nom = $row['nom'];
                    $prenom = $row['prenom'];
                    $num = $row['num'];
                    $skills = $row['skills'];
                    $imageData = $row['photo'];
                } else {
                    echo "Aucun utilisateur trouvé avec cet email.";
                }
            }
            ?>

            <!-- Profile Image -->
            <div class="mb-4 ">
                <?php
                if (!empty($imageData)) {
                    echo '<img src="pps/'.$imageData.'" class="img-fluid rounded-circle border border-3" alt="Profil" style="width: 150px; height: 150px; object-fit: cover;">';
                } else {
                    echo '<img src="pps/pp.png" class="img-fluid rounded-circle border border-3" alt="Profil" style="width: 150px; height: 150px; object-fit: cover;">';
                }
                ?>
            </div>

            <!-- User Info -->
            <div class="row justify-content-center text-start">
                <div class="col-md-6">
                    <div class="row mb-3">
                        <div class="col-4"><strong>Nom :</strong></div>
                        <div class="col-8"><?= htmlspecialchars($nom); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4"><strong>Prénom :</strong></div>
                        <div class="col-8"><?= htmlspecialchars($prenom); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4"><strong>Email :</strong></div>
                        <div class="col-8"><?= htmlspecialchars($mail_env); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4"><strong>Skills :</strong></div>
                        <div class="col-8"><?= nl2br(htmlspecialchars($skills)); ?></div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-4">
                <a href="edit_profil.php" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Éditer le profil
                </a>
                <a href="deconnexion.php" class="btn btn-danger ms-2">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
