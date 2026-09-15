<?php 
require_once "app/Models/utilisateurModel.php";
require_once 'app/Config/database.php';
require_once 'app/Config/config.php';
require_once 'app/Config/session.php';


/*login*/

function redirect_after_login($role)
{
    if ($role == ROLE_VISITEUR)
        {
            redirect_to_page('saisirFrais');
        }

    redirect_to_page('listeFichers');
}

if( is_logged_in())
    {
        redirect_after_login($_SESSION['user_role']);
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
    

    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($login) || empty($password))
        {                   
            $error = "Invalide login or password";
            require_once 'app/View/connexion/formulaireConnexion.php';
            return ;

        }
    $find = new UtilisateurModel($pdo);
    $res = $find -> findbylogin($login, $password);
    if($res === NULL)
        {
            $error = "Invalide login or password";
            require_once 'app/View/connexion/formulaireConnexion.php';
            return; 
        }

        $_SESSION['user_id'] = $res['id'];
        $_SESSION['user_role'] = $res['role'];
        $_SESSION['user_name'] = $res['prenom'];
        $_SESSION['lastname'] = $res['nom'];

    redirect_after_login($_SESSION['user_role']);
}




?>
