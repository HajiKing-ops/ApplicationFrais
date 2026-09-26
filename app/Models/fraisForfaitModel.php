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
        
        $req = "select f.libelle,f.id , f.montant_fixe, l.quantite from Frais_forfaitise f, Ligne_frais_Forfait l where l.id_visiteur = :idVisiteur and l.mois = :mois and f.id = l.id_frais ";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':idVisiteur',$idVisiteur);
        $stmt -> bindParam(':mois', $mois);
        $stmt -> execute();
        $res = $stmt -> fetchAll();
        return $res;
    }

    public function calculateTotalForfait($idVisiteur, $mois)
    {
        $query  = "select sum(l.quantite *f.montant_fixe ) as total  
                    from frais_forfaitise f, ligne_frais_forfait l  
                    where l.id_visiteur =:idVisiteur 
                    and l.mois =:mois 
                    and f.id = l.id_frais";
        $stmt = $this -> pdo -> prepare($query);
        $stmt -> bindParam(":idVisiteur",$idVisiteur);
        $stmt -> bindParam(":mois",$mois);
        $stmt -> execute();
        $result = $stmt -> fetch(PDO::FETCH_ASSOC);
        $result = $result['total'];
        if ($result === null)
            {
                return 0;
            }
        return $result;
    }
    

    
    public function updateQuantite($idVisiteur,$mois,$idForfait,$quantite)
    {
        $req = "update Ligne_Frais_Forfait set quantite  = :quantite where id_visiteur = :idVisiteur and mois = :mois and id_frais = :idForfait";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':quantite',$quantite );
        $stmt -> bindParam(':idVisiteur', $idVisiteur);
        $stmt -> bindParam(':mois', $mois);
        $stmt -> bindParam(':idForfait',$idForfait);
        $stmt -> execute();
    }
    
    public function initforfaits($idVisiteur, $mois)
    {
        //Get all Forfait types
        $req = 'select * from frais_forfaitise';
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> execute();
        $typesfrais = $stmt -> fetchAll(PDO::FETCH_ASSOC); //return them as an associative array

        // For each type, create one empty line 
        foreach($typesfrais as $typefrais)
            {
                $sql = "insert into ligne_frais_forfait (id_visiteur, mois, id_frais, quantite) values (:idVisiteur, :mois, :idfrais, 0)";
                $stmt = $this -> pdo -> prepare($sql);
                $stmt -> bindParam(':idVisiteur',$idVisiteur);
                $stmt -> bindParam(':mois',$mois);
                $idfrais = $typefrais['id'];
                $stmt -> bindParam(':idfrais',$idfrais);
                $stmt -> execute();

            }
    }

   



}





?>