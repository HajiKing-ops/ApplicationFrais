<?php 
require_once "/app/Models/utilisateurModel.php";
require_once '/app/config/database.php';
require_once '/app/config/config.php';
require_once '/app/config/session.php';


if( is_logged_in())
    {
        if($_SESSION['role'] == ROLE_VISITEUR)
            {
                header("Location: app/view/saisirFrais.php");
                exit;
            }
        else{ 
            header("Location: app/view/listeFiches.php");
            exit;
        }
    }
    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        control();
    }
function control()
{
    $error = "Invalide email or password";

    $login = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($login) || empty($password))
        {
            return $error;
        }
    $find = new UtilisateurModel($pdo);
    $res = $find -> findbylogin($login, $password);
    if($res == NULL)
        {
            return $error;
        }
    else 
        {
            $_SESSION['user_id'] = $res['id'];
            $_SESSION['role'] = $res['role'];
            $_SESSION['name'] = $res['prenom'];
            $_SESSION['lastname'] = $res['nom'];
        }
    if ( $_SESSION['role'] == ROLE_VISITEUR)
        {
            header("Location: app/view/saisirFrais.php");
            exit;
        }
    else{ 
        header("Location: app/view/listeFiches.php");
          exit;
        }
}



?>