<?php
class Entretien extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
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

public function index()
{
//$this->calcul_jour_restant();
$data['title']='Listes d\'entretien des véhicules';
$data['depenses']=$this->Model->getRequete('SELECT * FROM `veh_type_entretien`');
$data['vehicule']=$this->Model->getRequete('SELECT `VEHICULE_ID`,`PLAQUE` FROM `vehicule` WHERE 1');
$data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur`');
$data['CHAUFFEUR_ID']=$this->input->post('CHAUFFEUR_ID');
$data['TYPE_ENTRETIEN_ID']=$this->input->post('TYPE_ENTRETIEN_ID');
$data['VEHICULE_ID']=$this->input->post('VEHICULE_ID');
$this->load->view('Entretien_Liste_View',$data);
}

//LISTE DES DEPENSES DES VEHICULES
public function listing($vehicule,$client,$datedebut,$datefin){


  if ($vehicule==0) {
    $criterevehiculs='';
  }
  else
  {
    $criterevehiculs='AND veh_entretien.VEHICULE_ID='.$vehicule;
  }
  if ($client==0) {
    $critereclient='';
  }
  else
  {
    $critereclient='AND veh_entretien.TYPE_ENTRETIEN_ID ='.$client;
  }
  if ($datedebut==0) {
    $criterecdebut='';
  }
  else
  {
    $criterecdebut='AND veh_entretien.DATE_ACTION="'.$datedebut.'"';
  }

  $criterefin='';
  if ($datefin!=0 && $datedebut !=0) {
    $criterefin='AND veh_entretien.DATE_ACTION BETWEEN "'.$datedebut.'" AND "'.$datefin.'"';
    $criterecdebut='';
  }

$query_principal = 'SELECT statut.DESCRIPTION AS STATUT,ECHEANCE,KILOMETRAGE_RETOUR,PLAQUE,veh_entretien.ENTRETIEN_ID,veh_marque.DESCRIPTION AS MARQUE,veh_modele.DESCRIPTION AS MODELE,veh_type_entretien.DESCRIPTION,veh_entretien.PRIX,veh_entretien.DATE_ACTION,veh_entretien.UPLOAD_FACTURE,veh_entretien.DATE_INSERTION,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS,DATEDIFF(`ECHEANCE`, CURRENT_DATE) AS nombre_de_jours FROM `veh_entretien` JOIN vehicule ON vehicule.VEHICULE_ID=veh_entretien.VEHICULE_ID JOIN admin_users ON admin_users.USER_ID=veh_entretien.USER_ID JOIN statut ON statut.STATUT_ID=veh_entretien.STATUT_ID JOIN veh_type_entretien ON veh_type_entretien.TYPE_ENTRETIEN_ID=veh_entretien.TYPE_ENTRETIEN_ID JOIN veh_marque on veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele on veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE 1 '.$criterevehiculs.' '.$critereclient.' '.$criterecdebut.' '.$criterefin;

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = '';
    if (!empty($order_by)) {
      $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY ENTRETIEN_ID ASC';
    }

    $search = !empty($_POST['search']['value']) ? (' AND (statut.DESCRIPTION LIKE "%' . $var_search . '%" OR veh_modele.DESCRIPTION LIKE "%' . $var_search . '%" OR vehicule.PLAQUE LIKE "%' . $var_search . '%" OR veh_marque.DESCRIPTION LIKE "%' . $var_search . '%" OR veh_entretien.PRIX LIKE "%' . $var_search . '%" OR veh_type_entretien.DESCRIPTION LIKE "%' . $var_search . '%" OR admin_users.NOM LIKE "%' . $var_search . '%" OR veh_entretien.DATE_ACTION LIKE "%' . $var_search . '%" )') :'';

    $critaire = '';
    $order_by="ORDER BY ENTRETIEN_ID";

    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_entretien = $this->Model->datatable($query_secondaire);

    $data = array();
    $u = 1;
    $montant_total=0;
    foreach ($fetch_entretien as $val)
    {

      $statut='réactiver';
      if ($val->STATUT=="Actif") {
       $statut='Annuler';
      }

    $echeance='';
    $kil='';
    if ($val->ECHEANCE!='0000-00-00') {
    $echeance='=> '.date('d/m/Y', strtotime($val->ECHEANCE)).' '.$val->nombre_de_jours.' Jrs';
    }
    if ($val->KILOMETRAGE_RETOUR>0) {
      $kil='=> '.number_format($val->KILOMETRAGE_RETOUR, 0, '', ' ').' Km';
      }
      $montant_total+=$val->PRIX;
      $post = array();
      $post[] = $u++;
      $post[] = $val->MARQUE.'&nbsp;'.$val->MODELE.'&nbsp;-&nbsp;'.$val->PLAQUE;
      $post[] = $val->DESCRIPTION.'&nbsp;'.$echeance.'&nbsp;'.$kil;
      $post[] = $val->PRIX;
      $post[] = date('d/m/Y', strtotime($val->DATE_ACTION));
      $post[] = $val->USERS;
      $post[] = date('d/m/Y H:m:i', strtotime($val->DATE_INSERTION));
      $post[] =($val->STATUT=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Annulée';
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
      $action ="<a class='btn btn-success btn-sm'  href='".base_url('entretien/Entretien/edit/').md5($val->ENTRETIEN_ID)."'> <i class='fas fa-edit'></i></a>
      <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->ENTRETIEN_ID."'>
                <i class='fas fa-trash'></i></button>";
                $action .= "<div class='modal fade' id='exampleModal".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
                <div class='modal-dialog' role='document'>
                         <div class='modal-content'>
                           <div class='modal-header'>
                             <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." cette dépense du ".date('d/m/Y', strtotime($val->DATE_ACTION))." pour : ".$val->DESCRIPTION ." ?</h5>
                             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                               <span aria-hidden='true'>&times;</span>
                             </button>
                           </div>
                           <div class='modal-body'>
                           
                           </div>
                           <div class='modal-footer'>
                             <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                             <a class='btn btn-danger btn-md' href='" . base_url('entretien/Entretien/traiter/'. md5($val->ENTRETIEN_ID)) . "'>Oui</a>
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
      "data" => $data,
      "montant"=>$montant_total
    );
    echo json_encode($output);

	}


  //LISTE DES DEPENSES DES CHAUFFEUR
public function listingdepenseschauffeur($client,$datedebut,$datefin){
  if ($client==0) {
    $critereclient='';
  }
  else
  {
    $critereclient='AND veh_entretien.CHAUFFEUR_ID ='.$client;
  }
  if ($datedebut==0) {
    $criterecdebut='';
  }
  else
  {
    $criterecdebut='AND veh_entretien.DATE_ACTION="'.$datedebut.'"';
  }

  $criterefin='';
  if ($datefin!=0 && $datedebut !=0) {
    $criterefin='AND veh_entretien.DATE_ACTION BETWEEN "'.$datedebut.'" AND "'.$datefin.'"';
    $criterecdebut='';
  }

  $query_principal = 'SELECT statut.DESCRIPTION AS STATUT,veh_chauffeur.NOM,veh_chauffeur.PRENOM,COMMENTAIRE,veh_entretien.ENTRETIEN_ID,veh_type_entretien.DESCRIPTION,veh_entretien.PRIX,veh_entretien.DATE_ACTION,veh_entretien.UPLOAD_FACTURE,veh_entretien.DATE_INSERTION,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS FROM `veh_entretien` JOIN veh_chauffeur ON veh_chauffeur.CHAUFFEUR_ID =veh_entretien.CHAUFFEUR_ID JOIN admin_users ON admin_users.USER_ID=veh_entretien.USER_ID JOIN veh_type_entretien ON veh_type_entretien.TYPE_ENTRETIEN_ID=veh_entretien.TYPE_ENTRETIEN_ID JOIN statut ON statut.STATUT_ID=veh_entretien.STATUT_ID WHERE 1 '.$critereclient.' '.$criterecdebut.' '.$criterefin;
  
      $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
      $limit = 'LIMIT 0,10';
      if ($_POST['length'] != -1) {
        $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
      }
  
      $order_by = '';
      if (!empty($order_by)) {
        $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY ENTRETIEN_ID ASC';
      }
  
      $search = !empty($_POST['search']['value']) ? (' AND (statut.DESCRIPTION LIKE "%' . $var_search . '%" OR COMMENTAIRE LIKE "%' . $var_search . '%" OR veh_chauffeur.NOM LIKE "%' . $var_search . '%" OR veh_chauffeur.PRENOM LIKE "%' . $var_search . '%" OR veh_entretien.PRIX LIKE "%' . $var_search . '%" OR veh_type_entretien.DESCRIPTION LIKE "%' . $var_search . '%" OR admin_users.NOM LIKE "%' . $var_search . '%" OR veh_entretien.DATE_ACTION LIKE "%' . $var_search . '%" )') :'';
  
      $critaire = '';
      $order_by="ORDER BY ENTRETIEN_ID";
  
      $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
      $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
      $fetch_entretien = $this->Model->datatable($query_secondaire);
  
      $data = array();
      $u = 1;
  
      foreach ($fetch_entretien as $val)
      {

        $statut='réactiver';
        if ($val->STATUT=="Actif") {
         $statut='Annuler';
        }
        $post = array();
        $post[] = $u++;
        $post[] = $val->NOM.'&nbsp;'.$val->PRENOM;
        $post[] = $val->DESCRIPTION;
        $post[] = $val->PRIX;
        $post[] = date('d/m/Y', strtotime($val->DATE_ACTION));
        $post[] = $val->USERS;
        $post[] = $val->COMMENTAIRE;
        $post[] = date('d/m/Y H:m:i', strtotime($val->DATE_INSERTION));
        $post[] =($val->STATUT=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Annulée';
        $post[] = "<button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#image".$val->ENTRETIEN_ID."'>
        <i class='fa fa-credit-card'></i></button>
        
        <div class='modal fade' id='image".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
        <div class='modal-dialog' role='document'>
                 <div class='modal-content'>
                   <div class='modal-header'>
                     <h5 class='modal-title' id='exampleModalLabel'>La photo de  ".$val->NOM . ' ' . $val->DESCRIPTION." </h5>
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
        $action = "<a class='btn btn-success btn-sm' href='".base_url('entretien/Entretien/edit/').md5($val->ENTRETIEN_ID)."'><i class='fas fa-edit'></i></a>
              <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->ENTRETIEN_ID."'>
                <i class='fas fa-trash'></i></button>";
                $action .= "<div class='modal fade' id='exampleModal".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
                <div class='modal-dialog' role='document'>
                         <div class='modal-content'>
                           <div class='modal-header'>
                             <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." cette dépense du ".date('d/m/Y', strtotime($val->DATE_ACTION))." pour : ".$val->DESCRIPTION ." ?</h5>
                             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                               <span aria-hidden='true'>&times;</span>
                             </button>
                           </div>
                           <div class='modal-body'>
                           
                           </div>
                           <div class='modal-footer'>
                             <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                             <a class='btn btn-danger btn-md' href='" . base_url('entretien/Entretien/traiter/'. md5($val->ENTRETIEN_ID)) . "'>Oui</a>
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


  //LISTE DES AUTRES DEPENSES
public function listingautresdepenses($datedebut,$datefin){

  if ($datedebut==0) {
    $criterecdebut='';
  }
  else
  {
    $criterecdebut='AND veh_entretien.DATE_ACTION="'.$datedebut.'"';
  }

  $criterefin='';
  if ($datefin!=0 && $datedebut !=0) {
    $criterefin='AND veh_entretien.DATE_ACTION BETWEEN "'.$datedebut.'" AND "'.$datefin.'"';
    $criterecdebut='';
  }

  $query_principal = 'SELECT statut.DESCRIPTION AS STATUT,COMMENTAIRE,veh_entretien.ENTRETIEN_ID,veh_type_entretien.DESCRIPTION,veh_entretien.PRIX,veh_entretien.DATE_ACTION,veh_entretien.UPLOAD_FACTURE,veh_entretien.DATE_INSERTION,CONCAT(admin_users.NOM," ",admin_users.PRENOM) USERS FROM `veh_entretien` JOIN admin_users ON admin_users.USER_ID=veh_entretien.USER_ID JOIN veh_type_entretien ON veh_type_entretien.TYPE_ENTRETIEN_ID=veh_entretien.TYPE_ENTRETIEN_ID JOIN statut ON statut.STATUT_ID=veh_entretien.STATUT_ID  WHERE veh_entretien.TYPE_ENTRETIEN_ID=7 '.$criterecdebut.' '.$criterefin;
  
      $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
      $limit = 'LIMIT 0,10';
      if ($_POST['length'] != -1) {
        $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
      }
  
      $order_by = '';
      if (!empty($order_by)) {
        $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY ENTRETIEN_ID ASC';
      }
  
      $search = !empty($_POST['search']['value']) ? (' AND (statut.DESCRIPTION LIKE "%' . $var_search . '%" OR COMMENTAIRE LIKE "%' . $var_search . '%" OR veh_entretien.PRIX LIKE "%' . $var_search . '%" OR veh_type_entretien.DESCRIPTION LIKE "%' . $var_search . '%" OR admin_users.NOM LIKE "%' . $var_search . '%" OR veh_entretien.DATE_ACTION LIKE "%' . $var_search . '%" )') :'';
  
      $critaire = '';
      $order_by="ORDER BY ENTRETIEN_ID";
  
      $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
      $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
      $fetch_entretien = $this->Model->datatable($query_secondaire);
  
      $data = array();
      $u = 1;
  
      foreach ($fetch_entretien as $val)
      {
        $statut='réactiver';
        if ($val->STATUT=="Actif") {
         $statut='Annuler';
        }
        $post = array();
        $post[] = $u++;
        $post[] = $val->DESCRIPTION;
        $post[] = $val->COMMENTAIRE;
        $post[] = $val->PRIX;
        $post[] = date('d/m/Y', strtotime($val->DATE_ACTION));
        $post[] = $val->USERS;
        $post[] = date('d/m/Y H:m:i', strtotime($val->DATE_INSERTION));
        $post[] =($val->STATUT=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Annulée';
        $post[] = "<button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#image".$val->ENTRETIEN_ID."'>
        <i class='fa fa-credit-card'></i></button>
        
        <div class='modal fade' id='image".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
        <div class='modal-dialog' role='document'>
                 <div class='modal-content'>
                   <div class='modal-header'>
                     <h5 class='modal-title' id='exampleModalLabel'>La preuve de  ".$val->COMMENTAIRE . ' ' . $val->DESCRIPTION." </h5>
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
        $action = "<a class='btn btn-success btn-sm' href='".base_url('entretien/Entretien/edit/').md5($val->ENTRETIEN_ID)."'><i class='fas fa-edit'></i></a>
              <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->ENTRETIEN_ID."'>
                <i class='fas fa-trash'></i></button>";
                $action .= "<div class='modal fade' id='exampleModal".$val->ENTRETIEN_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
                <div class='modal-dialog' role='document'>
                         <div class='modal-content'>
                           <div class='modal-header'>
                             <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." cette dépense du ".date('d/m/Y', strtotime($val->DATE_ACTION))." pour : ".$val->DESCRIPTION ." ?</h5>
                             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                               <span aria-hidden='true'>&times;</span>
                             </button>
                           </div>
                           <div class='modal-body'>
                           
                           </div>
                           <div class='modal-footer'>
                             <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                             <a class='btn btn-danger btn-md' href='" . base_url('entretien/Entretien/traiter/'. md5($val->ENTRETIEN_ID)) . "'>Oui</a>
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

  public function add(){
    $data['title']='Nouvel Entretien';
    $data['vehicules']=$this->Model->getRequete1('SELECT v.VEHICULE_ID,m.DESCRIPTION as MODELE,mh.DESCRIPTION as MARQUE,v.PLAQUE,c.DESCRIPTION as CONSOMMATION FROM vehicule v JOIN veh_modele m ON m.MODELE_ID=v.MODELE_ID JOIN veh_marque mh ON mh.MARQUE_ID=v.MARQUE_ID  JOIN veh_consommation c ON c.CONSOMMATION_ID=v.CONSOMMATION_ID');
    $data['type_entretien']=$this->Model->read('veh_type_entretien');
    $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
    $data['VEHICULE_ID']=0;
    $data['TYPE_ENTRETIEN_ID']=0;
    $data['CHAUFFEUR_ID']=0;
    $this->load->view('Entretien_Add_View',$data);
  }

  public function save(){

    $vehicule_id=$this->input->post('VEHICULE_ID');
    $type_entretien=$this->input->post('TYPE_ENTRETIEN_ID');
    $prix=$this->input->post('PRIX');
    $date_action = $this->input->post('DATE_ACTION');
    $date_echeance = ($type_entretien==2 || $type_entretien==3) ? $this->input->post('ECHEANCE') : ' ' ;
    $kilometrage = $this->input->post('KILOMETRAGE');
    $user_id=$this->session->userdata('USER_ID');
    $chauffeur=$this->input->post('CHAUFFEUR_ID');
    $commentaire=$this->input->post('COMMENTAIRE');

    $this->form_validation->set_rules('TYPE_ENTRETIEN_ID', '', 'required',array(
      'required' => 'Le type d\'entretien est obligatoire'));
    if ($type_entretien !=6 && $type_entretien !=7) {
      $this->form_validation->set_rules('VEHICULE_ID', '', 'required',array(
        'required' => 'Le nom du vehicule  est obligatoire'));
    }
    if ($type_entretien ==6) {
      $this->form_validation->set_rules('CHAUFFEUR_ID', '', 'required',array(
        'required' => 'Le nom du chauffeur est obligatoire'));
    }

    if ($type_entretien ==1) {
      $this->form_validation->set_rules('KILOMETRAGE', '', 'required',array(
        'required' => 'Le kilometrage est obligatoire'));
    }
 
    $this->form_validation->set_rules('PRIX', '', 'required',array(
      'required' => 'Le prix est obligatoire'));
    $this->form_validation->set_rules('DATE_ACTION', '', 'required',array(
      'required' => 'La date d\'action  est obligatoire'));
      $this->form_validation->set_rules('COMMENTAIRE', '', 'required',array(
        'required' => 'Le commentaire  est obligatoire'));
    
    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau entretien';
    $data['vehicules']=$this->Model->getRequete1('SELECT v.VEHICULE_ID,m.DESCRIPTION as MODELE,mh.DESCRIPTION as MARQUE,v.PLAQUE,c.DESCRIPTION as CONSOMMATION FROM vehicule v JOIN veh_modele m ON m.MODELE_ID=v.MODELE_ID JOIN veh_marque mh ON mh.MARQUE_ID=v.MARQUE_ID  JOIN veh_consommation c ON c.CONSOMMATION_ID=v.CONSOMMATION_ID');
    $data['admin_user']=$this->Model->read('admin_users');
    $data['veh_type_entretien']=$this->Model->read('veh_type_entretien');
    $data['VEHICULE_ID']=$this->input->post('VEHICULE_ID');
    $data['TYPE_ENTRETIEN_ID']=$this->input->post('TYPE_ENTRETIEN_ID');
    $data['type_entretien']=$this->Model->read('veh_type_entretien');
    $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
    $data['CHAUFFEUR_ID']=$this->input->post('CHAUFFEUR_ID');
    $this->load->view('Entretien_Add_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $path='uploads/doc_vehicule';
    $data_insert = array(
    
    'TYPE_ENTRETIEN_ID' => $type_entretien,
    'VEHICULE_ID' => $vehicule_id,
    'PRIX'=>$prix,
    'DATE_ACTION' => $date_action,
    'UPLOAD_FACTURE' => $this->upload_file('FACTURE',$path),
    'USER_ID' => $user_id,
    'ECHEANCE'=>$date_echeance,
    'KILOMETRAGE_RETOUR'=>$kilometrage,
    'CHAUFFEUR_ID'=>$chauffeur,
    'COMMENTAIRE'=>$commentaire
    );

    $table='veh_entretien';
    $data['msg'] = '<div class="alert alert-success text-center" id="msg" >'."Enregistrement effectué avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    redirect(base_url('entretien/Entretien'));
    }



  }


 public function edit($id)
    {
    $data['title']='Modification d\'un utilisateur';
    $data['vehicules']=$this->Model->getRequete1('SELECT v.VEHICULE_ID,m.DESCRIPTION as MODELE,mh.DESCRIPTION as MARQUE,v.PLAQUE,c.DESCRIPTION as CONSOMMATION FROM vehicule v JOIN veh_modele m ON m.MODELE_ID=v.MODELE_ID JOIN veh_marque mh ON mh.MARQUE_ID=v.MARQUE_ID  JOIN veh_consommation c ON c.CONSOMMATION_ID=v.CONSOMMATION_ID WHERE 1');
    $data['type_entretien']=$this->Model->read('veh_type_entretien');
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `veh_entretien` WHERE MD5(`ENTRETIEN_ID`)="'.$id.'"');
    $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
    $data['VEHICULE_ID']=$data['datas']['VEHICULE_ID'];
    $data['TYPE_ENTRETIEN_ID']=$data['datas']['TYPE_ENTRETIEN_ID'];
    $data['CHAUFFEUR_ID']=$data['datas']['CHAUFFEUR_ID'];
    $this->load->view('Entretien_Update_View',$data);
    }

  //MISE A JOUR D'UNE DEPENSE
  public function update()
  {
    $id=$this->input->post('ENTRETIEN_ID');
    $vehicule_id=$this->input->post('VEHICULE_ID');
    $type_entretien=$this->input->post('TYPE_ENTRETIEN_ID');
    $prix=$this->input->post('PRIX');
    $date_action = $this->input->post('DATE_ACTION');
    $date_echeance = ($type_entretien==2 || $type_entretien==3) ? $this->input->post('ECHEANCE') : ' ' ;
    $kilometrage = $this->input->post('KILOMETRAGE');
    $user_id=$this->session->userdata('USER_ID');
    $chauffeur=$this->input->post('CHAUFFEUR_ID');
    $commentaire=$this->input->post('COMMENTAIRE');
 
    $this->form_validation->set_rules('TYPE_ENTRETIEN_ID', '', 'required',array(
      'required' => 'Le type d\'entretien est obligatoire'));
    if ($type_entretien !=6 && $type_entretien !=7) {
      $this->form_validation->set_rules('VEHICULE_ID', '', 'required',array(
        'required' => 'Le nom du vehicule  est obligatoire'));
    }
    if ($type_entretien ==6) {
      $this->form_validation->set_rules('CHAUFFEUR_ID', '', 'required',array(
        'required' => 'Le nom du chauffeur est obligatoire'));
    }

    if ($type_entretien ==1) {
      $this->form_validation->set_rules('KILOMETRAGE', '', 'required',array(
        'required' => 'Le kilometrage est obligatoire'));
    }
 
    $this->form_validation->set_rules('PRIX', '', 'required',array(
      'required' => 'Le prix est obligatoire'));
    $this->form_validation->set_rules('DATE_ACTION', '', 'required',array(
      'required' => 'La date d\'action  est obligatoire'));
      $this->form_validation->set_rules('COMMENTAIRE', '', 'required',array(
        'required' => 'Le commentaire  est obligatoire'));
    
    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un utilisateur';
    $data['vehicules']=$this->Model->getRequete1('SELECT v.VEHICULE_ID,m.DESCRIPTION as MODELE,mh.DESCRIPTION as MARQUE,v.PLAQUE,c.DESCRIPTION as CONSOMMATION FROM vehicule v JOIN veh_modele m ON m.MODELE_ID=v.MODELE_ID JOIN veh_marque mh ON mh.MARQUE_ID=v.MARQUE_ID  JOIN veh_consommation c ON c.CONSOMMATION_ID=v.CONSOMMATION_ID WHERE 1');
    $data['type_entretien']=$this->Model->read('veh_type_entretien');
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `veh_entretien` WHERE `ENTRETIEN_ID`="'.$id.'"');
    $data['chauffeur']=$this->Model->getRequete('SELECT `CHAUFFEUR_ID`,`NOM`,`PRENOM`,`TEL` FROM `veh_chauffeur` WHERE 1');
    $data['VEHICULE_ID']=$this->input->post('VEHICULE_ID');
    $data['TYPE_ENTRETIEN_ID']=$this->input->post('TYPE_ENTRETIEN_ID');
    $data['CHAUFFEUR_ID']=$this->input->post('CHAUFFEUR_ID');
    $this->load->view('Entretien_Update_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $datas=$this->Model->getRequeteOne('SELECT * FROM `veh_entretien` WHERE `ENTRETIEN_ID`="'.$id.'"');
    $path='uploads/doc_vehicule';
    if (isset($_FILES['FACTURE']) && $_FILES['FACTURE']['error'] === UPLOAD_ERR_OK){
      $preuve=$this->upload_file('FACTURE',$path);
     }else{
       $preuve=$datas['UPLOAD_FACTURE'];
     }
    
    $data_update = array(
    'TYPE_ENTRETIEN_ID' => $type_entretien,
    'VEHICULE_ID' => $vehicule_id,
    'PRIX'=>$prix,
    'DATE_ACTION' => $date_action,
    'UPLOAD_FACTURE' => $preuve,
    'USER_ID' => $user_id,
    'ECHEANCE'=>$date_echeance,
    'KILOMETRAGE_RETOUR'=>$kilometrage,
    'CHAUFFEUR_ID'=>$chauffeur,
    'COMMENTAIRE'=>$commentaire
    );

    $table='veh_entretien';
    $criteres=array('ENTRETIEN_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
    redirect(base_url('entretien/Entretien'));
    }

  }



public function calcul_jour_restant()
{
 $entretien=$this->Model->getRequete('SELECT vehicule.PLAQUE,veh_type_entretien.DESCRIPTION,CURRENT_DATE,`ECHEANCE`,DATEDIFF(`ECHEANCE`, CURRENT_DATE) AS nombre_de_jours FROM `veh_entretien` JOIN vehicule ON vehicule.VEHICULE_ID=veh_entretien.VEHICULE_ID JOIN veh_type_entretien ON veh_type_entretien.TYPE_ENTRETIEN_ID=veh_entretien.TYPE_ENTRETIEN_ID WHERE `ECHEANCE` <>"0000-00-00"');
 foreach ($entretien as $entre)
 {
  if($entre['nombre_de_jours'] <=10)
  {

  $email_to = 'barekensabealexiss@gmail.com';
  $copyextern=array();
  $file_to_attach=array();
  $team=array();
  $message='Cher DG <br><br> Vous avez seulement '.$entre['nombre_de_jours'].' jours pour mettre à jour votre '.$entre['DESCRIPTION'].' pour le véhicule '.$entre['PLAQUE'].' <br><br>
Cordialement.';
 $subject='Echéance prend fin';
 $this->notifications->send_mail_migration($email_to,$subject,$copyextern,$message,$file_to_attach,$team);
  
  }
 }
}

//TRAITER UNE DEPENSE
public function traiter($id)
{
  $data=$this->Model->getRequeteOne('SELECT `ENTRETIEN_ID`,STATUT_ID FROM `veh_entretien` WHERE  MD5(`ENTRETIEN_ID`)="'.$id.'"');
  $statut='Réactivation';
  $statuts=1;
  if ($data['STATUT_ID']==1) {
   $statut='Annulation';
   $statuts=2;
  }
  $table='veh_entretien';
  $criteres=array('ENTRETIEN_ID'=>$data['ENTRETIEN_ID']);
  $data_update = array(
    'STATUT_ID' => $statuts,
  );
 $this->Model->update($table,$criteres,$data_update);

       //Creation historique
       $data_insert = array(
        'ENTRETIEN_ID'=>$data['ENTRETIEN_ID'],
        'STATUT_ID' => $statuts,
        'COMMENTAIRE'=>'Changement du statut de depense',
        'USER_ID'=> $this->session->userdata('USER_ID'),
      );
      $table_histo='veh_entretien_histo';
      $this->Model->create($table_histo,$data_insert);

  $datas['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
  $this->session->set_flashdata($datas);
  redirect(base_url('entretien/Entretien'));

}


}

?>