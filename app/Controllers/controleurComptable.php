<?php
require_once 'app/Config/config.php';
require_once 'app/Config/database.php';
require_once 'app/Config/session.php';
require_once 'app/Models/ficheFraisModel.php';
require_once 'app/Models/fraisForfaitModel.php';
require_once 'app/Models/fraisHorsForfaitModel.php';
require_once 'app/Models/comptableModel.php';

require_login();
require_role(ROLE_COMPTABLE);

$modelComptable = new comptableModel($pdo);
$modelFiche = new FicheFraisModel($pdo);
$modelForfait = new fraisForfaitModel($pdo);
$modelHorsForfait =  new fraisHorsForfaitModel($pdo);

$action = $_GET['action'];



switch ($action):

    case 'liste':
        $ficheDuMois = $modelComptable -> getFichesAValider();
        require_once 'app/View/listeFichers.php';
        break;

    case 'voir':
        $mois = $_GET['mois'];
        $idVisiteur = $_GET['user_id'];
        $ficheDuMois = $modelComptable -> getFichesByIdMois($idVisiteur, $mois);
        $forfaits = $modelForfait -> getForfait($idVisiteur, $mois);
        $horforfaits = $modelHorsForfait -> getHorsForfait($idVisiteur, $mois);
        require_once 'app/View/validerFiche.php';
        break; 
    
    case 'valider': 
        $idVisiteur = $_POST['user_id'];
        $mois = $_GET['mois'];
        $modelComptable -> validerFiche($idVisiteur, $mois);        
        header('Location: index.php?page=comptable&action=liste');
        exit;
        break;

    case 'refuseHF':
        $id = $_POST['id'];
        $modelComptable -> refuserHf($id);
        header('Location: index.php?page=comptable&action=voir&idVisiteur=x&mois=y');
        exit;
        break;
    
    case 'paiment':
        $fichesValidees = $modelComptable -> getFichesValidees();
        header('Location: index.php?page=comptable&action=paiement');
        exit;

    case 'mettreEnPaiement':
        $nouvelEtat = STATE_PAYMENT_PENDING;
        $modelComptable -> changeEtat($idVisiteur, $mois, $nouvelEtat);
        header('Location: index.php?page=comptable&action=paiement');
        exit; 
        break;

    case 'rembourser':
        $nouvelEtat = STATE_REIMBURSED;
        $modelComptable -> changeEtat($idVisiteur, $mois, $nouvelEtat);
        header('Location: index.php?page=comptable&action=paiement');
        exit;

    default:
        header('Location: index.php?page=comptable&action=liste');
        exit;
    endswitch;
?>