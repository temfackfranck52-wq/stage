<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des étudiants</title>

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

    input {
        width: 180px;
        height: 25px;
        border: 1px solid #999;
        background-color: #f5f5f5;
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
.separator{
    border: none;
    height: 2px;
    background-color: #7aaec4;
    margin: 10px 0;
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

    input {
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

    input {
        font-size: 16px;
    }

    .buttons button {
        font-size: 14px;
        padding: 10px;
    }
}

</style>
</head>
<body>
 <form method="post" action="enregistrer.php" id="etudiantForm">
      <input type="hidden" name="valider" value="1">
     <div class="container">
     <div class="header">
        GESTION DES ETUDIANTS DE L'INSTITUT SUPERIEUR
     </div>

          <table>
         <tr>
            <td><label>Matricule</label></td>
            <td><input type="text" name="matricule" required></td>

            <td><label>Nom</label></td>
            <td><input type="text" name="nom" required></td>
        </tr>

        <tr>
            <td><label>Prénom</label></td>
            <td><input type="text" name="prenom" required></td>

            <td><label>Téléphone</label></td>
            <td><input type="text" name="telephone" required></td>
        </tr>

        <tr>
            <td><label>Date de naissance</label></td>
            <td><input type="date" name="date_naissance" required></td>

            <td><label>Lieu</label></td>
            <td><input type="text" name="lieu" required></td>
        </tr>
    </table>
    <hr class="separator">

    <div class="buttons">
        <button type="button" onclick="document.getElementById('etudiantForm').submit();">Valider</button>
        <button type="reset">Annuler</button>
        <a href="liste.php">Allez à la liste des étudiants</a>
    </div>
    
</div>
      </form>
</body>
</html>