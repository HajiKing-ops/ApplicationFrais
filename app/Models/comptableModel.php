<?php 
class comptableModel{
    private $pdo;

    public function __construct($pdo)
    {
        $this -> pdo = $pdo;
    }
    public function getFichesAValider()
    {
        $req = "select f.id_visiteur, v.nom, v.prenom, f.mois, f.id_Etat from fiche_frais f, visiteur v where f.id_Etat = 2 and v.id_visiteur = f.id_visiteur";
        $stmt = $this -> pdo -> prepare($req);
        $stmt ->execute();
        $allFiche = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $allFiche;
    }
    
    public function getFichesByIdMois($idVisiteur, $mois)
    {
        $req= "select f.*, v.nom, v.prenom from fiche_frais f, visiteur v  where f.id_visiteur = :idVisiteur and mois = :mois and v.id_visiteur = f.id_visiteur";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur", $idVisiteur);
        $stmt -> bindParam(":mois", $mois);
        $stmt -> execute();
        $Fiche = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $Fiche; 
    }

    public function updateMontantValide($idVisiteur, $mois, $total)
    {
        $req = "update fiche_frais set montant_valide = :total where id_visiteur =:idVisiteur and mois =:mois";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur", $idVisiteur);
        $stmt -> bindParam(":mois", $mois);
        $stmt -> bindParam(":total", $total);
        $stmt -> execute();
    }

    public function validerFiche($idVisiteur, $mois)
    {
        $req= "update fiche_frais set id_Etat = 3, date_modif = :date_modif  where id_visiteur = :idVisiteur and mois = :mois and id_Etat = 2";
        $date_modif  = date('Y-m-d');
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur",$idVisiteur);
        $stmt -> bindParam(":mois",$mois);
        $stmt -> bindParam(":date_modif",$date_modif);
        $stmt -> execute();


    }
    
    public function refuserHf($id)
    {
        $req ="update ligne_frais_hors_forfait set libelle = concat('REFUSE : ',libelle) where id = :id AND libelle not like 'REFUSE : %'"; 
        $stmt = $this -> pdo -> prepare($req);
        $stmt ->bindParam(':id',$id);
        $stmt -> execute();
    }

    public function getFichesValidees()
    {
        $req = "select f.*, v.nom, v.prenom from fiche_frais f, visiteur v where (id_Etat = 3 or id_Etat = 4) and f.id_visiteur = v.id_visiteur ";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> execute();
        $data = $stmt -> fetchAll(PDO::FETCH_ASSOC); // as an arry 
        return $data;
    }

    public function changeEtat($idVisiteur, $mois, $nouvelEtat, $currentState)
    {
        $req= "update fiche_frais set id_Etat = :nouvelEtat where id_visiteur = :idVisiteur and mois = :mois and id_Etat = :currentState";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur",$idVisiteur);
        $stmt -> bindParam(":mois",$mois);
        $stmt -> bindParam(":nouvelEtat",$nouvelEtat);
        $stmt -> bindParam(":currentState",$currentState);
        $stmt -> execute();
    }


}   


?>