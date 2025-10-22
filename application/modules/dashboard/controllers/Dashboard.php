<?php
/** ALEXIS BADIA
*Titre: TABLEAU DE BOARD
*Numero de téléphone: (+257) 79 839 653
*Email: barekensabealexiss@gmail.com
*Le 17 Sept 2024
*/
class Dashboard extends CI_Controller
{
  function __construct()
  {
  // code...
  parent::__construct();
  }


  public function index()
  {
    $data['datasvehiculelibre']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR_VEHICULE_DISPO FROM `vehicule` WHERE STATUT_ID=1');
    $data['datasvehiculeall']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR_VEHICULE FROM `vehicule` WHERE 1');
    $data['dataslocations']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`MONTANT_TOTAL`) MONTANT FROM `location` WHERE `STATUT_LOC_ID`=3');
    $data['dataslocencours']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`MONTANT_TOTAL`) MONTANT FROM `location` WHERE `STATUT_LOC_ID`=2');
    $data['datasclients']=$this->Model->getRequeteOne('SELECT COUNT(DISTINCT `CLIENT_ID`) NBR_CLIENT FROM `location`  WHERE  1');
    $data['vehiculelibre']=$this->Model->getRequete('SELECT STATUT_ID,CONCAT(veh_marque.DESCRIPTION, " ",veh_modele.DESCRIPTION) MARQUE,vehicule.PLAQUE FROM `vehicule` JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE STATUT_ID=1');
    $data['vehiculeindisponible']=$this->Model->getRequete('SELECT STATUT_ID,CONCAT(veh_marque.DESCRIPTION, " ",veh_modele.DESCRIPTION) MARQUE,vehicule.PLAQUE FROM `vehicule` JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE STATUT_ID <>1');
    $data['entretiens']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`PRIX`) MONTANT FROM `veh_entretien` WHERE 1');
    $this->load->view('Dashboard_View',$data);
  }

  
  }
  ?>
