<?php
/** ALEXIS BADIA
*Titre: GESTION DES CHAUFFEURS
*Numero de téléphone: (+257) 79 839 653
*Email: barekensabealexiss@gmail.com
*Le 15 Sept 2024
*/
class Chauffeurs extends CI_Controller
{
   function __construct()
  {
  // code...
  parent::__construct();
  }

public function redirection()
{
  redirect(base_url('ihm/Chauffeurs'));
}

  //Afficher la view des listes de chauffeurs
  public function index()
  {
    $data['title']='Liste des chauffeurs';
    $this->load->view('Chauffeurs_Liste_View',$data);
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
    $data_insert = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID' => 1,
      'USER_ID  ' => 1,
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
    $data_update = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'TEL' => $tel,
      'EMAIL' => $email,
      'CNI' => $cni,
      'STATUT_ID ' => 1,
      'USER_ID  ' => 1,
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

  public function traiter($id)
  {
    $data=$this->Model->getRequeteOne('SELECT * FROM `veh_chauffeur` WHERE MD5(`CHAUFFEUR_ID`)="'.$id.'"');
    $statut='Réactivation';
    $statuts=1;
    if ($data['STATUT_ID']==1) {
     $statut='Désactivation';
     $statuts=2;
    }
    $table='veh_chauffeur';
    $criteres=array('CHAUFFEUR_ID'=>$data['CHAUFFEUR_ID']);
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
