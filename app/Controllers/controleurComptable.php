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

$action = $_GET['action'] ?? "liste";



switch ($action):

    case 'liste':
        $ficheDuMois = $modelComptable -> getFichesAValider();
        //var_dump($ficheDuMois);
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
        
    case 'updateForfaits':
        $mois = $_POST['mois'];
        $idVisiteur = $_POST['user_id'];
        $quantites = $_POST['quantites'];
        foreach($quantites as $idForfait => $quantite )
            {
                if($quantite >= 0)
                    $modelForfait -> updateQuantite($idVisiteur,$mois,$idForfait,$quantite);
            }
        header('Location: index.php?page=comptable&action=voir&user_id='.$idVisiteur.'&mois='.$mois);
        exit;

        
    case 'valider': 
        $idVisiteur = $_POST['user_id'];
        $mois = $_POST['mois'];
        $totalForfait =  $modelForfait -> calculateTotalForfait($idVisiteur, $mois);
        $totalHorForfait =  $modelHorsForfait -> calculateTotalHorForfait($idVisiteur, $mois);
        $total = $totalForfait + $totalHorForfait;
        $modelComptable -> updateMontantValide($idVisiteur, $mois, $total);
        $modelComptable -> validerFiche($idVisiteur, $mois);
        header('Location: index.php?page=comptable&action=voir&user_id='.$idVisiteur.'&mois='.$mois);
        exit;
        

    case 'refuseHF':
        $id = $_POST['id'];
        $idVisiteur = $_POST['user_id'];
        $mois = $_POST['mois'];
        $modelComptable -> refuserHf($id);
        header('Location: index.php?page=comptable&action=voir&user_id='.$idVisiteur.'&mois='.$mois);
        exit;
    
    case 'paiement':
        $fichesValidees = $modelComptable -> getFichesValidees();
        require_once 'app/View/suivrePaiement.php';
        break;

    case 'mettreEnPaiement':
        $idVisiteur = $_POST['user_id'];
        $mois = $_POST['mois'];
        $currentState = STATE_VALIDATED;
        $nouvelEtat = STATE_PAYMENT_PENDING;
        $modelComptable -> changeEtat($idVisiteur, $mois, $nouvelEtat,$currentState);
        header('Location: index.php?page=comptable&action=paiement');
        exit;

    case 'rembourser':
        $idVisiteur = $_POST['user_id'];
        $mois = $_POST['mois'];
        $currentState = STATE_PAYMENT_PENDING;
        $nouvelEtat = STATE_REIMBURSED;
        $modelComptable -> changeEtat($idVisiteur, $mois, $nouvelEtat, $currentState);
        header('Location: index.php?page=comptable&action=paiement');
        exit;

    default:
        header('Location: index.php?page=comptable&action=liste');
        exit;
    endswitch;
?>