<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GSB - État de frais</title>
    <link rel="stylesheet" href="public/css/consulter_style.css">
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header class="page-header">

        <h1>ETAT DE FRAIS ENGAGES</h1>

        <p class="subtitle">
            A retourner accompagné des justificatifs au plus tard
            le 10 du mois qui suit l'engagement des frais
        </p>

    </header>
    <nav class="visitor-nav">

    <a href="index.php?page=saisirFrais">
        Saisir mes frais
    </a>

    <a href="index.php?page=consulterFrais">
        Consulter mes frais
    </a>

    <form action="index.php?page=deconnexion" method="POST">
        <button type="submit">Déconnexion</button>
    </form>

</nav>


    <!-- CHOIX DU MOIS -->
    <section class="card">

        <h2>Consulter une fiche</h2>

        <form action="index.php" method="GET" class="month-form">

            <input type="hidden" name="page" value="consulterFrais">

            <div class="form-group">

                <label for="mois">
                    Choisir le mois
                </label>

                <select name="mois" id="mois">

                    <?php foreach ($moisList as $mois): ?>

                        <option value="<?= htmlspecialchars($mois['mois']) ?>">
                            <?= htmlspecialchars($mois['mois']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="btn-primary">
                Afficher
            </button>

        </form>

    </section>


    <?php if ($afficherDetails === true): ?>


        <!-- INFORMATIONS FICHE -->
        <section class="card">

            <h2>Informations de la fiche</h2>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>
                        <th>Visiteur</th>
                        <th>Mois</th>
                        <th>Justificatifs</th>
                        <th>Montant validé</th>
                        <th>Dernière modification</th>
                        <th>État</th>
                    </tr>

                    </thead>

                    <tbody>

                    <tr>

                        <td>
                            <?= htmlspecialchars($ficheInfo['id_visiteur']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($ficheInfo['mois']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($ficheInfo['nbr_justificatif']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($ficheInfo['montant_valide']) ?> €
                        </td>

                        <td>
                            <?= htmlspecialchars($ficheInfo['date_modif']) ?>
                        </td>

                        <td>

                            <span class="status">
                                <?= htmlspecialchars(
                                    ETAT_LABELS[$ficheInfo['id_Etat']]
                                ) ?>
                            </span>

                        </td>

                    </tr>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FRAIS FORFAITAIRES -->
        <section class="card">

            <h2>Frais forfaitaires</h2>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>
                        <th>Libellé</th>
                        <th>Montant unitaire</th>
                        <th>Quantité</th>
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
                                <?= htmlspecialchars($forfait['montant_fixe']) ?> €
                            </td>

                            <td>
                                <?= htmlspecialchars($forfait['quantite']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $forfait['montant_fixe']
                                    * $forfait['quantite']
                                ) ?> €
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FRAIS HORS FORFAIT -->
        <section class="card">

            <h2>Frais hors forfait</h2>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>
                        <th>Date</th>
                        <th>Libellé</th>
                        <th>Montant</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($HorsForfaits as $hf): ?>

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

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>
 

    <?php endif; ?>


</div>

</body>
</html>