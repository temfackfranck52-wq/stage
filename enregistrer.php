<?php

require 'connexion.php';

if(isset($_POST['valider'])){
    $matricule = trim($_POST['matricule']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $date_naissance = $_POST['date_naissance'];
    $lieu = trim($_POST['lieu']);

    if(empty($matricule) || empty($nom) || empty($prenom) || empty($telephone) || empty($date_naissance) || empty($lieu)){
        echo "Tous les champs sont obligatoires.";
        echo "<br><a href='index.php'>Retour</a>";
    } else {
        $sql = "INSERT INTO etudiant(matricule, nom, prenom, telephone, date_naissance, lieu) VALUES(?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $matricule, $nom, $prenom, $telephone, $date_naissance, $lieu);
        
        if(mysqli_stmt_execute($stmt)){
            header("Location: liste.php");
            exit();
        } else {
            echo "Erreur d'enregistrement: " . mysqli_stmt_error($stmt);
            echo "<br><a href='index.php'>Retour</a>";
        }
        mysqli_stmt_close($stmt);
    }
} else {
    header("Location: index.php");
    exit();
}
?>