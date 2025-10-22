<?php
/** ALEXIS BADIA
*Titre: GESTION DES Locations
*Numero de téléphone: (+257) 79 839 653
*Email: barekensabealexiss@gmail.com
*Le 15 Sept 2024
*/
class Locations extends CI_Controller
{
   function __construct()
  {
  // code...
  parent::__construct();
  }


public function redirection()
{
  redirect(base_url('ihm/Locations/liste'));
}

  //fonction pour afficher la view de location
  public function location()
  {
    $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE 1 AND client.STATUT_ID=1 ORDER BY client.CLIENT_ID DESC');
    $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE 1 AND `STATUT_ID`=1');
    $this->load->view('Vehicule_Location_Add_View',$data);
  }


    //fonction pour afficher la view pour facture/proforma
    public function facturer($id)
    {
      $data['client']=$this->Model->getRequeteOne('SELECT client.NOM,client.PRENOM,location.LOCATION_ID FROM `location` JOIN client ON client.CLIENT_ID=location.CLIENT_ID WHERE MD5(LOCATION_ID)="'.$id.'"');
      $this->load->view('Vehicule_Location_Facturation_View',$data);
    }




  //get prix d'un vehicule en faisant location
  public function getprix()
  {
    $vehicule=$this->input->post('vehicule');
    $datas=$this->Model->getRequeteOne('SELECT `PRIX_JOURNALIER` FROM `vehicule` WHERE `VEHICULE_ID`='.$vehicule);
    echo intval($datas['PRIX_JOURNALIER']);
  }


    //get numero facture ou pro lors de la facturaction
    public function getnumero()
    {
      $categorie=$this->input->post('categorie');
      if ($categorie==0) {
        $datas=$this->Model->getRequeteOne('SELECT (MAX(`NUM`)+1) NUM FROM `location_traitement` WHERE `STATUT_LOC_ID`=7');
        $numero=350;
        if (intval($datas['NUM'])!=0) {
          $numero=intval($datas['NUM']);
        }
      }
      else {
        $datas=$this->Model->getRequeteOne('SELECT (MAX(`NUM`)+1) NUM FROM `location_traitement` WHERE `STATUT_LOC_ID`=5');
        $numero=1001;
        if (intval($datas['NUM'])!=0) {
          $numero=intval($datas['NUM']);
        }
      }
      
      echo $numero;
    }


  //fonction pour traiter les locations
  public function louer()
  {
    $client= $this->input->post('CLIENT_ID');
    $avance = $this->input->post('MONTANT_AVANCE');
    $devise = $this->input->post('DEVISE');
    $WEEKEND_INCLUS  = $this->input->post('WEEKEND_INCLUS');
    //validation des donnees
    // $this->form_validation->set_rules('CLIENT_ID', '', 'required',array(
    //   'required' => 'Le client est obligatoire'));
    // $this->form_validation->set_rules('PRIX', '', 'required',array(
    // 'required' => 'Le prix est obligatoire'));
    // $this->form_validation->set_rules('DEBUT', '', 'required',array(
    // 'required' => 'La date debut est obligatoire'));
    // $this->form_validation->set_rules('FIN', '', 'required',array(
    // 'required' => 'La date fin est obligatoire'));
    // $this->form_validation->set_rules('DESTINATION', '', 'required',array(
    // 'required' => 'La destination est obligatoire'));
    //if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    // $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE client.STATUT_ID=1');
    // $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE `STATUT_ID`=1');
    // $this->load->view('Vehicule_Location_Add_View',$data);
    // $data['CLIENT_ID']=$this->input->post('CLIENT_ID');
    // $this->load->view('Vehicule_Location_Add_View',$data);
    // }
    //  else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $dernierdata=$this->Model->getRequeteOne('SELECT `LOCATION_ID`,`NUM_FACTURE`,`NUM_PROF` FROM `location` WHERE 1 ORDER BY `LOCATION_ID` DESC LIMIT 1');
    if($dernierdata)
    {
     $numfact=$dernierdata['NUM_FACTURE']+1;
     $numpro=$dernierdata['NUM_PROF']+1;
    }
    else{
     $numfact=988;
     $numpro=334;
    }
    $user_id=$this->session->userdata('USER_ID');
    $data_insert = array(
      'CLIENT_ID'=>$client,
      'STATUT_LOC_ID'=> 1,
      'USER_ID'=> $user_id,
      'MONTANT_AVANCE'=>$avance,
      'DEVISE'=>$devise,
      'WEEKEND_INCLUS'=>$WEEKEND_INCLUS,
      'NUM_FACTURE'=>$numfact,
      'NUM_PROF'=>$numpro,
    );

    $table='location';
    $locationid = $this->Model->insert_last_id($table,$data_insert);

    //TEST SI LE CART N'EST PAS VIDE
    $prixtotal=0;
    if ($this->cart->contents())
           {
             foreach ($this->cart->contents() as $items)
             {
               $array = array(
                 'VEHICULE_ID'=>$items['id'],
                 'DEBUT'=>$items['debut'],
                 'FIN'=>$items['fin'],
                 'PRIX'=>$items['prix'],
                 'DESTINATION'=>$items['destination'],
                 'LOCATION_ID'=>$locationid,
                 'STATUT_LOC_ID'=>1);
              $this->Model->insert_last_id('location_details',$array);

              //calcul du montant total
              $date1 = new DateTime($items['debut']);
              $date2 = new DateTime($items['fin']);
              $interval = $date1->diff($date2);
              $numberOfDays = ($interval->days)+1;

              //FONCTION QUI ENLEVE LES WEEKEND
              $workingDays = $this->notifications->getWorkingDays($items['debut'], $items['fin']);
              
              $prixtotal+=$workingDays*$items['prix'];
              if($WEEKEND_INCLUS==1)
              {
                $prixtotal+=$numberOfDays*$items['prix'];
              }
              
              //Mise a jour statut vehicule
              $data_updates=array('STATUT_ID'=>1);
              $tables='vehicule';
              $critere=array('VEHICULE_ID'=>$items['id']);
              $this->Model->update($tables,$critere,$data_updates);
     
             }
           }

        //Mise a jour location
        $data_loc=array('MONTANT_TOTAL'=>$prixtotal);
        $tablesloc='location';
        $critereloc=array('LOCATION_ID'=>$locationid);
        $this->Model->update($tablesloc,$critereloc,$data_loc);

        //detruire les donnees dans le cart
        $this->cart->destroy();
        $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès </div>';
        $this->session->set_flashdata($data);
        $this->redirection();
    //}
  }


//FUNCTION POUR AJOUTER DANS LE PANNIER
public function addcart()
{
  $vehicule=$this->input->post('VEHICULE_ID');
  $prix=$this->input->post('PRIX');
  $destination=$this->input->post('DESTINATION');
  $debut=$this->input->post('DEBUT');
  $fin=$this->input->post('FIN');
  $WEEKEND_INCLUS  = $this->input->post('WEEKEND_INCLUS');
  $id_cart=$vehicule;
  $datass = array(
    'id'      => $id_cart,
    'qty'     => 1,
    'price'   => 1,
    'name'    => 'location',
    'prix'=>$prix,
    'destination'=>$destination,
    'debut'=>$debut,
    'fin'=>$fin,
  );
  $this->cart->insert($datass);

  $table='<div class="table-responsive"><table class="table table-bordered table-striped table-hover table-condensed">
  <tr>
  
  <td>#</td>
  <td>VEHICULE</td>
  <td>DESTINATION</td>
  <td>DEBUT</td>
  <td>FIN</td>
  <td>JRS</td>
  <td>PRIX.U</td>
  <td>PRIX.T</td>
  <td>SUPPRIMER</td>
  </tr>
  ';
  $i=0;
  $j=1;

  foreach ($this->cart->contents() as $items) {
      //calcul du montant total
  $date1 = new DateTime($items["debut"]);
  $date2 = new DateTime($items["fin"]);
  $interval = $date1->diff($date2);
  $numberOfDays = ($interval->days)+1;

                //FONCTION QUI ENLEVE LES WEEKEND
                $workingDays = $this->notifications->getWorkingDays($items['debut'], $items['fin']);
              
                $prixtotal=$workingDays*$items['prix'];
                $jrs=$workingDays;
                if($WEEKEND_INCLUS==1)
                {
                  $prixtotal=$numberOfDays*$items['prix'];
                  $jrs=$numberOfDays;
                }

   $i++;
   $j++;
   $vehicule=$this->Model->getRequeteOne('SELECT veh_marque.DESCRIPTION MARQUE,veh_modele.DESCRIPTION MODEL,vehicule.PLAQUE FROM `vehicule` JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE `VEHICULE_ID`='.$items['id']);
   $table.='<tr>
   <td>'.$i.'</td>
   <td>'.$vehicule["MARQUE"].' '.$vehicule["MODEL"].' '.$vehicule["PLAQUE"].'</td>
   <td>'.$items["destination"].'</td>
   <td>'.$items["debut"].'</td>
   <td>'.$items["fin"].'</td>
   <td>'.$jrs.'</td>
   <td>'.number_format($items["prix"], 0, '', ' ').'</td>
   <td>'.number_format($prixtotal, 0, '', ' ').'</td>
   <td><input type="hidden" id="rowid'.$j.'" value='.$items['rowid'].'>
   <button class="btn btn-danger btn-xs" type="button" onclick="remove_ct('.$j.')">x</button>
   </td>
   </tr>';
 }

 $table.='</table> <div>

 </div></div>';

 echo $table;
}


//Supprimer dans le panier
public function remove_cart()
{
  $rowid = $this->input->post('rowid');
  $this->cart->remove($rowid);
  $table = null;
  $i = 0;
  $j=1;
  if ($this->cart->contents()) {
    $table='<div class="table-responsive"><table class="table table-bordered table-striped table-hover table-condensed">
    <tr>
    <td>#</td>
    <td>VEHICULE</td>
    <td>DESTINATION</td>
    <td>DEBUT</td>
    <td>FIN</td>
    <td>JRS</td>
    <td>PRIX.U</td>
    <td>PRIX.T</td>
    <td>SUPPRIMER</td>
    </tr>';
    $i=0;
    $j=1;
  
    foreach ($this->cart->contents() as $items) {
        //calcul du montant total
    $date1 = new DateTime($items["debut"]);
    $date2 = new DateTime($items["fin"]);
    $interval = $date1->diff($date2);
    $numberOfDays = ($interval->days)+1;
    $prixtotal=$numberOfDays*$items["prix"];
     $i++;
     $j++;
     $vehicule=$this->Model->getRequeteOne('SELECT veh_marque.DESCRIPTION MARQUE,veh_modele.DESCRIPTION MODEL,vehicule.PLAQUE FROM `vehicule` JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE `VEHICULE_ID`='.$items['id']);
     $table.='<tr>
     <td>'.$i.'</td>
     <td>'.$vehicule["MARQUE"].' '.$vehicule["MODEL"].' '.$vehicule["PLAQUE"].'</td>
     <td>'.$items["destination"].'</td>
     <td>'.$items["debut"].'</td>
     <td>'.$items["fin"].'</td>
     <td>'.$numberOfDays.'</td>
     <td>'.number_format($items["prix"], 0, '', ' ').'</td>
     <td>'.number_format($prixtotal, 0, '', ' ').'</td>
     <td><input type="hidden" id="rowid'.$j.'" value='.$items['rowid'].'>
     <button class="btn btn-danger btn-xs" type="button" onclick="remove_ct('.$j.')">x</button>
     </td>
     </tr>';
   }
  
   $table.='</table> <div>
  
   </div></div>';
  
   echo $table;
}
}



  //Afficher la view des listes de Locations
  public function index()
  {
    $data['title']='Liste des Locations';
    $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE client.STATUT_ID=1');
    $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE  1');
    $data['CLIENT_ID']=$this->input->post('CLIENT_ID');
    $data['VEHICULE_ID']=$this->input->post('VEHICULE_ID');
    $this->load->view('Locations_Liste_View',$data);
  }


    ///liste des locations
    public function Listing_locatios($id,$vehicule,$client,$datedebut,$datefin)
    {
      if ($id==0) {
        $criterevehicul='';
      }
      else{
      $criterevehicul='AND location_details.VEHICULE_ID='.$id;
      }
      if ($vehicule==0) {
        $criterevehiculs='';
      }
      else
      {
        $criterevehiculs='AND location_details.VEHICULE_ID='.$vehicule;
      }
      if ($client==0) {
        $critereclient='';
      }
      else
      {
        $critereclient='AND location.CLIENT_ID='.$client;
      }
      if ($datedebut==0) {
        $criterecdebut='';
      }
      else
      {
        $criterecdebut='AND location_details.DEBUT="'.$datedebut.'"';
      }
      if ($datefin==0) {
        $criterefin='';
      }
      else
      {
        $criterefin='AND location_details.FIN="'.$datefin.'"';
      }
 
      $query_principal = 'SELECT WEEKEND_INCLUS,LOCATION_DET_ID,location.`LOCATION_ID`,NUM_FACTURE,NUM_PROF,client.NOM,client.PRENOM,location_details.DEBUT,location_details.PRIX,location_details.FIN,location_details.DESTINATION,location.MONTANT_TOTAL,loc_statut.DESCRIPTION,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,location.`DATE_INSERTION`,vehicule.PLAQUE FROM `location_details` JOIN location ON location.LOCATION_ID=location_details.LOCATION_ID JOIN client ON client.CLIENT_ID=location.CLIENT_ID JOIN loc_statut ON loc_statut.STATUT_LOC_ID=location_details.STATUT_LOC_ID JOIN admin_users ON admin_users.USER_ID=location.USER_ID JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID WHERE 1 '.$criterevehicul.' '.$criterevehiculs.' '.$critereclient.' '.$criterecdebut.' '.$criterefin;

      $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
      $limit = 'LIMIT 0,10';
      if ($_POST['length'] != -1) {
        $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
      }
  
      $order_by = '';
      if (!empty($order_by)) {
        $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY LOCATION_DET_ID DESC';
      }
  
      $search = !empty($_POST['search']['value']) ? (' AND (PLAQUE  LIKE "%' . $var_search . '%" OR location_details.DESTINATION LIKE "%' . $var_search . '%" OR client.NOM LIKE "%' . $var_search . '%" OR client.PRENOM LIKE "%' . $var_search . '%" OR CONCAT(client.NOM," ",client.PRENOM) LIKE "%' . $var_search . '%" OR location_details.DEBUT LIKE "%' . $var_search . '%" OR CONCAT(admin_users.NOM," ",admin_users.PRENOM) LIKE "%' . $var_search . '%" OR location_details.FIN LIKE "%' . $var_search . '%" OR location.MONTANT_TOTAL LIKE "%' . $var_search . '%" )') :'';
  
      $critaire = '';
      $order_by="ORDER BY LOCATION_DET_ID";
  
      $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
      $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
      $fetch_locations = $this->Model->datatable($query_secondaire);
      $data = array();
      $u = 1;
      $MONTANT_TOTAL=0;

      foreach ($fetch_locations as $val)
      {

       //calcul du montant total
       $date1 = new DateTime($val->DEBUT); 
       $date2 = new DateTime($val->FIN);
       $interval = $date1->diff($date2);
       $numberOfDays = ($interval->days)+1;
       

                     //FONCTION QUI ENLEVE LES WEEKEND
                     $workingDays = $this->notifications->getWorkingDays($val->DEBUT, $val->FIN);
              
                     $prixtotal=$workingDays*$val->PRIX;
                     $weekend='NON';
                     if($WEEKEND_INCLUS==1)
                     {
                       $prixtotal=$numberOfDays*$val->PRIX;
                       $weekend='OUI';
                     }


       
        $post = array();
        $post[] = $u++;
        $post[] = $val->PLAQUE;
        $post[] = $val->NOM . ' ' . $val->PRENOM;
        $post[] = $val->DESTINATION;
        $post[] = date('d/m/Y', strtotime($val->DEBUT)). ' - ' . date('d/m/Y', strtotime($val->FIN));
        $post[] =number_format($prixtotal, 0, '', ' ');
        $post[] = $val->USERS;
        $post[] =($val->DESCRIPTION=="Terminée")?'<i class="fas fa-check-circle" style="color:green;"></i> Terminée':'<i class="fas fa-times-circle" style="color:red;"></i>'.$val->DESCRIPTION;
        
        $post[] = "<a class='btn btn-success btn-sm' href='".base_url('ihm/Locations/traiter_location/').md5($val->LOCATION_DET_ID)."'><i class='fas fa-edit'></i></a>&nbsp;<button type='button' target='_blank' class='btn btn-success btn-sm' data-toggle='modal' data-target='#exampleModal".md5($val->LOCATION_DET_ID)."'>
                <i class='fa fa-file' aria-hidden='true'></i></button>
            <div class='modal fade' id='exampleModal".md5($val->LOCATION_DET_ID)."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Facturation  pour une location de  ". $val->NOM . ' ' . $val->PRENOM." </h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>

                <form action='".base_url('pdf/Pdf/index')."' method='post'>
        
                  <input type='hidden' name='LOCATION_DET_ID' value='".$val->LOCATION_DET_ID."'>
                  <input type='hidden' id='LOCATION_ID' name='LOCATION_ID' value='".$val->LOCATION_ID."'>

                        <label for='CATEGORIE'>Catégorie <span style='color:red'>*</span> </label>
                           <select class='form-control' name='CATEGORIE' id='CATEGORIE' onchange='getinput()' required >
                          <option>--Selectionner--</option>
                          <option value='0'>Proforma</option>
                          <option value='1'>Facture</option>

                           </select>
                         <br>

                <div>
                <label for='NUMERO'>Numéro <span style='color:red'>*</span></label>
                <input class='form-control' type='text' id='NUMERO' name='NUM' value='' required>
                </div>
                <br>
                  
                <div id='divnumero'>
                 <label for='NUM_BON'>Numéro du bon de commande <span style='color:red'>*</span></label>
                <input class='form-control' type='text' id='NUM_BON' name='NUM_BON' value='N/A' required>
                </div>
                 <br>

                   <input type='submit' class='btn btn-primary' value='Valider' target='_blank'>
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Quitter</button>
                        
                      </div>
                      </form>
                    </div>
                  </div>
                </div>";
        $data[] = $post;
      }
      $output = array(
        "draw" => intval($_POST['draw']),
        "recordsTotal" => $this->Model->all_data($query_principal),
        "recordsFiltered" => $this->Model->filtrer($query_filter),
        "data" => $data
      );
      echo json_encode($output);
    }



///liste des chauffeurs
  public function Listing()
  {
    $query_principal = 'SELECT veh_chauffeur.CHAUFFEUR_ID,ADRESSE,veh_chauffeur.NOM,veh_chauffeur.PRENOM,veh_chauffeur.TEL,veh_chauffeur.EMAIL,veh_chauffeur.CNI,veh_chauffeur.PERMIS_CONDUIRE,statut.DESCRIPTION,`DATE_NAISSANCE`,statut.STATUT_ID FROM `veh_chauffeur` JOIN statut ON statut.STATUT_ID=veh_chauffeur.STATUT_ID WHERE 1';

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = '';
    if (!empty($order_by)) {
      $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY CHAUFFEUR_ID DESC';
    }

    $search = !empty($_POST['search']['value']) ? (' AND (veh_chauffeur.NOM LIKE "%' . $var_search . '%" OR veh_chauffeur.DATE_NAISSANCE LIKE "%' . $var_search . '%" OR CONCAT(veh_chauffeur.NOM," ",veh_chauffeur.PRENOM) LIKE "%' . $var_search . '%"  OR veh_chauffeur.ADRESSE LIKE "%' . $var_search . '%" OR veh_chauffeur.PRENOM LIKE "%' . $var_search . '%" OR statut.DESCRIPTION LIKE "%' . $var_search . '%" OR veh_chauffeur.PERMIS_CONDUIRE LIKE "%' . $var_search . '%" OR TEL LIKE "%' . $var_search . '%" OR veh_chauffeur.EMAIL LIKE "%' . $var_search . '%" OR veh_chauffeur.CNI LIKE "%' . $var_search . '%" )') :'';

    $critaire = '';
    $order_by="ORDER BY CHAUFFEUR_ID";

    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_chauffeur = $this->Model->datatable($query_secondaire);
    $data = array();
    $u = 1;
    foreach ($fetch_chauffeur as $val)
    {
      $post = array();
      $post[] = $u++;
      $post[] = $val->NOM . ' ' . $val->PRENOM;
      $post[] = $val->TEL.'<br>'.$val->EMAIL;
      $post[] = $val->CNI;
      $post[] = date('d/m/Y', strtotime($val->DATE_NAISSANCE));
      $post[] = $val->ADRESSE;
      $post[] =($val->DESCRIPTION=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Inactif';
      $statut='réactiver';
      if ($val->DESCRIPTION=="Actif") {
       $statut='désactiver';
      }

      $action = "<a class='btn btn-success btn-sm' href='".base_url('ihm/Chauffeurs/edit/').md5($val->CHAUFFEUR_ID)."'><i class='fas fa-edit'></i></a>
            <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->CHAUFFEUR_ID."'>
                <i class='fas fa-trash'></i></button>";

      $action .= "<div class='modal fade' id='exampleModal".$val->CHAUFFEUR_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." le chauffeur ".$val->NOM . ' ' . $val->PRENOM." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('ihm/Chauffeurs/traiter/'. md5($val->CHAUFFEUR_ID)) . "'>Oui</a>
                      </div>
                    </div>
                  </div>
                </div>";
      $post[]=$action;
      $data[] = $post;
    }
    $output = array(
      "draw" => intval($_POST['draw']),
      "recordsTotal" => $this->Model->all_data($query_principal),
      "recordsFiltered" => $this->Model->filtrer($query_filter),
      "data" => $data
    );
    echo json_encode($output);
  }

  //Afficher la view pour ajouter un chauffeurs
  public function add()
  {
    $data['title']='Nouveau chauffeur';
    $this->load->view('Chauffeurs_Add_View',$data);
  }

  //sauvegarder les donnees dans la base de donnees
  public function save()
  {
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $tel=$this->input->post('TEL');
    $email = $this->input->post('EMAIL');
    $cni = $this->input->post('CNI');
    $permis = $this->input->post('PERMIS_CONDUIRE');
    $datenaissance = $this->input->post('DATE_NAISSANCE');
    $adresse = $this->input->post('ADRESSE');

    $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
      'required' => 'Le Prénom est obligatoire'));
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    $this->form_validation->set_rules('CNI', '', 'required',array(
        'required' => 'Le CNI est obligatoire'));
    $this->form_validation->set_rules('PERMIS_CONDUIRE', '', 'required',array(
          'required' => 'Le permis de conduire est obligatoire'));
    $this->form_validation->set_rules('DATE_NAISSANCE', '', 'required',array(
          'required' => 'La date de naissance est obligatoire'));
    $this->form_validation->set_rules('ADRESSE', '', 'required',array(
            'required' => 'L\'adresse est obligatoire'));

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau chauffeur';
    $this->load->view('Chauffeurs_Add_View',$data);

    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $user_id=$this->session->userdata('USER_ID');
    $data_insert = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID' => 1,
      'USER_ID  ' => $user_id,
      'PERMIS_CONDUIRE'=>$permis,
      'DATE_NAISSANCE' => $datenaissance,
      'ADRESSE' => $adresse,
    );

    $table='veh_chauffeur';
    $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    $this->redirection();
    }

  }

    //Afficher les infos A modifier
    public function edit($id)
    {
      $data['title']='Modification d\'un chauffeur';
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `veh_chauffeur` WHERE MD5(`CHAUFFEUR_ID`)="'.$id.'"');
      $this->load->view('Chauffeurs_Update_View',$data);
    }

  //sauvegarder les donnees dans la base de donnees
  public function update()
  {
    //Recuperations des donnees du formulaires
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $tel=$this->input->post('TEL');
    $email = $this->input->post('EMAIL');
    $cni = $this->input->post('CNI');
    $permis = $this->input->post('PERMIS_CONDUIRE');
    $datenaissance = $this->input->post('DATE_NAISSANCE');
    $adresse = $this->input->post('ADRESSE');
    $id = $this->input->post('CHAUFFEUR_ID');
   //Les vlidations des donnees
    $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
      'required' => 'Le Prénom est obligatoire'));
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    $this->form_validation->set_rules('CNI', '', 'required',array(
        'required' => 'Le CNI est obligatoire'));
    $this->form_validation->set_rules('PERMIS_CONDUIRE', '', 'required',array(
          'required' => 'Le permis de conduire est obligatoire'));
    $this->form_validation->set_rules('DATE_NAISSANCE', '', 'required',array(
          'required' => 'La date de naissance est obligatoire'));
    $this->form_validation->set_rules('ADRESSE', '', 'required',array(
            'required' => 'L\'adresse est obligatoire'));

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un chauffeur';
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `veh_chauffeur` WHERE `CHAUFFEUR_ID`="'.$id.'"');
    $this->load->view('Chauffeurs_Update_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for update
    $user_id=$this->session->userdata('USER_ID');
    $data_update = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID ' => 1,
      'USER_ID  ' => $user_id,
      'PERMIS_CONDUIRE'=>$permis,
      'DATE_NAISSANCE' => $datenaissance,
      'ADRESSE' => $adresse,
    );

    $table='veh_chauffeur';
    $criteres=array('CHAUFFEUR_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
    $this->redirection();
    }

  }

    //traiter une location
    public function traiter_location($id)
    {
      $data['datas']=$this->Model->getRequeteOne('SELECT client.NOM,client.PRENOM,client.CLIENT_ID AS CLIENT,vehicule.VEHICULE_ID,vehicule.PLAQUE,location.*,location_details.* FROM `location_details` JOIN location ON location.LOCATION_ID=location_details.LOCATION_ID JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID JOIN client ON client.CLIENT_ID=location.CLIENT_ID WHERE MD5(`LOCATION_DET_ID`)="'.$id.'"');
      $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE CLIENT_ID='.$data['datas']['CLIENT']);
      $data['statut']=$this->Model->getRequete('SELECT * FROM `loc_statut`');
      $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE 1');
      $data['CLIENT_ID']=$data['datas']['CLIENT_ID'];
      $data['VEHICULE_ID']=$data['datas']['VEHICULE_ID'];
      $data['STATUT_LOC_ID']=$data['datas']['STATUT_LOC_ID'];
      $this->load->view('Vehicule_Location_Update_View',$data);
    }
  
    //update location
    public function update_location()
    {
      $locationid=$this->input->post('LOCATION_ID');
      $idvehicule=$this->input->post('VEHICULE_ID');
      $id=$this->input->post('LOCATION_DET_ID');
      $prix=$this->input->post('PRIX');
      $debut = $this->input->post('DEBUT');
      $fin = $this->input->post('FIN');
      $destination = $this->input->post('DESTINATION');
      $avance = $this->input->post('MONTANT_AVANCE');
      $statut = $this->input->post('STATUT_LOC_ID');
      $motif = $this->input->post('MOTIF');
  
      //calcul du montant total
      $date1 = new DateTime($debut);
      $date2 = new DateTime($fin);
      $interval = $date1->diff($date2);
      $numberOfDays = ($interval->days)+1;
      $montanttotal=$numberOfDays*$prix;
  
      //validation des donnees
      $this->form_validation->set_rules('CLIENT_ID', '', 'required',array(
        'required' => 'Le client est obligatoire'));
      $this->form_validation->set_rules('PRIX', '', 'required',array(
      'required' => 'Le prix est obligatoire'));
      $this->form_validation->set_rules('DEBUT', '', 'required',array(
      'required' => 'La date debut est obligatoire'));
      $this->form_validation->set_rules('FIN', '', 'required',array(
      'required' => 'La date fin est obligatoire'));
      $this->form_validation->set_rules('DESTINATION', '', 'required',array(
      'required' => 'La destination est obligatoire'));
    //   $this->form_validation->set_rules('MOTIF', '', 'required',array(
    //     'required' => 'Le motif est obligatoire'));
      if (!$this->form_validation->run()) {
      // La validation a échoué, charger à nouveau le formulaire avec les erreurs
      $data['datas']=$this->Model->getRequeteOne('SELECT client.NOM,client.PRENOM,client.CLIENT_ID AS CLIENT,vehicule.VEHICULE_ID,vehicule.PLAQUE,location.*,location_details.* FROM `location_details` JOIN location ON location.LOCATION_ID=location_details.LOCATION_ID JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID JOIN client ON client.CLIENT_ID=location.CLIENT_ID WHERE `LOCATION_DET_ID`="'.$id.'"');
      $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE CLIENT_ID='.$data['datas']['CLIENT']);
      $data['statut']=$this->Model->getRequete('SELECT * FROM `loc_statut`');
      $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE 1');
      $data['CLIENT_ID']=$data['datas']['CLIENT_ID'];
      $data['VEHICULE_ID']=$data['datas']['VEHICULE_ID'];
      $data['STATUT_LOC_ID']=$data['datas']['STATUT_LOC_ID'];
      $this->load->view('Vehicule_Location_Update_View',$data);
      }
       else {
      // La validation a réussi, traiter les données du formulaire
      //Prepare data for insertion
      $data_updates = array(
        'PRIX'=> $prix,
        'DEBUT'=> $debut,
        'FIN'=> $fin,
        'DESTINATION'=> $destination,
        'STATUT_LOC_ID'=>$statut,
        'VEHICULE_ID'=>$idvehicule,
      );

      $table='location_details';
      $critere=array('LOCATION_DET_ID'=>$id);
      $this->Model->update($table,$critere,$data_updates);
  
      //Mise a jour statut vehicule
      $statut_veh=2;
      if($statut >2)
      {
       $statut_veh=1;
      }
      $data_update=array('STATUT_ID'=>$statut_veh);
      $tables='vehicule';
      $critere=array('VEHICULE_ID'=>$idvehicule);
      $this->Model->update($tables,$critere,$data_update);
  
      //Creation historique
      $data_insert = array(
        'LOCATION_DET_ID'=>$id,
        'STATUT_LOC_ID'=>$statut,
        //'MOTIF'=>$motif,
        'USER_ID'=> $this->session->userdata('USER_ID'),
      );
      $table_histo='location_historique';
      $this->Model->create($table_histo,$data_insert);

      //verification pour mettre a jour toute la demande
      $locations=$this->Model->getRequete('SELECT DEBUT,FIN,PRIX,`LOCATION_ID`,`STATUT_LOC_ID` FROM `location_details` WHERE `LOCATION_ID`='.$locationid);
      $statut2 = true;
      $statut3 = true;
      $statut4 = true;
      $statut5 = true;
      $statut6 = true;
      $montanttotal=0;

      foreach ($locations as $loc)
      {

      //calcul du montant total
      $date1 = new DateTime($loc['DEBUT']);
      $date2 = new DateTime($loc['FIN']);
      $interval = $date1->diff($date2);
      $numberOfDays = ($interval->days)+1;
      $montanttotal+=$numberOfDays*$loc['PRIX'];

      if ($loc['STATUT_LOC_ID']!=2) {
          $statut2 = false;
          break;
        }
        if ($loc['STATUT_LOC_ID']!=3) {
          $statut3 = false;
          break;
        }
        if ($loc['STATUT_LOC_ID']!=4) {
          $statut4 = false;
          break;
        }
        if ($loc['STATUT_LOC_ID']!=5) {
          $statut5 = false;
          break;
        }
        if ($loc['STATUT_LOC_ID']!=6) {
          $statut6 = true;
          break;
        }
      }

        $data_upda = array(
          'STATUT_LOC_ID'=>$statut,
          'MONTANT_TOTAL'=>$montanttotal
        );

      $tabl='location';
      $criteress=array('LOCATION_ID'=>$locationid);
      $this->Model->update($tabl,$criteress,$data_upda);

      //message de succes
      $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès</div>';
      $this->session->set_flashdata($data);
      $this->redirection();
      }
    }


 //Afficher la view des listes de Locations non detaillees
 public function liste()
 {
   $data['title']='Liste des Locations';
   $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE client.STATUT_ID=1');
   $data['CLIENT_ID']=$this->input->post('CLIENT_ID');
   $this->load->view('Locations_Liste_Principale_View',$data);
 }


 ///liste des locations non detailles
   public function Listinglocations($client,$datedebut,$datefin)
   {
     if ($client==0) {
       $critereclient='';
     }
     else
     {
       $critereclient='AND location.CLIENT_ID='.$client;
     }
     if ($datedebut==0) {
       $criterecdebut='';
     }
     else
     {
       $criterecdebut='AND DATE_FORMAT(location.DATE_INSERTION, "%Y-%m-%d")="'.$datedebut.'"';
     }
     if ($datefin==0) {
       $criterefin='';
     }
     else
     {
       $criterefin='AND DATE_FORMAT(location.DATE_INSERTION, "%Y-%m-%d") BETWEEN "'.$datedebut.'" AND "'.$datefin.'"';
     }

     $query_principal = 'SELECT location.STATUT_LOC_ID,location.LOCATION_ID,client.NOM,client.PRENOM,location.MONTANT_TOTAL,location.MONTANT_AVANCE,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,loc_statut.DESCRIPTION,DEVISE,location.DATE_INSERTION FROM `location` JOIN client ON client.CLIENT_ID=location.CLIENT_ID JOIN loc_statut ON loc_statut.STATUT_LOC_ID=location.STATUT_LOC_ID JOIN admin_users ON admin_users.USER_ID=location.USER_ID WHERE 1 '.$critereclient.' '.$criterecdebut.' '.$criterefin;

     $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
     $limit = 'LIMIT 0,10';
     if ($_POST['length'] != -1) {
       $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
     }
 
     $order_by = '';
     if (!empty($order_by)) {
       $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY LOCATION_ID DESC';
     }
 
     $search = !empty($_POST['search']['value']) ? (' AND (PLAQUE  LIKE "%' . $var_search . '%" OR location_details.DESTINATION LIKE "%' . $var_search . '%" OR client.NOM LIKE "%' . $var_search . '%" OR client.PRENOM LIKE "%' . $var_search . '%" OR CONCAT(client.NOM," ",client.PRENOM) LIKE "%' . $var_search . '%" OR location_details.DEBUT LIKE "%' . $var_search . '%" OR CONCAT(admin_users.NOM," ",admin_users.PRENOM) LIKE "%' . $var_search . '%" OR location_details.FIN LIKE "%' . $var_search . '%" OR location.MONTANT_TOTAL LIKE "%' . $var_search . '%" )') :'';
 
     $critaire = '';
     $order_by="ORDER BY LOCATION_ID";
 
     $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
     $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
     $fetch_locations = $this->Model->datatable($query_secondaire);
     $data = array();
     $u = 1;

     foreach ($fetch_locations as $val)
     {
       //RECUPERATION DU DETAIL DE LA LOCATION
       $details=$this->Model->getRequete('SELECT LOCATION_DET_ID,vehicule.PLAQUE,veh_marque.DESCRIPTION MARQUE,veh_modele.DESCRIPTION MODELE,location_details.DEBUT,location_details.PRIX,location_details.FIN,location_details.DESTINATION,loc_statut.DESCRIPTION FROM `location_details` JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID JOIN loc_statut ON loc_statut.STATUT_LOC_ID=location_details.STATUT_LOC_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE `LOCATION_ID`='.$val->LOCATION_ID);
       $listvehicule="<table><tr>
       <th>PLAQUE</th>
       <th>MARQUE</th>
       <th>MODEL</th>
       <th>DESTINATION</th>
       <th>DEBUT</th>
       <th>FIN</th>
       <th>PRIX</th>
       <th>STATUT</th>
       <th>OPTIONS</th></tr>";
       foreach ($details as $veh)
       {
        $listvehicule.="<tr>
            <td>".$veh['PLAQUE']."</td>
            <td>".$veh['MARQUE']."</td>
            <td>".$veh['MODELE']."</td>
            <td>".$veh['DESTINATION']."</td>
            <td>".$veh['DEBUT']."</td>
             <td>".$veh['FIN']."</td>
            <td>".number_format($veh['PRIX'], 0, '', ' ')."</td>
            <td>".$veh['DESCRIPTION']."</td>
            <td><a class='btn btn-success btn-sm' href='".base_url('ihm/Locations/traiter_location/').md5($veh['LOCATION_DET_ID'])."'><i class='fas fa-edit'></i></a></td>
        </tr>";
       }
       $listvehicule.="</table>";

       $statut='Annuler';
       if ($val->STATUT_LOC_ID=="4") {
        $statut='activer';
       }

       $nbr=$this->Model->getRequeteOne('SELECT COUNT(*) NBR FROM `location_details` WHERE `LOCATION_ID`='.$val->LOCATION_ID);
       $post = array();
       $post[] = $u++;
       $post[] = $val->NOM . ' ' . $val->PRENOM;
       $post[] = number_format($val->MONTANT_TOTAL, 0, '', ' ');
       $post[] = number_format($val->MONTANT_AVANCE, 0, '', ' ');
       $post[] = number_format($val->MONTANT_TOTAL-$val->MONTANT_AVANCE, 0, '', ' ');
       $post[] = $val->DEVISE;
       $post[] = $val->USERS;
       $post[] = ($val->STATUT_LOC_ID==4) ? '<span class="badge badge-pill badge-danger">'.$val->DESCRIPTION.'</span>' : '<span class="badge badge-pill badge-success">'.$val->DESCRIPTION.'</span>';
       $post[] = date('d/m/Y', strtotime($val->DATE_INSERTION));
       $post[] ="<button type='button' target='_blank' class='btn btn-success btn-sm' data-toggle='modal' data-target='#exampleModalvehicule".md5($val->LOCATION_ID)."'>
       ".$nbr['NBR']."</button>";
       $post[] = "<button type='button' target='_blank' class='btn btn-success btn-sm' data-toggle='modal' data-target='#exampleModaltraitement".md5($val->LOCATION_ID)."'>
               <i class='fas fa-edit' aria-hidden='true'></i>
               <a class='btn btn-success btn-sm' href='".base_url('ihm/Locations/facturer/').md5($val->LOCATION_ID)."'><i class='fas fa-file'></i></a>&nbsp;<button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->LOCATION_ID."'>
                <i class='fas fa-trash'></i></button>



        <div class='modal fade' id='exampleModal".$val->LOCATION_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." la location de  ".$val->NOM . ' ' . $val->PRENOM." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('ihm/Locations/annuler/'. md5($val->LOCATION_ID)) . "'>Oui</a>
                      </div>
                    </div>
                  </div>
                </div>



        <div class='modal fade' id='exampleModaltraitement".md5($val->LOCATION_ID)."' tabindex='-1' role='dialog' aria-labelledby='exampleModaltraitementLabel' aria-hidden='true'>
          <div class='modal-dialog' role='document'>
                   <div class='modal-content'>
                     <div class='modal-header'>
                       <h5 class='modal-title' id='exampleModaltraitementLabel'>Traitement  pour une location de  ". $val->NOM . ' ' . $val->PRENOM." </h5>
                       <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                         <span aria-hidden='true'>&times;</span>
                       </button>
                     </div>
                     <div class='modal-body'>

               <form action='".base_url('ihm/Locations/traiter/'.$val->LOCATION_ID)."' method='post'>
       
                 <input type='hidden' name='LOCATION_ID' value='".$val->LOCATION_ID."'>

                       <label for='cat'>Statut <span style='color:red'>*</span> </label>
                          <select class='form-control' name='STATUT_LOC_ID' id='STATUT_LOC_ID' required >
                            <option value='2'>En cours</option>
                             <option value='3'>Terminée</option>
                             <option value='4'>Annulée</option>
                             <option value='6'>Payée</option>

                          </select>
                        <br>

      <label for='WEEKEND_INCLUS'>Weekend inclus ? <span style='color:red'>*<span></label>
      <select class='form-control' name='WEEKEND_INCLUS' required >
          <option value='1'>OUI</option>
            <option value='0'>NON</option>
        </select>
      <br>
                 
               <div>
                <label for='num'>Commentaire</label>
               <input class='form-control' type='text' name='COMMENT' >
               </div>
                <br>

                  <input type='submit' class='btn btn-primary' value='Valider' target='_blank'>
                     </div>
                     <div class='modal-footer'>
                       <button type='button' class='btn btn-secondary' data-dismiss='modal'>Quitter</button>
                       
                     </div>
                     </form>
                   </div>
                 </div>
               </div>
           
           
          <div class='modal fade' id='exampleModalfacturation".md5($val->LOCATION_ID)."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
          <div class='modal-dialog' role='document'>
                   <div class='modal-content'>
                     <div class='modal-header'>
                       <h5 class='modal-title' id='exampleModalfacturationLabel'>Facturation  pour une location de  ". $val->NOM . ' ' . $val->PRENOM." </h5>
                       <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                         <span aria-hidden='true'>&times;</span>
                       </button>
                     </div>
                     <div class='modal-body'>

               <form action='".base_url('pdf/Pdf/index')."' method='post'>
       
                 <input type='hidden' id='LOCATION_ID' name='LOCATION_ID' value='".$val->LOCATION_ID."'>
                 

                       <label for='CATEGORIE'>Catégorie <span style='color:red'>*</span> </label>
                          <select class='form-control' name='CATEGORIE' id='CATEGORIE' onchange='getinput()' required>
                          <option value=''>select</option>
                          <option value='0'>Proforma</option>
                          <option value='1'>Facture</option>
                          </select>
                        <br>
                   

                <div>
                <label for='NUMERO'>Numéro <span style='color:red'>*</span></label>
                <input class='form-control' type='text' id='NUMERO' name='NUM' value='' required>
                </div>
                <br>
                 
               <div id='divnumero'>
                <label for='NUM_BON'>Numéro du bon de commande <span style='color:red'>*</span></label>
               <input class='form-control' type='text' id='NUM_BON' name='NUM_BON' value='N/A' required>
               </div>
                <br>

                  <input type='submit' class='btn btn-primary' value='Valider' target='_blank'>
                  </form>
                     </div>
                     <div class='modal-footer'>
                       <button type='button' class='btn btn-secondary' data-dismiss='modal'>Quitter</button>
                       
                     </div>
                     

                   </div>
                 </div>
               </div>

          <div class='modal fade' id='exampleModalvehicule".md5($val->LOCATION_ID)."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
          <div class='modal-dialog' role='document' style='max-width: 85%'>
                   <div class='modal-content' style='max-width: 85%'>
                     <div class='modal-header'>
                       <h5 class='modal-title' id='exampleModalvehiculeLabel'>Détails pour une location de  ". $val->NOM . ' ' . $val->PRENOM." </h5>
                       <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                         <span aria-hidden='true'>&times;</span>
                       </button>
                     </div>
                     <div class='modal-body'>
                    
                     <center>".$listvehicule."</center>

                    <br>

                     </div>
                     <div class='modal-footer'>
                       <button type='button' class='btn btn-secondary' data-dismiss='modal'>Quitter</button>
                       
                     </div>
                     </form>
                   </div>
                 </div>
               </div>";
       $data[] = $post;
     }
     $output = array(
       "draw" => intval($_POST['draw']),
       "recordsTotal" => $this->Model->all_data($query_principal),
       "recordsFiltered" => $this->Model->filtrer($query_filter),
       "data" => $data
     );
     echo json_encode($output);
   }

   public function traiter($id)
   {
    $statut=$this->input->post('STATUT_LOC_ID');
    $comment = $this->input->post('COMMENT');
    $user=$this->session->userdata('USER_ID');
    $WEEKEND_INCLUS=$this->input->post('WEEKEND_INCLUS');

    $data_facturation = array(
      'LOCATION_ID'=>$id,
      'USER_ID'=>$user,
      'COMMENTAIRE'=>$comment,
      'STATUT_LOC_ID'=>$statut,
      'NUM'=>0
    );
    $this->Model->create('location_traitement',$data_facturation);

     $table='location';
     $criteres=array('LOCATION_ID'=>$id);
     $data_update = array(
      'STATUT_LOC_ID'=>$statut,
      'WEEKEND_INCLUS'=>$WEEKEND_INCLUS

     );
     $this->Model->update($table,$criteres,$data_update);
     $datas['msg'] = '<div class="alert alert-success text-center" id="msg">Traitement effectué avec succès </div>';
     $this->session->set_flashdata($datas);
     $this->redirection();
 
   }


   public function annuler($id)
   {
     $data=$this->Model->getRequeteOne('SELECT * FROM `location` WHERE MD5(`LOCATION_ID`)="'.$id.'"');
     $statut='Annulation';
     $statuts=4;
     if ($data['STATUT_LOC_ID']==4) {
      $statut='Réactivation';
      $statuts=2;
     }
     $table='location';
     $criteres=array('LOCATION_ID'=>$data['LOCATION_ID']);
     $data_update = array(
       'STATUT_LOC_ID' => $statuts,
     );
 
     $this->Model->update($table,$criteres,$data_update);
     $datas['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
     $this->session->set_flashdata($datas);
     $this->redirection();
 
   }


  




  }
  ?>
