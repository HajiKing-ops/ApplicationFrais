<?php
class fraisForfaitModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this -> pdo = $pdo;
    }

    public function getForfait($idVisiteur, $mois)
    {
        
        $req = "select f.libelle, f.montant-fixe, l.quantite from Frais_forfaitise f, Ligne_frais_Forfait l where f.id = :idVisiteur and mois = :mois and l.id_f.id = l.id_visiteur ";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':idVisiteur',$idVisiteur);
        $stmt -> bindParam(':mois', $mois);
        $stmt -> execute();
        $res = $stmt -> fetch();
        return $res;


    }
    public function updateQuantite($idVisiteur,$mois,$idForfait,$qantite)
    {
        $req = "update Ligne_Frais_Forfait set qantite = :qantite where id_visiteur = :idVisiteur and mois = :mois and id_frais = :idForfait";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':qantite',$qantite);
        $stmt -> bindParam(':idVisiteur', $idVisiteur);
        $stmt -> bindParam(':mois', $mois);
        $stmt -> bindParam(':idForfait',$idForfait);
        $stmt -> execute();
    }
    
    public function initforfaits($idVisiteur, $mois)
    {
        $req = 'insert into Ligne_Frais_Forfait (id_visiteur, mois, id_frais, quantite) values () ';
    }

}





?>