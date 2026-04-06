<?php 
require_once "app/Models/utilisateurModel.php";
require_once 'app/config/database.php';
require_once 'app/config/config.php';
require_once 'app/config/session.php';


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
        control($pdo);
    }
    else 
        {
            require_once 'app/View/connexion/formulaireConnexion.php';
        }
function control($pdo)
{
    

    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    if (empty($login) || empty($password))
        {
            $error = "Invalide email or password";
            require_once 'app/View/connexion/formulaireConnexion.php';
            return ;

        }
    $find = new UtilisateurModel($pdo);
    $res = $find -> findbylogin($login, $password);
    if($res == NULL)
        {
            $error = "Invalide email or password";
            require_once 'app/View/connexion/formulaireConnexion.php';
            return; 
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