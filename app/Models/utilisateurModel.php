<?php


class UtilisateurModel {
    
    private $pdo;
    private $find_V = false;


    public function __construct($pdo)
    {
        $this -> pdo = $pdo;
    }
    public function findbylogin($login, $password)
    {
        $req ="SELECT * FROM visiteur WHERE login =:login";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":login",$login);
        $stmt -> execute();
        $user   = $stmt -> fetch();   
        if($user)
            {
                $hash = $user['mdp'];
                $res = password_verify($password, $hash);
                if(!$res)
                    {       
                        $user['role'] = 'visiteur';
                        return $user; 
                    }
                return null;
            }
        $req ="SELECT * FROM Comptable WHERE login =:login";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":login",$login);
        $stmt -> execute();
        $user   = $stmt -> fetch();   
        if(!$user)
            {
                return $user;
            }
        $hash = $user['mdp'];
        $res = password_verify($password, $hash);
        if(!$res)
            {       
                $user['role'] = 'Comptable';
                return $user;  
            }
        return null;
    }
    



    
}
        
?>
