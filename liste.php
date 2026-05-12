<?php
require 'connexion.php';

$sql = "SELECT * FROM etudiant ORDER BY matricule DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #cfe8f3;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px 0;
            background-color: #cfe8f3;
            text-decoration: none;
            color: black;
            border: 1px solid #5aa6c7;
        }
        .btn-modifier {
            display: inline-block;
            padding: 5px 10px;
            background-color: #5aa6c7;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
        }
        .btn-supprimer {
            display: inline-block;
            padding: 5px 10px;
            background-color: #d9534f;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-modifier:hover {
            background-color: #3d7fa6;
        }
        .btn-supprimer:hover {
            background-color: #c9302c;
        }

        /* Media Queries pour responsive */
        @media (max-width: 768px) {
            body {
                margin: 20px;
            }

            h2 {
                font-size: 18px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 6px;
            }

            .btn-modifier, .btn-supprimer {
                display: block;
                width: 100%;
                margin: 3px 0;
                padding: 8px 5px;
                text-align: center;
            }

            .btn-modifier {
                margin-right: 0;
            }
        }

        @media (max-width: 480px) {
            body {
                margin: 10px;
                padding: 0;
            }

            h2 {
                font-size: 16px;
            }

            table {
                font-size: 12px;
                display: block;
                overflow-x: auto;
            }

            thead {
                display: none;
            }

            tbody {
                display: block;
            }

            tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                padding: 10px;
                background-color: #f9f9f9;
            }

            td {
                display: block;
                padding: 8px 0;
                border: none;
                text-align: left;
            }

            td:before {
                content: attr(data-label);
                font-weight: bold;
                display: inline-block;
                width: 120px;
            }

            .btn {
                padding: 8px 15px;
                margin: 15px 0;
                font-size: 14px;
            }

            .btn-modifier, .btn-supprimer {
                padding: 6px 10px;
                font-size: 11px;
                margin: 2px 0;
            }
        }
    </style>
</head>
<body>
    <h2>Liste des étudiants inscrits</h2>
    <a href="index.php" class="btn">+ Ajouter un étudiant</a>
    
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Date naissance</th>
                <th>Lieu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['matricule']); ?></td>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                <td><?php echo htmlspecialchars($row['telephone']); ?></td>
                <td><?php echo $row['date_naissance']; ?></td>
                <td><?php echo htmlspecialchars($row['lieu']); ?></td>
                <td>
                    <a href="edit.php?matricule=<?php echo htmlspecialchars($row['matricule']); ?>" class="btn-modifier">Modifier</a>
                    <a href="delete.php?matricule=<?php echo htmlspecialchars($row['matricule']); ?>" class="btn-supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">Supprimer</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>