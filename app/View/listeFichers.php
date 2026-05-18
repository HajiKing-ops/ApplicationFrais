<?php
require_login();
require_role(ROLE_COMPTABLE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des fiches</title>
</head>
<body>
    <h1>Liste des fiches de frais</h1>
    <p>Bonjour <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
    <p>La page comptable est la prochaine étape du projet.</p>

    <table>
        <thead>
            <tr>
                <th scope = "col">Visiteur nom</th>
                <th scope = "col">Mois</th>
                <th scope = "col">Etat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><a href="index.php?page=comptable&action=voir&idVisiteur=x&mois=y"><?=htmlspecialchars($ficheDuMois['nom'], $ficheDuMois['prenom']) ?>></a></td>
                <td><a href="index.php?page=comptable&action=voir&idVisiteur=x&mois=y"><?=htmlspecialchars($ficheDuMois['mois']) ?>></a></td>
                <td><a href="index.php?page=comptable&action=voir&idVisiteur=x&mois=y"><?=htmlspecialchars(ETAT_LABELS[$ficheDuMois['id_Etat']]) ?>></a></td>
            </tr>
        </tbody>
    </table>
</body>
</html>

