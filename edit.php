<?php
require 'connexion.php';

if(!isset($_GET['matricule'])){
    header("Location: liste.php");
    exit();
}

$matricule = htmlspecialchars($_GET['matricule']);

// Récupérer les données de l'étudiant
$sql = "SELECT * FROM etudiant WHERE matricule = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matricule);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$etudiant = mysqli_fetch_assoc($result);

if(!$etudiant){
    echo "Étudiant non trouvé";
    echo "<br><a href='liste.php'>Retour</a>";
    exit();
}

// Si formulaire soumis
if(isset($_POST['valider'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $date_naissance = $_POST['date_naissance'];
    $lieu = trim($_POST['lieu']);

    if(empty($nom) || empty($prenom) || empty($telephone) || empty($date_naissance) || empty($lieu)){
        $error = "Tous les champs sont obligatoires.";
    } else {
        $sql_update = "UPDATE etudiant SET nom = ?, prenom = ?, telephone = ?, date_naissance = ?, lieu = ? WHERE matricule = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ssssss", $nom, $prenom, $telephone, $date_naissance, $lieu, $matricule);
        
        if(mysqli_stmt_execute($stmt_update)){
            header("Location: liste.php");
            exit();
        } else {
            $error = "Erreur lors de la modification : " . mysqli_stmt_error($stmt_update);
        }
        mysqli_stmt_close($stmt_update);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
        }

        .container {
            width: 700px;
            margin: 50px auto;
            border: 2px solid #5aa6c7;
            background-color: #cfe8f3;
        }

        .header {
            text-align: center;
            font-weight: bold;
            padding: 10px;
            border-bottom: 2px solid #5aa6c7;
            background-color: #b9d9ea;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            padding: 15px;
        }

        td {
            padding: 8px;
            white-space: nowrap;
        }

        td:nth-child(odd) {
            text-align: right;
            padding-right: 10px;
        }

        label {
            font-weight: bold;
        }

        input, textarea {
            width: 180px;
            height: 25px;
            border: 1px solid #999;
            background-color: #f5f5f5;
            padding: 5px;
        }

        .buttons {
            text-align: center;
            padding: 15px;
        }

        .buttons button {
            padding: 8px 20px;
            margin: 5px;
            font-weight: bold;
            background-color: #d9e8f2;
            border: 2px solid #7aaec4;
            box-shadow: inset -2px -2px 0px #ffffff, inset 2px 2px 0px #7aaec4;
            cursor: pointer;
        }

        .buttons button:hover {
            background: linear-gradient(to bottom, #d0e7f2, #a9cddd);
        }

        .buttons button:active {
            box-shadow: inset 2px 2px 0px #ffffff, inset -2px -2px 0px #7aaec4;
            transform: translateY(1px);
        }

        .separator {
            border: none;
            height: 2px;
            background-color: #7aaec4;
            margin: 10px 0;
        }

        .error {
            color: red;
            margin: 10px;
        }

        /* Media Queries pour responsive */
        @media (max-width: 768px) {
            .container {
                width: 90%;
                margin: 20px auto;
            }

            table {
                padding: 10px;
            }

            td {
                padding: 6px;
                white-space: normal;
                display: block;
                width: 100% !important;
                text-align: left !important;
                padding-left: 0 !important;
            }

            tr {
                margin-bottom: 15px;
                display: block;
                border: 1px solid #ddd;
                padding: 10px;
            }

            label {
                display: block;
                margin-bottom: 5px;
            }

            input, textarea {
                width: 100%;
                box-sizing: border-box;
                height: 35px;
            }

            .buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .buttons button {
                width: 100%;
                padding: 12px;
                margin: 0;
            }

            .buttons a {
                width: 100%;
                padding: 12px;
                text-align: center;
                box-sizing: border-box;
                display: block;
            }
        }

        @media (max-width: 480px) {
            body {
                margin: 0;
                padding: 10px;
            }

            .container {
                width: 100%;
                margin: 10px auto;
                border: 1px solid #5aa6c7;
            }

            .header {
                font-size: 14px;
                padding: 8px;
            }

            input, textarea {
                font-size: 16px;
            }

            .buttons button {
                font-size: 14px;
                padding: 10px;
            }

            .buttons a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <form method="post" action="edit.php?matricule=<?php echo htmlspecialchars($matricule); ?>" id="etudiantForm">
        <input type="hidden" name="valider" value="1">
        <div class="container">
            <div class="header">
                MODIFIER UN ÉTUDIANT
            </div>

            <?php if(isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <table>
                <tr>
                    <td><label>Matricule</label></td>
                    <td><input type="text" value="<?php echo htmlspecialchars($etudiant['matricule']); ?>" disabled></td>
                </tr>

                <tr>
                    <td><label>Nom</label></td>
                    <td><input type="text" name="nom" value="<?php echo htmlspecialchars($etudiant['nom']); ?>" required></td>

                    <td><label>Prénom</label></td>
                    <td><input type="text" name="prenom" value="<?php echo htmlspecialchars($etudiant['prenom']); ?>" required></td>
                </tr>

                <tr>
                    <td><label>Téléphone</label></td>
                    <td><input type="text" name="telephone" value="<?php echo htmlspecialchars($etudiant['telephone']); ?>" required></td>

                    <td><label>Date de naissance</label></td>
                    <td><input type="date" name="date_naissance" value="<?php echo htmlspecialchars($etudiant['date_naissance']); ?>" required></td>
                </tr>

                <tr>
                    <td><label>Lieu</label></td>
                    <td><input type="text" name="lieu" value="<?php echo htmlspecialchars($etudiant['lieu']); ?>" required></td>
                </tr>
            </table>
            <hr class="separator">

            <div class="buttons">
                <button type="button" onclick="document.getElementById('etudiantForm').submit();">Enregistrer</button>
                <a href="liste.php" style="display: inline-block; padding: 8px 20px; background-color: #d9e8f2; text-decoration: none; color: black; border: 2px solid #7aaec4;">Annuler</a>
            </div>
        </div>
    </form>
</body>
</html>
