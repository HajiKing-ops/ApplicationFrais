<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action = "index.php" method = "GET">
        <input type="hidden" name="page" value="consulterFrais">
        <label for="mois"> Chose the months</label>
        <select name="mois" id="">
            <?php foreach ($moisList as $mois):?>
            <option value="<?php echo htmlspecialchars($mois['mois'])?>"> <?=htmlspecialchars($mois['mois'])?></option>
            <?php endforeach;?>
        </select>
        <button type ="submit" >Afficher</button>
    </form>

    <h2>Fiche info</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">id_visiteur</th>
                <th scope="col">mois</th>
                <th scope="col">nbr_justificatif</th>
                <th scope="col">montant_valide</th>
                <th scope="col">date_modif</th>        
                <th scope="col">Etat </th>
            </tr>
        </thead>
        <?php if($afficherDetails === true):?>
        <tbody>
            <tr>
                <td><?=htmlspecialchars($ficheInfo['id_visiteur'])?></td>
                <td><?=htmlspecialchars($ficheInfo['mois'])?></td>
                <td><?=htmlspecialchars($ficheInfo['nbr_justificatif'])?></td>
                <td><?=htmlspecialchars($ficheInfo['montant_valide'])?></td>
                <td><?=htmlspecialchars($ficheInfo['date_modif'])?></td>
                <td><?php echo ETAT_LABELS[$ficheInfo['id_Etat']]?></td>
            </tr>
        </tbody>
    </table>
    <h2>Forfait</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">libelle</th>
                <th scope="col">montant_fixe</th>
                <th scope="col">quantite</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($forfaits as $forfait):?>
            <tr>
                <td><?=htmlspecialchars($forfait['libelle'])?></td>
                <td><?=htmlspecialchars($forfait['montant_fixe'])?></td>
                <td><?=htmlspecialchars($forfait['quantite'])?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>

    <h2>HorsForfait</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Libellé</th>
                <th scope="col">Montant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($HorsForfaits as $hf):?>
            <tr>
                <td><?= htmlspecialchars($hf['date_']) ?></td>
                <td><?= htmlspecialchars($hf['libelle']) ?></td>
                <td><?= htmlspecialchars($hf['montant_paye']) ?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
    <?php endif;?>
    

</body>
</html>