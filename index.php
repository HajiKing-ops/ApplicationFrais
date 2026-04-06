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
}
?>