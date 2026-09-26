<?php
require_login();
require_role(ROLE_COMPTABLE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/listeFichers_style.css">
    <title>Liste des fiches</title>
</head>
<body>
    <h1>Liste des fiches de frais</h1>
    <p>Bonjour <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
    <p>La page comptable est la prochaine étape du projet</p>

    <table>
        <thead>
            <tr>
                <th scope = "col">Visiteur nom</th>
                <th scope = "col">Mois</th>
                <th scope = "col">Etat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ficheDuMois as $data): ?>
            <tr>
                <td><a href="index.php?page=comptable&action=voir&user_id=<?=htmlspecialchars($data['id_visiteur'])?>&mois=<?=htmlspecialchars($data['mois'])?>"><?=htmlspecialchars($data['nom']." ".$data['prenom']) ?>></a></td>
                <td><a href="index.php?page=comptable&action=voir&user_id=<?=htmlspecialchars($data['id_visiteur'])?>&mois=<?=htmlspecialchars($data['mois'])?>"><?=htmlspecialchars($data['mois']) ?>></a></td>
                <td><a href="index.php?page=comptable&action=voir&user_id=<?=htmlspecialchars($data['id_visiteur'])?>&mois=<?=htmlspecialchars($data['mois'])?>"><?=htmlspecialchars(ETAT_LABELS[$data['id_Etat']]) ?>></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>    
    </table>

    <form action="index.php?page=deconnexion" method="POST">
         <button>Disconnect </button>
    </form>
</body>
</html>

