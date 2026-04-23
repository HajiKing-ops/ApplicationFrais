<?php


class UtilisateurModel {
    
    private $pdo;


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
                if($res)
                    {       
                        return [
                            'id' => $user['id_visiteur'],
                            'prenom' => $user['prenom'],
                            'nom' => $user['nom'],
                            'role' => 'visiteur'
                            ];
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
                return null;
            }
        $hash = $user['mdp'];
        $res = password_verify($password, $hash);
        if($res)
            {       
                return [
                            'id' => $user['id'],
                            'prenom' => $user['prenom'],
                            'nom' => $user['nom'],
                            'role' => 'comptable'
                            ]; 
            }
        return null;
    }
    



    
}
        
?>
