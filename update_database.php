<?php
require 'connexion.php';

echo "<h2>Mise à jour de la base de données</h2>";

// Vérifier si la table existe et la recréer
$check_table = "SHOW TABLES LIKE 'etudiant'";
$result = mysqli_query($conn, $check_table);

if (mysqli_num_rows($result) > 0) {
    echo "La table etudiant existe. Suppression pour la recréer...<br>";
    $drop = "DROP TABLE etudiant";
    if (mysqli_query($conn, $drop)) {
        echo "✓ Table supprimée<br>";
    } else {
        echo "✗ Erreur lors de la suppression : " . mysqli_error($conn) . "<br>";
    }
}

// Créer la table avec la bonne structure
$create = "CREATE TABLE `etudiant` (
  `matricule` varchar(20) NOT NULL PRIMARY KEY,
  `nom` varchar(20) DEFAULT NULL,
  `prenom` varchar(30) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `lieu` varchar(15) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $create)) {
    echo "✓ Table etudiant créée avec succès<br>";
} else {
    echo "✗ Erreur lors de la création : " . mysqli_error($conn) . "<br>";
}

echo "<br><a href='index.php'>Retour à l'accueil</a>";
?>
