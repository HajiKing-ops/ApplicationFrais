<?php
session_start();
require_once 'app/Config/config.php';
require_once 'app/Config/database.php';
require_once 'app/Config/session.php';

$page = $_GET['page'] ?? 'connexion'; // this ?? means if it dosen't exist use this default

switch($page)
{
    case 'connexion':
        require_once 'app/Controllers/controleurConnexion.php';
        break;

    case 'saisirFrais':
        require_once 'app/Controllers/controleurFrais.php';
        break;

    case 'comptable':
        require_once 'app/Controllers/controleurComptable.php';
        break;
    case 'consulterFrais':
        require_once 'app/Controllers/controleurConsulter.php';
        break;

    case 'deconnexion':
        require_once 'app/Controllers/controleurDeconnexion.php';
        break;

    default:
        require_once 'app/Controllers/controleurConnexion.php';
        break;
}



?>
