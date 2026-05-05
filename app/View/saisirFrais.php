
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETAT DE FRAIS ENGAGES</title>
</head>
<body>
    <form action="index.php?page=saisirFrais" METHOD="POST">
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
        echo $fiche['id_Etat'];
        ?>
        </p>
        </div>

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
                    <tr>
                        <th scope ="row">   
                        <td> <input type="number" name = "nuite"></td>
                        <td>80.00</td>
                        <td><?php
                            echo $p;
                        ?></td>
                    </tr>
                    <tr>
                        <th scope ="row">Repas Midi</th>
                        <td><input type="number" name = "repas_midi"></td>
                        <td>29.00</td>
                        <td><?php
                       echo $rp_m;
                        ?></td>
                    </tr>
                    <tr>
                        <th scope ="row">Kilométrage</th>
                        <td><input type="text" name = "Kilometer"></td>
                        <td ><input="number" name="Quantité"></td>
                        <td>0.67</td>
                        <td>Total</td>
                    </tr>
                </tbody>
            </table>
            <h1>Autre Frais</h1>    
            <table>
                <thead>
                    <th scope="col">Date</th>
                    <th scope="col">Libellé</th>
                    <th scope="col">Montant</th>
                </thead>
            </table>
        </div>
     
    
   

    </form>
</body>
</html>


ETAT DE FRAIS ENGAGES


