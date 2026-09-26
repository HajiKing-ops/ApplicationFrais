<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivre Paiment</title>
    <link rel="stylesheet" href="public/css/suivrePaiement_style.css">
</head>
<body>
    <table>
        <thead>
            <tr>
                <td scope="col">Nom et Prenom</td>
                <td scope="col">mois</td>
                <td scope="col">nbr_justificatif</td>
                <td scope="col">montant_valide</td>
                <td scope="col">date_modif</td>
                <td scope="col">id_Etat</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach($fichesValidees as $FV):?>
                <tr>
                    <td><?= $FV['nom'] . " " . $FV['prenom'] ?></td>
                    <td><?= htmlspecialchars($FV['mois']) ?></td>
                    <td><?= htmlspecialchars($FV['nbr_justificatif']) ?></td>
                    <td><?= htmlspecialchars($FV['montant_valide']) ?></td>
                    <td><?= htmlspecialchars($FV['date_modif']) ?></td>
                    <td><?= htmlspecialchars(ETAT_LABELS[$FV['id_Etat']]) ?></td>
                    <td>
                        <?php if ($FV['id_Etat'] == 3): ?>
                        <form action="index.php?page=comptable&action=mettreEnPaiement" method="POST">
                            <input type="hidden" name="user_id" value="<?= htmlspecialchars($FV['id_visiteur']) ?>">
                            <input type="hidden" name="mois" value="<?= htmlspecialchars($FV['mois']) ?>">
                            
                            <button type="submit">Mettre en paiement</button>
                        </form>
                        <?php elseif ($FV['id_Etat'] == 4) : ?>
                        <form action="index.php?page=comptable&action=rembourser" method="POST">
                            <input type="hidden" name="user_id" value="<?= htmlspecialchars($FV['id_visiteur']) ?>">
                            
                            <input type="hidden" name="mois" value="<?= htmlspecialchars($FV['mois']) ?>">
                            <button>rembourser</button>
                        </form>
                        <?php endif;?>
                    
                    </td>
                    
                </tr>
                <?php endforeach;?>
        </tbody>
    </table>
    
    
        <form action="index.php?page=deconnexion" method="POST">
            <button>Disconnect </button>
        </form>
</body>
</html>
