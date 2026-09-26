<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ETAT DE FRAIS ENGAGES</title>

    <link rel="stylesheet" href="public/css/saisirFrais_style.css">
</head>

<body>


    <!-- HEADER -->
    <header class="header">

        <h1>ETAT DE FRAIS ENGAGES</h1>

        <p>
            A retourner accompagné des justificatifs au plus tard
            le 10 du mois qui suit l'engagement des frais
        </p>

    </header>


    <!-- VISITEUR -->
    <section class="hero">

        <h2>Visiteur</h2>

        <p>
            Matricule :
            <?php echo $idVisiteur; ?>
        </p>

        <p>
            Nom :
            <?php echo $nomVisiteur; ?>
        </p>

        <p>
            Mois :
            <?php echo $mois; ?>
        </p>

        <p>
            Etat :
            <?php echo ETAT_LABELS[$fiche['id_Etat']]; ?>
        </p>

    </section>


    <!-- FRAIS FORFAITAIRES -->
    <section class="section">

        <h2>Frais forfaitaires</h2>

        <form action="index.php?page=saisirFrais" method="POST">

            <input
                type="hidden"
                name="action"
                value="updateForfaits"
            >

            <table>

                <thead>

                    <tr>
                        <th>Frais forfaitaires</th>
                        <th>Quantité</th>
                        <th>Montant unitaire</th>
                        <th>Total</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($forfaits as $forfait): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($forfait['libelle']) ?>
                            </td>

                            <td>

                                <input
                                    type="number"
                                    name="quantites[<?= $forfait['id'] ?>]"
                                    value="<?= $forfait['quantite'] ?>"
                                >

                            </td>

                            <td>
                                <?= $forfait['montant_fixe'] ?> €
                            </td>

                            <td>

                                <?php
                                    echo $forfait['quantite']
                                    * $forfait['montant_fixe'];
                                ?> €

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <button type="submit">
                Enregistrer
            </button>

        </form>

    </section>


    <!-- AJOUTER FRAIS HORS FORFAIT -->
    <section class="section">

        <h2>Ajouter un frais hors forfait</h2>

        <p>
            Exemple : repas professionnel, achat de matériel,
            réservation de salle...
        </p>

        <form action="index.php?page=saisirFrais" method="POST">

            <input
                type="hidden"
                name="action"
                value="addHorsForfait"
            >


            <label>Date :</label>

            <input
                type="date"
                name="date"
            >


            <label>Libellé :</label>

            <input
                type="text"
                name="libelle"
                placeholder="Ex : repas "
            >


            <label>Montant :</label>

            <input
                type="number"
                name="montant"
                placeholder="Ex : 50"
            >


            <button type="submit">
                Ajouter
            </button>

        </form>

    </section>


    <!-- AUTRES FRAIS -->
    <section class="section">

        <h2>Autres frais</h2>

        <table>

            <thead>

                <tr>
                    <th>Date</th>
                    <th>Libellé</th>
                    <th>Montant</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($horsForfaits as $hf): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($hf['date_']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($hf['libelle']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($hf['montant_paye']) ?> €
                        </td>

                        <td>

                            <form
                                action="index.php?page=saisirFrais"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="deleteHorsForfait"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= htmlspecialchars($hf['id']) ?>"
                                >

                                <button type="submit" name="delete">
                                    Supprimer
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </section>
    <section>
        <form action="index.php?page=consulterFrais" method="POST">
            
            <Button>Consulter mes frais</Button>
                                    
        </form>
        <form action="index.php?page=deconnexion" method="POST">
            
                <Button>Disconnect</Button>
                
                                    
        </form>

    </section>
    


</body>

</html>
