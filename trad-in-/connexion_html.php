<?php
session_start();

if (isset($_SESSION['user'])) {
    // If user is already logged in, redirect to the home page or another appropriate page
    echo "<script> window.location.href = 'accueil.php' </script>";
exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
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





<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <h1 class="text-center">Connexion</h1>


      <form action="connexion.php" method="post" class="mt-4">

        <div class="mb-3">
          <label for="mail" class="form-label">Adresse email</label>
          <input type="email" class="form-control" id="mail" name="mail" required placeholder="Entrez votre email">

          <br>

          <label for="mdp" class="form-label">Mot de passe</label>
          <input type="password" class="form-control" id="mdp" name="mdp" required placeholder="Entrez votre mot de passe">
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>

      </form>
      <p class="text-center mt-3">Pas encore inscrit ? <a href="sign-in.html">Créer un compte</a></p>


    </div>
  </div>
</div>







<footer class="bg-dark text-white text-center py-5 mt-5">
  <p>&copy; 2024 Trad in. Tous droits réservés.</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
