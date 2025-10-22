<?php
/** ALEXIS BADIA
*Titre: GESTION DES VEHICULES
*Numero de téléphone: (+257) 79 839 653
*Email: barekensabealexiss@gmail.com
*Le 17 Sept 2024*/
class Vehicules extends CI_Controller
{
  function __construct()
  {
  // code...
  parent::__construct();
  }
//Fonction pour la redirection
public function redirection()
{
redirect(base_url('ihm/Vehicules'));
}

//FONCTION POUR UPLOADER UN FICHIER
public function upload_file($input_name=array(),$path=null)
  {
    $repPhotoo =FCPATH.'/'.$path;
    $ids=uniqid();
    $filename = $_FILES[$input_name]['name'];
    $config['upload_path'] ='./'.$path;
    $config['allowed_types'] = '*';
    $test = explode('.', $filename);
    $ext = end($test);
    $name = $ids.'_doc.' . $ext;
    $config['file_name'] =$name;
    if(!is_dir($repPhotoo)) //create the folder if it does not already exists
    {
      mkdir($repPhotoo,0777,true);
    }
    $this->upload->initialize($config);
    $this->upload->do_upload($input_name);
    $image_name_main=$config['file_name'];
    $this->upload->data();
    return $image_name_main;
  }
  //Afficher la view des listes de Vehicules
  public function index()
  {
    $data['title']='Liste des Vehicules';
    $this->load->view('Vehicules_Liste_View',$data);
  }
///liste des vehicules
  public function Listing()
  {
    $query_principal = 'SELECT vehicule.VEHICULE_ID,veh_modele.DESCRIPTION MODELE,veh_marque.DESCRIPTION MARQUE,vehicule.PLAQUE,vehicule.PRIX_JOURNALIER,`CARTE_ROSE`,`PHOTO`,veh_statut.DESCRIPTION STATUT FROM `vehicule` JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_statut ON veh_statut.STATUT_ID=vehicule.STATUT_ID WHERE 1';

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = ' LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = '';
    if (!empty($order_by)) {
      $order_by .= isset($_POST['order']) ? 'ORDER BY' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY vehicule.VEHICULE_ID DESC';
    }
    $search = !empty($_POST['search']['value']) ? (' AND (veh_modele.DESCRIPTION LIKE "%' . $var_search . '%" OR veh_marque.DESCRIPTION LIKE "%' . $var_search . '%" OR CONCAT(veh_marque.DESCRIPTION," ",veh_modele.DESCRIPTION) LIKE "%' . $var_search . '%" OR veh_statut.DESCRIPTION LIKE "%' . $var_search . '%"  OR vehicule.PLAQUE LIKE "%' . $var_search . '%" OR vehicule.PRIX_JOURNALIER LIKE "%' . $var_search . '%" )') :'';
    $critaire = '';
    $order_by="ORDER BY VEHICULE_ID";
    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_chauffeur = $this->Model->datatable($query_secondaire);
    $data = array();
    $u = 1;
    foreach ($fetch_chauffeur as $val)
    {
      $chauffeur=$this->Model->getRequeteOne('SELECT CONCAT(veh_chauffeur.NOM," ",veh_chauffeur.PRENOM) CHAUFFEUR FROM `vehicule_chauffeur` JOIN veh_chauffeur ON veh_chauffeur.CHAUFFEUR_ID=vehicule_chauffeur.CHAUFFEUR_ID  WHERE vehicule_chauffeur.STATUT_ID=1 AND vehicule_chauffeur.VEHICULE_ID='.$val->VEHICULE_ID);
      $post = array();
      $post[] = $u++;
      $post[] = $val->MARQUE . ' - ' . $val->MODELE;
      $post[] = $val->PLAQUE;
      $post[] = number_format($val->PRIX_JOURNALIER, 0, '', ' ');
      $post[] = (!empty($chauffeur['CHAUFFEUR'])) ? $chauffeur['CHAUFFEUR'] : "NA" ;

      $post[] = "<button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#image".$val->VEHICULE_ID."'>
                <i class='fas fa-car-side'></i></button>";
      $post[] =($val->STATUT=="Disponible")?'<i class="fas fa-check-circle" style="color:green;"></i> Disponible':'<i class="fas fa-times-circle" style="color:red;"></i> Indisponible';
      $statut='réactiver';
      if ($val->STATUT=="Disponible") {
       $statut='désactiver';
      }

      $action = "<a class='btn btn-success btn-sm' href='".base_url('ihm/Vehicules/edit/').md5($val->VEHICULE_ID)."'><i class='fas fa-edit'></i></a>
     <a class='btn btn-info btn-sm' href='".base_url('ihm/Vehicules/affecter/').md5($val->VEHICULE_ID)."'><i class='fa fa-wheelchair'></i></a>&nbsp;";
     $action .="<a class='btn btn-info btn-sm' href='".base_url('ihm/Vehicules/detail/').md5($val->VEHICULE_ID)."'><i class='fa fa-info-circle'></i></a>
     <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->VEHICULE_ID."'>
                <i class='fas fa-trash'></i></button>";

      $action .= "<div class='modal fade' id='exampleModal".$val->VEHICULE_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." le chauffeur ".$val->MODELE . ' ' . $val->MARQUE." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('ihm/Vehicules/traiter/'. md5($val->VEHICULE_ID)) . "'>Oui</a>
                      </div>
                    </div>
                  </div>
                </div>";

                $action .= "<div class='modal fade' id='image".$val->VEHICULE_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
                <div class='modal-dialog' role='document'>
                         <div class='modal-content'>
                           <div class='modal-header'>
                             <h5 class='modal-title' id='exampleModalLabel'>La photo de  ".$val->MODELE . ' ' . $val->MARQUE." </h5>
                             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                               <span aria-hidden='true'>&times;</span>
                             </button>
                           </div>
                           <div class='modal-body'>
                           <img src='".base_url('uploads/doc_vehicule/').$val->PHOTO."' width=100% height=80%>
                           </div>
                           <div class='modal-footer'>
                             <button type='button' class='btn btn-secondary' data-dismiss='modal'>Fermer</button>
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
    $data['title']='Nouveau Vehicule';
    $data['marque']=$this->Model->getRequete('SELECT * FROM `veh_marque`');
    $data['modele']=$this->Model->getRequete('SELECT * FROM `veh_modele`');
    $data['consommation']=$this->Model->getRequete('SELECT * FROM `veh_consommation`');
    $data['MARQUE_ID']=0;
    $data['MODELE_ID']=0;
    $data['CONSOMMATION_ID']=0;
    $this->load->view('Vehicules_Add_View',$data);
  }

  //sauvegarder les donnees dans la base de donnees
  public function save()
  {
    $plaque=$this->input->post('PLAQUE');
    $marque = $this->input->post('MARQUE_ID');
    $prix=$this->input->post('PRIX_JOURNALIER');
    $model = $this->input->post('MODELE_ID');
    $consommation = $this->input->post('CONSOMMATION_ID');
    //validation des donnees
    $this->form_validation->set_rules('PLAQUE', '', 'required|is_unique[vehicule.PLAQUE]',array(
      'required' => 'Le numéro de plaque est obligatoire','is_unique'=>'Le numéro de plaque existe déjà'));
    $this->form_validation->set_rules('PRIX_JOURNALIER', '', 'required',array(
    'required' => 'Le prix journalier est obligatoire'));
    $this->form_validation->set_rules('MARQUE_ID', '', 'required',array(
    'required' => 'La marque est obligatoire'));
    $this->form_validation->set_rules('MODELE_ID', '', 'required',array(
    'required' => 'Le model est obligatoire'));
    $this->form_validation->set_rules('CONSOMMATION_ID', '', 'required',array(
    'required' => 'Le type de consommation est obligatoire'));
    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau Vehicule';
    $data['marque']=$this->Model->getRequete('SELECT * FROM `veh_marque`');
    $data['modele']=$this->Model->getRequete('SELECT * FROM `veh_modele`');
    $data['consommation']=$this->Model->getRequete('SELECT * FROM `veh_consommation`');
    $data['MARQUE_ID']=$this->input->post('MARQUE_ID');
    $data['MODELE_ID']=$this->input->post('MODELE_ID');
    $data['CONSOMMATION_ID']=$this->input->post('CONSOMMATION_ID');
    $this->load->view('Vehicules_Add_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $user_id=$this->session->userdata('USER_ID');
    $path='uploads/doc_vehicule';
    $data_insert = array(
      'PLAQUE'=>$plaque,
      'MARQUE_ID' => $marque,
      'MODELE_ID' => $model,
      'CONSOMMATION_ID' => $consommation,
      'PRIX_JOURNALIER' => $prix,
      'STATUT_ID' => 1,
      'USER_ID' => $user_id,
      'PHOTO'=>$this->upload_file('PHOTO',$path),
      'CARTE_ROSE'=>$this->upload_file('CARTE_ROSE',$path),
      'CONTTROLE_TECHNIQUE'=>$this->upload_file('CONTTROLE_TECHNIQUE',$path),
      'ASSURANCE'=>$this->upload_file('ASSURANCE',$path),
      'REDOVANCE_ROUTIERE'=>$this->upload_file('REDOVANCE_ROUTIERE',$path)
    );
    $table='vehicule';
    $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès </div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    $this->redirection();
    }
  }

  //Afficher les infos A modifier
  public function edit($id)
    {
      $data['title']='Modification d\'un Vehicule';
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM vehicule WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
      $data['marque']=$this->Model->getRequete('SELECT * FROM `veh_marque` WHERE 1');
      $data['modele']=$this->Model->getRequete('SELECT * FROM `veh_modele` WHERE 1');
      $data['consommation']=$this->Model->getRequete('SELECT * FROM `veh_consommation` WHERE 1');
      $data['MARQUE_ID']=$data['datas']['MARQUE_ID'];
      $data['MODELE_ID']=$data['datas']['MODELE_ID'];
      $data['CONSOMMATION_ID']=$data['datas']['CONSOMMATION_ID'];
      $this->load->view('Vehicule_Update_View',$data);
    }

  //sauvegarder les donnees dans la base de donnees
  public function update()
  {
    //Recuperations des donnees du formulaires
    $plaque=$this->input->post('PLAQUE');
    $marque = $this->input->post('MARQUE_ID');
    $prix=$this->input->post('PRIX_JOURNALIER');
    $model = $this->input->post('MODELE_ID');
    $consommation = $this->input->post('CONSOMMATION_ID');

    //validation des donnees
    $this->form_validation->set_rules('PLAQUE', '', 'required',array(
      'required' => 'Le numéro de plaque est obligatoire'));
    $this->form_validation->set_rules('PRIX_JOURNALIER', '', 'required',array(
    'required' => 'Le prix journalier est obligatoire'));
    $this->form_validation->set_rules('MARQUE_ID', '', 'required',array(
    'required' => 'La marque est obligatoire'));
    $this->form_validation->set_rules('MODELE_ID', '', 'required',array(
    'required' => 'Le model est obligatoire'));
    $this->form_validation->set_rules('CONSOMMATION_ID', '', 'required',array(
    'required' => 'Le type de consommation est obligatoire'));
    $id=$this->input->post('VEHICULE_ID');

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un Vehicule';
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM vehicule WHERE `VEHICULE_ID`="'.$id.'"');
    $data['marque']=$this->Model->getRequete('SELECT * FROM `veh_marque` WHERE 1');
    $data['modele']=$this->Model->getRequete('SELECT * FROM `veh_modele` WHERE 1');
    $data['consommation']=$this->Model->getRequete('SELECT * FROM `veh_consommation` WHERE 1');
    $data['MARQUE_ID']=$data['datas']['MARQUE_ID'];
    $data['MODELE_ID']=$data['datas']['MODELE_ID'];
    $data['CONSOMMATION_ID']=$data['datas']['CONSOMMATION_ID'];
    $this->load->view('Chauffeurs_Update_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for update

    $datas=$this->Model->getRequeteOne('SELECT * FROM `vehicule` WHERE `VEHICULE_ID`="'.$id.'"');
    $path='uploads/doc_vehicule';
    if (isset($_FILES['PHOTO']) && $_FILES['PHOTO']['error'] === UPLOAD_ERR_OK){
     $photos=$this->upload_file('PHOTO',$path);
    }else{
      $photos=$datas['PHOTO'];
    }

    if (isset($_FILES['CARTE_ROSE']) && $_FILES['CARTE_ROSE']['error'] === UPLOAD_ERR_OK)
    {
     $cartes=$this->upload_file('CARTE_ROSE',$path);
    }
    else{
      $cartes=$datas['CARTE_ROSE'];
    }

    if (isset($_FILES['CONTTROLE_TECHNIQUE']) && $_FILES['CONTTROLE_TECHNIQUE']['error'] === UPLOAD_ERR_OK)
    {
     $controles=$this->upload_file('CONTTROLE_TECHNIQUE',$path);
    }
    else{
      $controles=$datas['CONTTROLE_TECHNIQUE'];
    }

    if (isset($_FILES['ASSURANCE']) && $_FILES['ASSURANCE']['error'] === UPLOAD_ERR_OK)
    {
     $assurance=$this->upload_file('ASSURANCE',$path);
    }
    else{
      $assurance=$datas['ASSURANCE'];
    }

    if (isset($_FILES['REDOVANCE_ROUTIERE']) && $_FILES['REDOVANCE_ROUTIERE']['error'] === UPLOAD_ERR_OK)
    {
     $redevance=$this->upload_file('REDOVANCE_ROUTIERE',$path);
    }
    else{
      $redevance=$datas['REDOVANCE_ROUTIERE'];
    }
    $user_id=$this->session->userdata('USER_ID');
    $data_update = array(
      'PLAQUE'=>$plaque,
      'MARQUE_ID' => $marque,
      'MODELE_ID' => $model,
      'CONSOMMATION_ID' => $consommation,
      'PRIX_JOURNALIER' => $prix,
      'STATUT_ID' => 1,
      'USER_ID  ' => $user_id,
      'PHOTO'=>$photos,
      'CARTE_ROSE'=>$cartes,
      'CONTTROLE_TECHNIQUE'=>$controles,
      'ASSURANCE'=>$assurance,
      'REDOVANCE_ROUTIERE'=>$redevance
    );
    $table='vehicule';
    $criteres=array('VEHICULE_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
    $this->redirection();
    }
  }

  //fonction desactiver/reactiver un vehicule
  public function traiter($id)
  {
    $data=$this->Model->getRequeteOne('SELECT * FROM `vehicule` WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
    $statut='Réactivation';
    $statuts=1;
    if ($data['STATUT_ID']==1) {
     $statut='Désactivation';
     $statuts=2;
    }
    $table='vehicule';
    $criteres=array('VEHICULE_ID'=>$data['VEHICULE_ID']);
    $data_update = array(
      'STATUT_ID' => $statuts,
    );
    $this->Model->update($table,$criteres,$data_update);
    $datas['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
    $this->session->set_flashdata($datas);
    $this->redirection();
  }

    //Afficher les infos A pour affectation chauffeur
    public function affecter($id)
    {
      $data['title']='Affectation d\'un chauffeur sur une voiture';
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `vehicule` WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
      $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
      $data['CHAUFFEUR_ID']=0;
      $this->load->view('Vehicule_Chauffeur_View',$data);
    }

  //sauvegarder les donnees dans la base de donnees
  public function affectation()
  {
    $vehiculeid=$this->input->post('VEHICULE_ID');
    $chauffeurid = $this->input->post('CHAUFFEUR_ID');
    $dates=$this->input->post('DATE_ACTION');

    //validation des donnees
    $this->form_validation->set_rules('CHAUFFEUR_ID', '', 'required',array(
      'required' => 'Le chauffeur est obligatoire'));
    $this->form_validation->set_rules('DATE_ACTION', '', 'required',array(
    'required' => 'La date est obligatoire'));
    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Affectation d\'un chauffeur sur une voiture';
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `vehicule` WHERE `VEHICULE_ID`="'.$vehiculeid.'"');
    $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
    $data['CHAUFFEUR_ID']=$chauffeurid;
    $this->load->view('Vehicule_Chauffeur_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
$affectationactif=$this->Model->getRequeteOne('SELECT VEH_CHAUFFEUR_ID  FROM `vehicule_chauffeur` WHERE vehicule_chauffeur.STATUT_ID=1 AND vehicule_chauffeur.VEHICULE_ID='.$vehiculeid);
if ($affectationactif) {
   $data_updates=array('STATUT_ID'=>2,'DATE_FIN'=>date('Y-m-d'));
    $tables='vehicule_chauffeur';
    $critere=array('VEH_CHAUFFEUR_ID'=>$affectationactif['VEH_CHAUFFEUR_ID']);
    $this->Model->update($tables,$critere,$data_updates);
  }
    //Prepare data for insertion
    $user_id=$this->session->userdata('USER_ID');
    $data_insert = array(
      'VEHICULE_ID'=>$vehiculeid,
      'CHAUFFEUR_ID' => $chauffeurid,
      'DATE_ACTION' => $dates,
      'STATUT_ID' => 1,
      'USER_ID  ' => $user_id
    );
    $table='vehicule_chauffeur';
    $data['msg'] ='<div class="alert alert-success text-center" id="msg">Affectation faite avec succès</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    $this->redirection();
    }
  }

  //fonction de detail
  public function detail($id)
  {
    $data['datas']=$this->Model->getRequeteOne('SELECT vehicule.VEHICULE_ID,CONCAT(veh_marque.DESCRIPTION," - ",veh_modele.DESCRIPTION) VEHICULE,`PLAQUE`,`CARTE_ROSE`,`CONTTROLE_TECHNIQUE`,`ASSURANCE`,`REDOVANCE_ROUTIERE`,`PHOTO` FROM `vehicule` JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
    $data['dataslocations']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`PRIX`) MONTANT FROM `location_details` WHERE `STATUT_LOC_ID`=3 AND  MD5(`VEHICULE_ID`)="'.$id.'"');
    $data['dataslocencours']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`PRIX`) MONTANT FROM `location_details` WHERE `STATUT_LOC_ID`=2 AND  MD5(`VEHICULE_ID`)="'.$id.'"');
    $data['datasclients']=$this->Model->getRequeteOne('SELECT COUNT(DISTINCT `CLIENT_ID`) NBR_CLIENT FROM `location` JOIN location_details ON location_details.LOCATION_ID=location.LOCATION_ID  WHERE  MD5(`VEHICULE_ID`)="'.$id.'"');
    $data['entretiens']=$this->Model->getRequeteOne('SELECT COUNT(*) NBR,SUM(`PRIX`) MONTANT FROM `veh_entretien` WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
    $this->load->view('Vehicules_Details_View',$data);
  }

  //fonction pour afficher la view de location
  public function location($id)
  {
    $data['datas']=$this->Model->getRequeteOne('SELECT PRIX_JOURNALIER,vehicule.VEHICULE_ID,CONCAT(veh_marque.DESCRIPTION," - ",veh_modele.DESCRIPTION) VEHICULE,`PLAQUE`,`CARTE_ROSE`,`CONTTROLE_TECHNIQUE`,`ASSURANCE`,`REDOVANCE_ROUTIERE`,`PHOTO` FROM `vehicule` JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID WHERE MD5(`VEHICULE_ID`)="'.$id.'"');
    $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM `client` WHERE client.STATUT_ID=1');
    $data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE `STATUT_ID`=1');
    $this->load->view('Vehicule_Location_Add_View',$data);
  }

//fonction pour traiter les locations
  public function louer()
  {
    $idvehicule=$this->input->post('VEHICULE_ID');
    $client= $this->input->post('CLIENT_ID');
    $prix=$this->input->post('PRIX');
    $debut = $this->input->post('DEBUT');
    $fin = $this->input->post('FIN');
    $destination = $this->input->post('DESTINATION');
    $avance = $this->input->post('MONTANT_AVANCE');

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
    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['datas']=$this->Model->getRequeteOne('SELECT PRIX_JOURNALIER,vehicule.VEHICULE_ID,CONCAT(veh_marque.DESCRIPTION," - ",veh_modele.DESCRIPTION) VEHICULE,`PLAQUE`,`CARTE_ROSE`,`CONTTROLE_TECHNIQUE`,`ASSURANCE`,`REDOVANCE_ROUTIERE`,`PHOTO` FROM `vehicule` JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID WHERE `VEHICULE_ID`="'.$idvehicule.'"');
    $data['client']=$this->Model->getRequete('SELECT `CLIENT_ID`,`NOM`,`PRENOM` FROM client WHERE 1');
    $data['CLIENT_ID']=$this->input->post('CLIENT_ID');
    $this->load->view('Vehicule_Location_Add_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $user_id=$this->session->userdata('USER_ID');
    $data_insert = array(
      'CLIENT_ID'=>$client,
      'PRIX'=> $prix,
      'DEBUT'=> $debut,
      'FIN'=> $fin,
      'DESTINATION'=> $destination,
      'STATUT_LOC_ID'=> 2,
      'USER_ID'=> $user_id,
      'VEHICULE_ID'=>$idvehicule,
      'MONTANT_AVANCE'=>$avance,
      'MONTANT_TOTAL'=>$montanttotal,
    );

    $table='location';
    $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);

    //Mise a jour statut vehicule
    $data_updates=array('STATUT_ID'=>2);
    $tables='vehicule';
    $critere=array('VEHICULE_ID'=>$idvehicule);
    $this->Model->update($tables,$critere,$data_updates);
    $this->redirection();
    }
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
 
      $query_principal = 'SELECT location.`LOCATION_ID`,client.NOM,client.PRENOM,location_details.DEBUT,location_details.FIN,location_details.DESTINATION,location.MONTANT_TOTAL,loc_statut.DESCRIPTION,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,location.`DATE_INSERTION`,vehicule.PLAQUE FROM `location_details` JOIN location ON location.LOCATION_ID=location_details.LOCATION_ID JOIN client ON client.CLIENT_ID=location.CLIENT_ID JOIN loc_statut ON loc_statut.STATUT_LOC_ID=location.STATUT_LOC_ID JOIN admin_users ON admin_users.USER_ID=location.USER_ID JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID WHERE 1 '.$criterevehicul.' '.$criterevehiculs.' '.$critereclient.' '.$criterecdebut.' '.$criterefin;

      $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
      $limit = 'LIMIT 0,10';
      if ($_POST['length'] != -1) {
        $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
      }
  
      $order_by = '';
      if (!empty($order_by)) {
        $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY LOCATION_ID DESC';
      }
  
      $search = !empty($_POST['search']['value']) ? (' AND (PLAQUE  LIKE "%' . $var_search . '%" OR location_details.DESTINATION LIKE "%' . $var_search . '%" OR client.NOM LIKE "%' . $var_search . '%" OR client.PRENOM LIKE "%' . $var_search . '%" OR CONCAT(client.NOM," ",client.PRENOM) LIKE "%' . $var_search . '%" OR location_details.DEBUT LIKE "%' . $var_search . '%" OR CONCAT(admin_users.NOM," ",admin_users.PRENOM) LIKE "%' . $var_search . '%" OR location_details.FIN LIKE "%' . $var_search . '%" OR location_details.MONTANT_TOTAL LIKE "%' . $var_search . '%" )') :'';
  
      $critaire = '';
      $order_by="ORDER BY LOCATION_ID";
  
      $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
      $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
      $fetch_locations = $this->Model->datatable($query_secondaire);
      $data = array();
      $u = 1;
      foreach ($fetch_locations as $val)
      {
        $post = array();
        $post[] = $u++;
        $post[] = $val->PLAQUE;
        $post[] = $val->NOM . ' ' . $val->PRENOM;
        $post[] = $val->DESTINATION;
        $post[] = date('d/m/Y', strtotime($val->DEBUT)). ' - ' . date('d/m/Y', strtotime($val->FIN));
        $post[] =number_format($val->MONTANT_TOTAL, 0, '', ' ');
        $post[] = $val->USERS;
        $post[] =($val->DESCRIPTION=="Terminée")?'<i class="fas fa-check-circle" style="color:green;"></i> Terminée':'<i class="fas fa-times-circle" style="color:red;"></i>'.$val->DESCRIPTION;
        $post[] = "<a class='btn btn-success btn-sm' href='".base_url('ihm/Vehicules/traiter_location/').md5($val->LOCATION_ID)."'><i class='fas fa-edit'></i></a>&nbsp;<a class='btn btn-success btn-sm' href='".base_url('pdf/Pdf/index/').md5($val->LOCATION_ID)."' target='_blank'><i class='fas fa-file'></i></a>";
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


      ///liste des entretiens
      public function Listing_entretien($id)
      {
        $criteres='veh_entretien.`VEHICULE_ID`='.$id;
        if ($id==0) {
        $criteres='1';
        }
        
        $query_principal = 'SELECT PLAQUE,`ENTRETIEN_ID`,veh_type_entretien.DESCRIPTION,PRIX,`DATE_ACTION`,`UPLOAD_FACTURE`,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,veh_entretien.`DATE_INSERTION` FROM `veh_entretien` JOIN veh_type_entretien ON veh_type_entretien.TYPE_ENTRETIEN_ID=veh_entretien.TYPE_ENTRETIEN_ID JOIN admin_users ON admin_users.USER_ID=veh_entretien.USER_ID JOIN vehicule ON vehicule.VEHICULE_ID=veh_entretien.VEHICULE_ID WHERE '.$criteres;
    
        $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
        $limit = 'LIMIT 0,10';
        if ($_POST['length'] != -1) {
          $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
        }
    
        $order_by = '';
        if (!empty($order_by)) {
          $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY ENTRETIEN_ID DESC';
        }
    
        $search = !empty($_POST['search']['value']) ? (' AND (PLAQUE LIKE "%' . $var_search . '%" OR veh_type_entretien.DESCRIPTION LIKE "%' . $var_search . '%" OR PRIX LIKE "%' . $var_search . '%" OR CONCAT(admin_users.NOM," ",admin_users.PRENOM) LIKE "%' . $var_search . '%" OR DATE_ACTION LIKE "%' . $var_search . '%"  OR veh_entretien.DATE_INSERTION LIKE "%' . $var_search . '%" )') :'';
    
        $critaire = '';
        $order_by="ORDER BY ENTRETIEN_ID";
    
        $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
        $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
        $fetch_entretien = $this->Model->datatable($query_secondaire);
        $data = array();
        $u = 1;
        foreach ($fetch_entretien as $val)
        {
          $post = array();
          $post[] = $u++;
          $post[] = $val->PLAQUE;
          $post[] = $val->DESCRIPTION;
          $post[] =number_format($val->PRIX, 0, '', ' ');
          $post[] = date('d/m/Y', strtotime($val->DATE_ACTION));
          $post[] = "<button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#image".$val->ENTRETIEN_ID."'>
                <i class='fa fa-credit-card'></i></button>
                
                <div class='modal fade' id='image".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
                <div class='modal-dialog' role='document'>
                         <div class='modal-content'>
                           <div class='modal-header'>
                             <h5 class='modal-title' id='exampleModalLabel'>La photo de  ".$val->PLAQUE . ' ' . $val->DESCRIPTION." </h5>
                             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                               <span aria-hidden='true'>&times;</span>
                             </button>
                           </div>
                           <div class='modal-body'>
                           <img src='".base_url('uploads/doc_vehicule/').$val->UPLOAD_FACTURE."' width=100% height=80%>
                           </div>
                           <div class='modal-footer'>
                             <button type='button' class='btn btn-secondary' data-dismiss='modal'>Fermer</button>
                           </div>
                         </div>
                       </div>
                     </div>";
          $post[] = $val->USERS;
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
          public function Listing_drivers($id)
          {
            $criteres='vehicule_chauffeur.`VEHICULE_ID`='.$id;
            if ($id==0) {
            $criteres='1';
            }
            $query_principal = 'SELECT vehicule.PLAQUE,`VEH_CHAUFFEUR_ID`,veh_chauffeur.NOM,veh_chauffeur.PRENOM,veh_chauffeur.TEL,veh_chauffeur.ADRESSE,vehicule_chauffeur.DATE_ACTION,DATE_FIN,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,vehicule_chauffeur.DATE_INSERTION,statut.DESCRIPTION FROM `vehicule_chauffeur` JOIN veh_chauffeur ON veh_chauffeur.CHAUFFEUR_ID=vehicule_chauffeur.CHAUFFEUR_ID JOIN statut ON statut.STATUT_ID=vehicule_chauffeur.STATUT_ID JOIN admin_users ON admin_users.USER_ID=vehicule_chauffeur.USER_ID JOIN vehicule ON vehicule.VEHICULE_ID=vehicule_chauffeur.VEHICULE_ID WHERE '.$criteres;
        
            $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
            $limit = 'LIMIT 0,10';
            if ($_POST['length'] != -1) {
              $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
            }
        
            $order_by = '';
            if (!empty($order_by)) {
              $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY VEH_CHAUFFEUR_ID DESC';
            }
        
            $search = !empty($_POST['search']['value']) ? (' AND (PLAQUE LIKE "%' . $var_search . '%" OR veh_chauffeur.ADRESSE LIKE "%' . $var_search . '%" OR veh_chauffeur.TEL LIKE "%' . $var_search . '%" OR veh_chauffeur.NOM LIKE "%' . $var_search . '%" OR veh_chauffeur.PRENOM LIKE "%' . $var_search . '%" OR CONCAT(veh_chauffeur.NOM," ",veh_chauffeur.PRENOM) LIKE "%' . $var_search . '%" OR DATE_ACTION LIKE "%' . $var_search . '%"  OR DATE_FIN LIKE "%' . $var_search . '%" OR CONCAT(admin_users.NOM," ",admin_users.PRENOM) LIKE "%' . $var_search . '%" )') :'';
        
            $critaire = '';
            $order_by="ORDER BY VEH_CHAUFFEUR_ID";
        
            $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
            $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
            $fetch_chauf = $this->Model->datatable($query_secondaire);
            $data = array();
            $u = 1;
            foreach ($fetch_chauf as $val)
            {
              $post = array();
              $post[] = $u++;
              $post[] = $val->NOM.' '.$val->PRENOM;
              $post[] = $val->PLAQUE;
              $post[] = $val->TEL;
              $post[] = $val->ADRESSE;
              $post[] = date('d/m/Y', strtotime($val->DATE_ACTION));
              $post[] = date('d/m/Y', strtotime($val->DATE_FIN));
              $post[] = $val->USERS;
              $post[] =($val->DESCRIPTION=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Inactif';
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



  }
  ?>
