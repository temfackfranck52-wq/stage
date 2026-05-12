<?php
require 'connexion.php';

if(isset($_GET['matricule'])){
    $matricule = htmlspecialchars($_GET['matricule']);
    
    $sql = "DELETE FROM etudiant WHERE matricule = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $matricule);
    
    if(mysqli_stmt_execute($stmt)){
        header("Location: liste.php");
        exit();
    } else {
        echo "Erreur lors de la suppression : " . mysqli_stmt_error($stmt);
        echo "<br><a href='liste.php'>Retour</a>";
    }
    mysqli_stmt_close($stmt);
} else {
    header("Location: liste.php");
    exit();
}
?>
