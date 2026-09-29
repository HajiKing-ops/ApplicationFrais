<?php
require_once 'app/Config/config.php';
require_once 'app/Config/database.php';
require_once 'app/Config/session.php';
require_once 'app/Models/ficheFraisModel.php';
require_once 'app/Models/fraisForfaitModel.php';
require_once 'app/Models/fraisHorsForfaitModel.php';

require_login();
require_role(ROLE_VISITEUR);

 $idVisiteur = $_SESSION['user_id'];
 $nomVisiteur = $_SESSION['user_name'];
 $mois = date('Ym');
 $moisPrecedent = date('Ym', strtotime('first day of last month'));

 // to check the date that have to be in this month
 $currentMonth = date('Y-m-d', strtotime('first day of this month'));
 $nextMonth    = date('Y-m-d', strtotime('first day of next month'));

 $model = new FicheFraisModel($pdo);
 $frias = new fraisForfaitModel($pdo);
 $FraisHorforfait = new FraisHorsForfaitModel($pdo); 
 $error = null;
 $fiche = $model -> closePreviousMois($idVisiteur,$moisPrecedent);
 $fiche = $model -> getFicheDuMois($idVisiteur,$mois);
   
 if($fiche === null)
    {
        $model -> createfiche($idVisiteur,$mois);
        $frias -> initforfaits($idVisiteur,$mois);
    }
    $fiche = $model -> getFicheDuMois($idVisiteur,$mois);
    if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            if($_POST['action'] === 'updateForfaits')
                {
                    $quantites = $_POST['quantites'];
                    foreach ($quantites as $idForfait => $quantite)
                    {
                        if($quantite >= 0)
                            {
                                $frias -> updateQuantite($idVisiteur,$mois,$idForfait,$quantite);
                            }
                            else
                                $error = "you can't chose the negitive number";
                    }
                    
                }

     
            if($_POST['action'] === 'addHorsForfait')           {
                    $date = $_POST['date'];
                    $libelle = $_POST['libelle'];
                    $montant = $_POST['montant'];
                    if(empty($date) || empty($libelle) || empty($montant))
                        {
                            $error = "Tous les champs sont obligatoires";
                        }

                        if(!$date <= $currentMonth || $date >= $nextMonth)
                        {
                        
                        }else {
                                $FraisHorforfait -> addHorsForfait($idVisiteur, $mois, $date, $libelle, $montant);
                            }
                    
                }

            if($_POST['action'] === 'deleteHorsForfait')
            {
                $id = $_POST['id'];

                $FraisHorforfait -> deleteHorsForfait($id, $idVisiteur);


            }

        }
    $forfaits = $frias -> getForfait($idVisiteur, $mois);
    $horsForfaits = $FraisHorforfait -> getHorsForfait($idVisiteur, $mois);
    

require_once 'app/View/saisirFrais.php';

?>
