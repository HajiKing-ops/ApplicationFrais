<?php
require_once 'app/Config/config.php';
require_once 'app/Config/database.php';
require_once 'app/Config/session.php';
require_once 'app/Models/ficheFraisModel.php';
require_once 'app/Models/fraisForfaitModel.php';
require_once 'app/Models/fraisHorsForfaitModel.php';

require_login();
require_role(ROLE_VISITEUR);

//initialize empty varaibles
$mois = null;
$ficheInfo = null;
$forfaits =[];
$HorsForfaits =[];
$afficherDetails = false;

$idVisiteur = $_SESSION['user_id'];

$modelFiche = new FicheFraisModel($pdo);
$modelForfait = new fraisForfaitModel($pdo);
$modelHorsForfait =  new fraisHorsForfaitModel($pdo);

$moisList = $modelFiche -> getListeMois($idVisiteur);

if(isset($_GET['mois']))
{
    $mois  = $_GET['mois'];
    $ficheInfo = $modelFiche -> getFicheDuMois($idVisiteur, $mois);
    $forfaits = $modelForfait  -> getForfait($idVisiteur, $mois);
    $HorsForfaits = $modelHorsForfait ->  getHorsForfait($idVisiteur, $mois);
    $afficherDetails = true;

}

require_once 'app/View/consulterFrais.php';
?>