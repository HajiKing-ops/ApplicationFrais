<?php
class FicheFraisModel {
    private $pdo;

        public function __construct($pdo)
    {
        $this -> pdo = $pdo;
    }
    public function getFicheDuMois($idVisiteur, $mois)
    {
    $req ="SELECT * FROM fiche_frais WHERE id_visiteur = :idVisiteur and  mois = :mois ";
            $stmt = $this -> pdo -> prepare($req);
            $stmt -> bindParam(":idVisiteur",$idVisiteur);
            $stmt -> bindParam(":mois",$mois);
            $stmt -> execute();
            $res   = $stmt -> fetch(); 
            if ($res)
                {
                    return [
                                'id_visiteur' => $res['id_visiteur'],
                                'mois' => $res['mois'],
                                'nbr_justificatif' => $res['nbr_justificatif'],
                                'montant_valide' => $res['montant_valide'],
                                'date_modif' => $res['date_modif'],
                                'id_Etat' => $res['id_Etat'],
                                
                                ];
                }
                else {
                
                    return null;
                }
    }

    public function createfiche($idVisiteur, $mois)
    {
        $req="insert into fiche_frais (id_visiteur,mois ,date_modif, id_Etat) values (:id_visiteur, :mois ,:date_modif, :id_Etat)";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":id_visiteur",$idVisiteur);
        $stmt -> bindParam(":mois",$mois);
        $id_Etat  = 1;
        $stmt -> bindParam(":id_Etat",$id_Etat);
        $date_modif  = date('Y-m-d');
        $stmt -> bindParam(":date_modif",$date_modif);
        $stmt -> execute();
    }

     

    public function closePreviousMois($idVisiteur, $moisPrecedent)
    {
        $req = "update fiche_frais set id_Etat = :id_Etat where id_visiteur = :idVisiteur and mois = :moisPrecedent and id_Etat = 1";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur", $idVisiteur);
        $stmt -> bindParam(":moisPrecedent", $moisPrecedent);
        $id_Etat = 2;
        $stmt -> bindParam(":id_Etat", $id_Etat);
        $stmt -> execute();

    }

    public function getListeMois($idVisiteur)
    {
        $req="select mois from fiche_frais where id_visiteur = :idVisiteur order by mois desc";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":idVisiteur", $idVisiteur);
        $stmt -> execute();
        $getmois = $stmt -> fetchAll(PDO::FETCH_ASSOC); // as an arry 
        return $getmois;
    } 
    
}

?>