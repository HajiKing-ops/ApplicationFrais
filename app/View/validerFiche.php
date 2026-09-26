<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-widt, initial-scale=1.0">
    <title>Valider Fiche</title>
    <link rel="stylesheet" href="public/css/validerFiche_style.css">
</head>
<body>
    <table>
        <thead>
            <tr>
                <th scope="col">Nom et Prenom</th>
                <th scope="col">Mois</th>
                <th scope="col">Etat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                 <td><?= $ficheDuMois['nom'], $ficheDuMois['prenom'] ?></td>
                 <td><?= htmlspecialchars($ficheDuMois['mois']) ?></td>
                 <td><?= htmlspecialchars(ETAT_LABELS[$ficheDuMois['id_Etat']]) ?></td>
            </tr>
        </tbody>
    </table>
     <form action="index.php?page=comptable&action=updateForfaits" METHOD="POST">
            <div>
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($ficheDuMois['id_visiteur']) ?>">
                <input type="hidden" name="mois" value="<?= htmlspecialchars($ficheDuMois['mois']) ?>">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Frais Forfaires</th>
                            <th scope="col">Quantite</th>
                            <th scope="col" >Montant unitaire</th>
                            <th scope="col" >Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($forfaits as $forfait):?>
                        <tr>
                            <td><?= htmlspecialchars($forfait['libelle']) ?></td>
                            <td>
                                <input type="number" name="quantites[<?= $forfait['id'] ?>]"
                                value="<?= $forfait['quantite'] ?>" >
                            </td>
                            <td><?php echo $forfait['montant_fixe'] ?></td>
                            <td><?php
                                echo $forfait['quantite'] *  $forfait['montant_fixe'] ;
                            ?></td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
                <button type ="submit" name="Enregistrer">Enregistrer</button>
            </div>
        </form>
       
            <table>
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Libellé</th>
                            <th scope="col">Montant</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($horforfaits as $hf):?>
                            <tr>
                                <td><?= htmlspecialchars($hf['date_']) ?></td>
                                <td><?= htmlspecialchars($hf['libelle']) ?></td>
                                <td><?= htmlspecialchars($hf['montant_paye']) ?></td>
                                <td>
                                    <form method="POST" action="index.php?page=comptable&action=refuseHF">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($hf['id'])?>">
                                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($ficheDuMois['id_visiteur']) ?>">
                                        <input type="hidden" name="mois" value="<?= htmlspecialchars($ficheDuMois['mois']) ?>">
                                        <button type="submit">Refuse</button>
                                    </form> 
                                </td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            <form action="index.php?page=comptable&action=valider" METHOD="POST">
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($ficheDuMois['id_visiteur']) ?>">
                <input type="hidden" name="mois" value="<?= htmlspecialchars($ficheDuMois['mois']) ?>">
                <button type ="submit" >Valider la fiche</button>

            </form>
            <form action="index.php?page=deconnexion" method="POST">
                <button>Disconnect </button>
            </form>
            <form action="index.php?page=comptable&action=paiement" METHOD="POST">
                <button type ="submit" >Suivi des paiements</button>
            </form>
            
</body>
</html>

