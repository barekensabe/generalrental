<?php 
/**
 * 
 */
class Users extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
	}
	
	public function index(){
	 $data['title']='Liste des utilisateurs';
     $this->load->view('Users_Liste_View',$data);
	}
	
   //liste des utilisateurs
  public function Listing()
  {
    $query_principal = 'SELECT admin_users.USER_ID,admin_users.NOM,admin_users.PRENOM,admin_users.TEL,admin_users.USERNAME,admin_users.PWD,admin_users.DATE_INSERTION,admin_profil.DESCRIPTION,statut.DESCRIPTION AS DESCRI FROM `admin_users` JOIN admin_profil ON admin_profil.PROFIL_ID=admin_users.PROFIL_ID JOIN statut ON statut.STATUT_ID=admin_users.STATUT_ID WHERE 1';

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = '';
    if (!empty($order_by)) {
      $order_by .= isset($_POST['order']) ? ' ORDER BY ' . $_POST['order']['0']['column'] . '  ' . $_POST['order']['0']['dir'] : ' ORDER BY USER_ID ASC';
    }

    $search = !empty($_POST['search']['value']) ? (' AND (admin_users.NOM LIKE "%' . $var_search . '%" OR admin_users.PRENOM LIKE "%' . $var_search . '%" OR admin_users.TEL LIKE "%' . $var_search . '%" OR admin_profil.DESCRIPTION LIKE "%' . $var_search . '%" OR admin_users.USERNAME LIKE "%' . $var_search . '%" OR TEL LIKE "%' . $var_search . '%" OR admin_users.DATE_INSERTION LIKE "%' . $var_search . '%" OR admin_users.PWD LIKE "%' . $var_search . '%" )') :'';

    $critaire = '';
    $order_by="ORDER BY USER_ID";

    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_utilisateur = $this->Model->datatable($query_secondaire);

    $data = array();
    $u = 1;

    foreach ($fetch_utilisateur as $val)
    {
      if($val->DESCRI=='Actif'){
       $user='desactiver';

      }else{

        $user='activer' ;

      }
      $post = array();
      $post[] = $u++;
      $post[] = $val->NOM . ' ' . $val->PRENOM;
      $post[] = $val->DESCRIPTION;
      $post[] = $val->TEL;
      $post[] = $val->USERNAME;
      $post[] = $val->DESCRI;
      $post[] = $val->DATE_INSERTION;
      $action = "<a class='btn btn-success btn-sm' href='".base_url('users/Users/edit/').md5($val->USER_ID)."'><i class='fas fa-edit'></i></a>
             <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->USER_ID."'>
                <i class='fas fa-trash'></i></button>";



                      $action .= "<div class='modal fade' id='exampleModal".$val->USER_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$user." l\'utilisateur' ".$val->NOM . ' ' . $val->PRENOM." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('users/Users/traiter/'. md5($val->USER_ID)) . "'>Oui</a>
                      </div>
                    </div>
                  </div>
                </div>";
      $post[]=$action;
   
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

 $data['title']='Nouveau utilisateur';
 $data['statut']=$this->Model->read('statut');
 $data['profil']=$this->Model->read('admin_profil');
 $data['PROFIL_ID']=0;
 $data['STATUT_ID']=0;
 $this->load->view('Users_Add_View',$data);

}
 public function save()
  {
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $profil_id=$this->input->post('PROFIL_ID');
    $tel=$this->input->post('TEL');
    $username = $this->input->post('USERNAME');
    $pwd = $this->input->post('PWD');
    $statut_id=$this->input->post('STATUT_ID');
   

    $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
      'required' => 'Le Prénom est obligatoire'));
    $this->form_validation->set_rules('PROFIL_ID', '', 'required',array(
        'required' => 'Le  profil est obligatoire'));
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    $this->form_validation->set_rules('USERNAME', '', 'required',array(
        'required' => ' Username est obligatoire'));
    $this->form_validation->set_rules('PWD', '', 'required',array(
          'required' => 'Le mot de passe est obligatoire'));
    $this->form_validation->set_rules('STATUT_ID', '', 'required',array(
          'required' => 'Le statut est obligatoire'));
    

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau utilisateur';
    $data['profil']=$this->Model->read('admin_profil');
    $data['statut']=$this->Model->read('statut');
    $data['PROFIL_ID']=$this->input->post('PROFIL_ID');
    $data['STATUT_ID']=$this->input->post('STATUT_ID');
    $this->load->view('Users_Add_View',$data);

    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $data_insert = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'PROFIL_ID  ' => $profil_id,
      'TEL' => $tel,
      'USERNAME' => $username,
      'PWD' => md5($pwd),
      'STATUT_ID ' => $statut_id,
    );

    $table='admin_users';
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Enregistrement effectué avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    redirect(base_url('users/Users'));
    }

  }
  //Afficher les infos A modifier
    public function edit($id)
    {
      $data['title']='Modification d\'un utilisateur';
      $data['profil']=$this->Model->getRequete('SELECT * FROM `admin_profil` WHERE 1');
       $data['statut']=$this->Model->getRequete('SELECT * FROM `statut` WHERE 1');
      
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `admin_users` WHERE MD5(`USER_ID`)="'.$id.'"');
      $this->load->view('Users_Update_View',$data);
    }

  public function update()
  {
    $nom=$this->input->post('NOM');
    $prenom = $this->input->post('PRENOM');
    $profil_id=$this->input->post('PROFIL_ID');
    $tel=$this->input->post('TEL');
    $username = $this->input->post('USERNAME');
    $pwd = $this->input->post('PWD');
    $statut_id=$this->input->post('STATUT_ID');
   
    $id = $this->input->post('USER_ID');

     $this->form_validation->set_rules('NOM', '', 'required',array(
      'required' => 'Le nom est obligatoire'));
    $this->form_validation->set_rules('PRENOM', '', 'required',array(
      'required' => 'Le Prénom est obligatoire'));
    $this->form_validation->set_rules('TEL', '', 'required',array(
        'required' => 'Le numero de tél est obligatoire'));
    $this->form_validation->set_rules('USERNAME', '', 'required',array(
        'required' => 'Le usernane est obligatoire'));
    $this->form_validation->set_rules('PWD', '', 'required',array(
          'required' => 'Le mot de passe est obligatoire'));
    

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un utilisateur';

    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `admin_users` WHERE `USER_ID`="'.$id.'"');

    $this->load->view('Users_Update_View',$data);

    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for update
    $data_update = array(
      'NOM'=>$nom,
      'PRENOM' => $prenom,
      'PROFIL_ID  ' => $profil_id,
      'TEL' => $tel,
      'USERNAME' => $username,
      'STATUT_ID ' => $statut_id,
    );

    $table='admin_users';
    $criteres=array('USER_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
    redirect(base_url('users/Users'));
    }

  }
  public function traiter($id)
  {
    $data=$this->Model->getRequeteOne('SELECT * FROM admin_users WHERE MD5(USER_ID)="'.$id.'"');
    $statut='Réactivation';
    $statuts=1;
    if ($data['STATUT_ID']==1) {
     $statut='Désactivation';
     $statuts=2;
    }
    $tables='admin_users';
    $criteres=array('USER_ID'=>$data['USER_ID']);
    $data_update = array(
      'STATUT_ID' => $statuts,
    );

    $this->Model->update($tables,$criteres,$data_update);
    $datas['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
    $this->session->set_flashdata($datas);
    redirect(base_url('users/Users'));

  }

}













?>