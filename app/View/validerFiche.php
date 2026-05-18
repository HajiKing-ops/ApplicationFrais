<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Valider Fiche</title>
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
                 <td><?= htmlspecialchars($ficheDuMois['nom'], $ficheDuMois['prenom']) ?></td>
                 <td><?= htmlspecialchars($ficheDuMois['mois']) ?></td>
                 <td><?= htmlspecialchars(ETAT_LABELS[$ficheDuMois['id_Etat']]) ?></td>
            </tr>
        </tbody>
    </table>
     <form action="" METHOD="POST">
            <input type="hidden" name="action" value="updateForfaits">
            <div>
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
                                <input type="hidden" name="id" value="<?= htmlspecialchars($hf['id'])?>">
                                <button type ="submit" name="refuse">Refuse</button>
                                    
                                </td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>

            <button type ="submit" name="valider">Valider la fiche</button>
</body>
</html>




 $forfaits = $req = "select f.libelle,f.id , f.montant_fixe, l.quantite from Frais_forfaitise f, Ligne_frais_Forfait l where l.id_visiteur = :idVisiteur and l.mois = :mois and f.id = l.id_frais ";

  $horforfaits = $req = "select * from ligne_frais_hors_forfait where id_visiteur = :idVisiteur and mois = :mois";