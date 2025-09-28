<?php

session_start();

// Connexion à la base de données
$database = "trad_in";
$db_handle = mysqli_connect('localhost', 'pierre', '220804Paris!');
if (!$db_handle) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}
$db_found = mysqli_select_db($db_handle, $database);
if (!$db_found) {
    die("Base de données non trouvée.");
}


// Vérification que les données POST existent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = trim($_POST['mail'] ?? '');
    $mdp = trim($_POST['mdp'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $num = trim($_POST['num'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $photoName = null;


    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['photo'];

        echo "Nom du fichier : " . $file['name'] . "<br>";
        echo "Type MIME : " . $file['type'] . "<br>";
        echo "Taille : " . $file['size'] . " octets<br>";
        echo "Chemin temporaire : " . $file['tmp_name'] . "<br>";
        echo "Code d'erreur : " . $file['error'] . "<br>";

        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['png', 'jpeg', 'jpg', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadFolder = 'pps';
            if (!is_dir($uploadFolder)) {
                mkdir($uploadFolder, 0755, true);
            }

            $photoName = uniqid() . '.' . $fileExtension;
            $destinationPath = $uploadFolder . DIRECTORY_SEPARATOR . $photoName;

            if (!move_uploaded_file($fileTmpPath, $destinationPath)) {
                echo "<script>alert('Erreur lors du téléchargement de l\'image.');</script>";
                $photoName = "pp.png";
            }
        } else {
            echo "<script>alert('Type de fichier non autorisé.');</script>";
        }
    }else{
        $photoName = "pp.png";
    }

// Vérification que l'adresse email n'est pas déjà utilisée
    $sql = "SELECT * FROM users WHERE mail = ?";
    $stmt = mysqli_prepare($db_handle, $sql);
    mysqli_stmt_bind_param($stmt, 's', $mail);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 0) {
        $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);

        // Insertion dans la base de données
        $sql = "INSERT INTO users (mail, mdp, nom, prenom, num, skills, photo, statut) VALUES (?, ?, ?, ?, ?, ?, ?, 0)";
        $stmt = mysqli_prepare($db_handle, $sql);
        mysqli_stmt_bind_param($stmt, 'sssssss', $mail, $hashedPassword, $nom, $prenom, $num, $skills, $photoName);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Inscription réussie !'); window.location.href = 'connexion_html.php';</script>";
            exit();
        } else {
            echo "<script>alert('Erreur lors de l\'enregistrement.');</script>";
        }
    } else {
        echo "<script>alert('Adresse email déjà utilisée.'); window.location.href = 'inscription.html';</script>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($db_handle);