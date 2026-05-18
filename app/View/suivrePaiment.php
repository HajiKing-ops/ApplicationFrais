<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivre Paiment</title>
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
                    <td><?= htmlspecialchars($FV['nom'], $FV['prenom']) ?></td>
                    <td><?= htmlspecialchars($FV['mois']) ?></td>
                    <td><?= htmlspecialchars($FV['nbr_justificatif']) ?></td>
                    <td><?= htmlspecialchars($FV['montant_valide']) ?></td>
                    <td><?= htmlspecialchars($FV['date_modif']) ?></td>
                    <td><?= htmlspecialchars(ETAT_LABELS[$FV['id_Etat']]) ?></td>
                    <button type="submit"><?= htmlspecialchars(ETAT_LABELS[$FV['id_Etat']]) ?></button>
                </tr>
                <?php endforeach;?>
        </tbody>
    </table>
    
</body>
</html>
