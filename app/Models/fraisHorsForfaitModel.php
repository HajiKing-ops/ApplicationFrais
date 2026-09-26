<?php
class FraisHorsForfaitModel{
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getHorsForfait($idVisiteur, $mois)
    {
        $req = "select * from ligne_frais_hors_forfait where id_visiteur = :idVisiteur and mois = :mois";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':idVisiteur',$idVisiteur);
        $stmt -> bindParam(':mois',$mois);
        $stmt -> execute();
        $res = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $res;

    }

    public function addHorsForfait($idVisiteur, $mois, $date, $libelle, $montant)
    {
        $req= "insert into ligne_frais_hors_forfait (libelle, date_, montant_paye,id_visiteur,mois) values (:libelle, :date, :montant_paye, :idVisiteur, :mois )";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':libelle',$libelle);
        $stmt -> bindParam(':date',$date);
        $stmt -> bindParam(':mois',$mois);
        $stmt -> bindParam(':montant_paye',$montant);
        $stmt -> bindParam(':idVisiteur',$idVisiteur);
        $stmt -> execute();
    }

    public function deleteHorsForfait($id, $idVisiteur)
    {
        $req= "Delete from ligne_frais_hors_forfait where id  = :id and id_visiteur = :idVisiteur";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(':id',$id);
        $stmt -> bindParam(':idVisiteur',$idVisiteur);
        $stmt -> execute();
        
    }

        public function calculateTotalHorForfait($idVisiteur, $mois)
    {
        $query = "select sum(montant_paye) as total
                  from ligne_frais_hors_forfait
                  where id_visiteur  = :idVisiteur
                  and mois = :mois
                  and libelle not like 'REFUSE :%'";
        $stmt = $this -> pdo -> prepare($query);
        $stmt -> bindParam(":idVisiteur", $idVisiteur);
        $stmt -> bindParam(":mois", $mois);
        $stmt -> execute();
        $result = $stmt -> fetch(PDO::FETCH_ASSOC);
        $result = $result['total'];
        if($result === null) 
            return 0;
        return $result;
    }

}

?>