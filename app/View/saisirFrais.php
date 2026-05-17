
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETAT DE FRAIS ENGAGES</title>
</head>
<body>
        <div>
            <h1>ETAT DE FRAIS ENGAGES</h1>
        </div>
        <div>
            <p>A retourner accompagné des justificatifs au plus tard le 10 du mois qui suit l'engagement des frais</p><br><br>
        </div>
        <div>
            <h2>Visiteur</h2>
            <p>Matricule</p>
            <p><?php
           
            echo $idVisiteur;
            ?></p>
            <p>Nom</p>
            <p><?php
            
            echo $nomVisiteur;
            ?></p>
            <h3>Mois</h3>
            <p><?php
            
            echo $mois;
            ?>
            </p>
        <p>Etat <?php 
        echo ETAT_LABELS[$fiche['id_Etat']];
        ?>
        </p>
        </div>
        <form action="index.php?page=saisirFrais" METHOD="POST">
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
            <form action ="index.php?page=saisirFrais" method="POST">
                <input type="text" name ="date">
                <input type="text" name="libelle">
                <input type="text" name="montant">
                <input type="hidden" name="action" value ="addHorsForfait">
                <button type="submit">addHorsForfait</button>
            </form>
            
                <h1>Autre Frais</h1>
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
                        <?php foreach($horsForfaits as $hf):?>
                            <tr>
                                <td><?= htmlspecialchars($hf['date_']) ?></td>
                                <td><?= htmlspecialchars($hf['libelle']) ?></td>
                                <td><?= htmlspecialchars($hf['montant_paye']) ?></td>
                                <td>
                                    <form action="index.php?page=saisirFrais" method="POST">
                                        <input type="hidden" name="action" value ="deleteHorsForfait">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($hf['id'])?>">
                                        <button type ="submit" name="delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            
</body>
</html>