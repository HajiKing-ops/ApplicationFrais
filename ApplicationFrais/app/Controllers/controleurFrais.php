<?php
require_once 'app/Config/config.php';
require_once 'app/Config/session.php';
require_login();
require_role(ROLE_VISITEUR);

 $id = $_SESSION['user_id'];
 $nom = $_SESSION['user_name'];
 $d = date('ym');

 if (!empty($_POST['nuite']))
    {
    $p = $_POST['nuite'];
    $p = $p * 80;
    }

if (!empty($_POST['repas_midi']))
    {
    $rp_m = $_POST['repas_midi'];
    $rp_m = $rp_m * 29;                 
    }


require_once 'app/View/saisirFrais.php';

?>
