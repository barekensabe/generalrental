<?php
/** ALEXIS BADIA
*Titre: GESTION DES Clients
*Numero de téléphone: (+257) 79 839 653
*Email: barekensabealexiss@gmail.com
*Le 15 Sept 2024
*/
class Clients extends CI_Controller
{
   function __construct()
  {
  // code...
  parent::__construct();
  }

public function redirection()
{
  redirect(base_url('ihm/Clients'));
}

  //Afficher la view des listes de Clients
  public function index()
  {
    $data['title']='Liste des clients';
    $this->load->view('Clients_Liste_View',$data);
  }
///liste des chauffeurs
  public function Listing()
  {
    $query_principal = 'SELECT client_type.TYPE_ID,CLIENT_ID,`NOM`,`PRENOM`,`TEL`,`EMAIL`,`CNI`,`RC`,`NIF`,DATE_INSERTION,client_type.DESCRIPTION AS TYPE,statut.DESCRIPTION AS STATUT,ADRESSE FROM `client` JOIN client_type ON client_type.TYPE_ID=client.TYPE_ID JOIN statut ON statut.STATUT_ID=client.STATUT_ID WHERE 1';

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = 'order by DATE_INSERTION desc';
    $order_column = array('NOM', 'PRENOM', 'TEL', 'CNI', 'RC', 'NIF','DATE_INSERTION');
    if ($_POST['order']['0']['column'] != 0) {
      $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $order_column[$_POST['order']['0']['column']] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY CLIENT_ID DESC';
    }

    $search = !empty($_POST['search']['value']) ? (' AND (NOM LIKE "%' . $var_search . '%" OR PRENOM LIKE "%' . $var_search . '%" OR CONCAT(NOM," ",PRENOM) LIKE "%' . $var_search . '%" OR ADRESSE LIKE "%' . $var_search . '%"  OR TEL LIKE "%' . $var_search . '%" OR EMAIL LIKE "%' . $var_search . '%" OR CNI LIKE "%' . $var_search . '%" OR RC LIKE "%' . $var_search . '%" OR NIF LIKE "%' . $var_search . '%" OR client_type.DESCRIPTION LIKE "%' . $var_search . '%" OR statut.DESCRIPTION LIKE "%' . $var_search . '%" )') :'';

    $critaire = '';
    $order_by="ORDER BY CLIENT_ID";

    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_client = $this->Model->datatable($query_secondaire);
    $data = array();
    $u = 1;
    foreach ($fetch_client as $val)
    {

      $identification=$val->CNI;
      if ($val->TYPE_ID==2) {
        $identification=$val->NIF . ' - ' . $val->RC;
      }
      $post = array();
      $post[] = $u++;
      $post[] = $val->TYPE;
      $post[] = $val->NOM . ' ' . $val->PRENOM;
      $post[] = $val->TEL.'<br>'.$val->EMAIL;
      $post[] = $identification;
      $post[] = $val->ADRESSE;
      $post[] = $val->DATE_INSERTION;
      $post[] =($val->STATUT=="Actif")?'<i class="fas fa-check-circle" style="color:green;"></i> Actif':'<i class="fas fa-times-circle" style="color:red;"></i> Inactif';
      $statut='réactiver';
      if ($val->STATUT=="Actif") {
       $statut='désactiver';
      }

      $action = "<a class='btn btn-success btn-sm' href='".base_url('ihm/Clients/edit/').md5($val->CLIENT_ID)."'><i class='fas fa-edit'></i></a>
            <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->CLIENT_ID."'>
                <i class='fas fa-trash'></i></button>";

      $action .= "<div class='modal fade' id='exampleModal".$val->CLIENT_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$statut." le client ".$val->NOM . ' ' . $val->PRENOM." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('ihm/Clients/traiter/'. md5($val->CLIENT_ID)) . "'>Oui</a>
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

  //Afficher la view pour ajouter un Client
  public function add($par=0)
  {
    $data['title']='Nouveau Clients';
    $data['type']=$this->Model->getRequete('SELECT * FROM `client_type` WHERE 1');
    $data['TYPE_ID']=1;
    $data['PARAMETRE']=$par;
    $this->load->view('Clients_Add_View',$data);
  }

  //sauvegarder les donnees dans la base de donnees
  public function save()
  {
    $type=$this->input->post('TYPE_ID');
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $tel=$this->input->post('TEL');
    $email = $this->input->post('EMAIL');
    $cni = $this->input->post('CNI');
    $nif = $this->input->post('NIF');
    $rc = $this->input->post('RC');
    $adresse = $this->input->post('ADRESSE');

    $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    if ($type==1) {
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
        'required' => 'Le Prénom est obligatoire'));
    // $this->form_validation->set_rules('CNI', '', 'required',array(
    //       'required' => 'Le CNI est obligatoire'));
    }
    // if ($type==2) {
    //   $this->form_validation->set_rules('NIF', '', 'required',array(
    //       'required' => 'Le NIF est obligatoire'));
    //   $this->form_validation->set_rules('RC', '', 'required',array(
    //         'required' => 'Le RC est obligatoire'));
    //   }
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    // $this->form_validation->set_rules('EMAIL', '', 'required',array(
    //       'required' => 'Le mail est obligatoire'));
    // $this->form_validation->set_rules('DATE_NAISSANCE', '', 'required',array(
    //       'required' => 'La date de naissance est obligatoire'));
    $this->form_validation->set_rules('ADRESSE', '', 'required',array(
            'required' => 'L\'adresse est obligatoire'));

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau Clients';
    $data['type']=$this->Model->getRequete('SELECT * FROM `client_type` WHERE 1');
    $data['TYPE_ID']=$this->input->post('TYPE_ID');
    $data['PARAMETRE']=$this->input->post('PARAMETRE');
    $this->load->view('Clients_Add_View',$data);

    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $data_insert = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TYPE_ID'=>$type,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID' => 1,
      'USER_ID  ' => $this->session->userdata('USER_ID'),
      'NIF'=>$nif,
      'RC'=>$rc,
      'ADRESSE' => $adresse,
    );

    $table='client';
    $data['msg'] ='<div class="alert alert-success text-center" id="msg">Enregistrement effectué avec succès</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    if($this->input->post('PARAMETRE')==0)
    {
    $this->redirection();
    }
    else{
    redirect(base_url('ihm/Locations/location'));
    }
    
    }

  }

    //Afficher les infos A modifier
    public function edit($id)
    {
      $data['title']='Modification d\'un client';
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `client`  WHERE MD5(`CLIENT_ID`)="'.$id.'"');
      $data['type']=$this->Model->getRequete('SELECT * FROM `client_type` WHERE 1');
      $data['TYPE_ID']=$data['datas']['TYPE_ID'];
      $this->load->view('Clients_Update_View',$data);
    }

  //sauvegarder les donnees dans la base de donnees
  public function update()
  {
    //Recuperations des donnees du formulaires
    $type=$this->input->post('TYPE_ID');
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $tel=$this->input->post('TEL');
    $email = $this->input->post('EMAIL');
    $cni = $this->input->post('CNI');
    $nif = $this->input->post('NIF');
    $rc = $this->input->post('RC');
    $adresse = $this->input->post('ADRESSE');
    $id=$this->input->post('CLIENT_ID');

    $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    if ($type==1) {
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
        'required' => 'Le Prénom est obligatoire'));
    // $this->form_validation->set_rules('CNI', '', 'required',array(
    //       'required' => 'Le CNI est obligatoire'));
    }
    // if ($type==2) {
    //   $this->form_validation->set_rules('NIF', '', 'required',array(
    //       'required' => 'Le NIF est obligatoire'));
    //   $this->form_validation->set_rules('RC', '', 'required',array(
    //         'required' => 'Le RC est obligatoire'));
    //   }
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    // $this->form_validation->set_rules('EMAIL', '', 'required',array(
    //       'required' => 'Le mail est obligatoire'));
    // $this->form_validation->set_rules('DATE_NAISSANCE', '', 'required',array(
    //       'required' => 'La date de naissance est obligatoire'));
    $this->form_validation->set_rules('ADRESSE', '', 'required',array(
            'required' => 'L\'adresse est obligatoire'));

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un client';
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `client`  WHERE MD5(`CLIENT_ID`)="'.$id.'"');
    $data['type']=$this->Model->getRequete('SELECT * FROM `client_type` WHERE 1');
    $data['TYPE_ID']=$this->input->post('TYPE_ID');
    $this->load->view('Clients_Update_View',$data);
    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for update
    $data_update = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TYPE_ID'=>$type,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID' => 1,
      'USER_ID  ' => $this->session->userdata('USER_ID'),
      'NIF'=>$nif,
      'RC'=>$rc,
      'ADRESSE' => $adresse,
    );

    $table='client';
    $criteres=array('CLIENT_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
    $this->redirection();
    }

  }

  public function traiter($id)
  {
    $data=$this->Model->getRequeteOne('SELECT * FROM `client` WHERE MD5(`CLIENT_ID`)="'.$id.'"');
    $statut='Réactivation';
    $statuts=1;
    if ($data['STATUT_ID']==1) {
     $statut='Désactivation';
     $statuts=2;
    }
    $table='client';
    $criteres=array('CLIENT_ID'=>$data['CLIENT_ID']);
    $data_update = array(
      'STATUT_ID ' => $statuts,
    );

    $this->Model->update($table,$criteres,$data_update);
    $datas['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
    $this->session->set_flashdata($datas);
    $this->redirection();

  }

  




  }
  ?>
