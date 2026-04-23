<?php
class FicheFraisModel {
    private $pdo;

        public function __construct($pdo)
    {
        $this -> pdo = $pdo;
    }
    public function getFicheDuMois($idVisiteur, $mois)
    {
    $req ="SELECT * FROM fiche_frais WHERE id_visiteur = :idVisiteur and  mois = :mois"  ;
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

    public function createfiche($nbr_justificatif, $montant_valide)
    {
        $req="insert into fiche_frais (id_visiteur,mois,nbr_justificatif, montant_valide ,date_modif, id_Etat) values (:id_visiteur, now(), :nbr_justificatif, :montant_valide ,:date_modif, :STATE_CREATE)";
        $stmt = $this -> pdo -> prepare($req);
        $stmt -> bindParam(":id_visiteur",$idVisiteur);
        $stmt -> bindParam(":mois",$mois);
        $stmt -> bindParam(":nbr_justificatif",$nbr_justificatif);
        $stmt -> bindParam(":id_Etat",STATE_CREATE);
        $stmt -> execute();
    }
}

?>