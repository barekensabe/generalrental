<?php 

class Profil extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
	}
	public function index(){

		$data['title']='Liste des profils';
    
		$this->load->view('Profil_Liste_View',$data);
	}
	public function listing(){

$query_principal = 'SELECT admin_profil.PROFIL_ID,admin_profil.DESCRIPTION,admin_profil.GCL,admin_profil.GVEH,statut.DESCRIPTION AS DESCRI,DEPENSES,CHAUFFEURS,LOCATIONS,ADMINISTRATION,TBD FROM `admin_profil` JOIN statut ON statut.STATUT_ID=admin_profil.STATUT_ID WHERE 1';

    $var_search = !empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
    $limit = 'LIMIT 0,10';
    if ($_POST['length'] != -1) {
      $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
    }

    $order_by = '';
    if (!empty($order_by)) {
    }

    $search = !empty($_POST['search']['value']) ? (' AND (admin_profil.DESCRIPTION LIKE "%' . $var_search . '%" OR admin_profil.GCL LIKE "%' . $var_search . '%" OR admin_profil.GVEH LIKE "%' . $var_search . '%"  )') :'';

    $critaire = '';
    $order_by="ORDER BY PROFIL_ID";

    $query_secondaire = $query_principal . ' ' . $critaire . ' ' . $search . ' ' . $order_by . '   ' . $limit;
    $query_filter = $query_principal . ' ' . $critaire . ' ' . $search;
    $fetch_profil = $this->Model->datatable($query_secondaire);

    $data = array();
    $u = 1;

    foreach ($fetch_profil as $val)
    {
      if($val->GVEH=='1'){
       $GVEH="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                <i class='fas fa-check'></i></a>";
      }else{ 
      $GVEH="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                <i class='fas fa-times'></i></a>";
      }

      if($val->GCL=='1'){
       $GCL="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                <i class='fas fa-check'></i></a>";
      }else{
      $GCL="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                <i class='fas fa-times'></i></a>";
      }

      if($val->TBD=='1'){
        $TBD="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                 <i class='fas fa-check'></i></a>";
       }else{ 
       $TBD="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                 <i class='fas fa-times'></i></a>";
       }
 
       if($val->ADMINISTRATION=='1'){
        $ADMINISTRATION="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                 <i class='fas fa-check'></i></a>";
       }else{
       $ADMINISTRATION="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                 <i class='fas fa-times'></i></a>";
       }

       if($val->LOCATIONS=='1'){
        $LOCATIONS="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                 <i class='fas fa-check'></i></a>";
       }else{
       $LOCATIONS="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                 <i class='fas fa-times'></i></a>";
       }

       if($val->CHAUFFEURS=='1'){
        $CHAUFFEURS="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                 <i class='fas fa-check'></i></a>";
       }else{
       $CHAUFFEURS="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                 <i class='fas fa-times'></i></a>";
       }

       if($val->DEPENSES=='1'){
        $DEPENSES="<a class='btn btn-success btn-sm btn-hapus' href='#'>
                 <i class='fas fa-check'></i></a>";
       }else{
       $DEPENSES="<a class='btn btn-danger btn-sm btn-hapus' href='#'>
                 <i class='fas fa-times'></i></a>";
       }


      $post = array();
      $post[] = $u++;
      $post[] = $val->DESCRIPTION;
      $post[] = $ADMINISTRATION;
      $post[] = $TBD;
      $post[] = $GVEH;
      $post[] = $CHAUFFEURS;
      $post[] = $GCL;
      $post[] = $LOCATIONS;
      $post[] = $DEPENSES;
      $post[] = $val->DESCRI;
      $action = "<a class='btn btn-success btn-sm' href='".base_url('profil/Profil/edit/').md5($val->PROFIL_ID)."'><i class='fas fa-edit'></i></a>
             <button type='button' class='btn btn-danger btn-sm btn-hapus' data-toggle='modal' data-target='#exampleModal".$val->PROFIL_ID."'>
                <i class='fas fa-trash'></i></button>";
                $action .= "<div class='modal fade' id='exampleModal".$val->PROFIL_ID."' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
           <div class='modal-dialog' role='document'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Voulez-vous ".$GVEH." le profil ".$val->GVEH . ' ' . $val->GCL." ?</h5>
                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                        </button>
                      </div>
                      <div class='modal-body'>
                      
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Non</button>
                        <a class='btn btn-danger btn-md' href='" . base_url('profil/Profil/traiter/'. md5($val->PROFIL_ID)) . "'>Oui</a>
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

    $data['title']='Ajout du profil';
    $data['statut']=$this->Model->read('statut');
    $data['STATUT_ID']=0;
    $this->load->view('Profil_Add_View',$data);
  }
  public function save(){
    $description=$this->input->post('DESCRIPTION');
    $gveh = $this->input->post('GVEH');
    $gcl=$this->input->post('GCL');
    $statut_id=$this->input->post('STATUT_ID');
    $depenses=$this->input->post('DEPENSES');
    $chauffeur = $this->input->post('CHAUFFEURS');
    $locations=$this->input->post('LOCATIONS');
    $admin=$this->input->post('ADMINISTRATION');
    $tbd=$this->input->post('TBD');
    
    $this->form_validation->set_rules('DESCRIPTION', '', 'required',array(
      'required' => 'La description est obligatoire'));
    $this->form_validation->set_rules('GVEH', '', 'required',array(
      'required' => 'GVEH est obligatoire'));
    $this->form_validation->set_rules('GCL', '', 'required',array(
        'required' => 'GCL est obligatoire'));
    $this->form_validation->set_rules('STATUT_ID', '', 'required',array(
          'required' => 'Le statut est obligatoire'));
  
  if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Nouveau profil';
     $data['statut']=$this->Model->read('statut');
      $data['STATUT_ID']=$this->input->post('STATUT_ID');
    $this->load->view('Profil_Add_View',$data);

    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for insertion
    $data_insert = array(
      'DESCRIPTION'=>$description,
      'GVEH' => $gveh,
      'GCL' => $gcl,
      'STATUT_ID ' => $statut_id,
      'TBD'=>$tbd,
      'ADMINISTRATION' => $admin,
      'LOCATIONS' => $locations,
      'CHAUFFEURS' => $chauffeur,
      'DEPENSES' => $depenses,
      
    );

    $table='admin_profil';
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Enregistrement effectué avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->create($table,$data_insert);
    redirect(base_url('profil/Profil'));
    }


  }


   //Afficher les infos A modifier
    public function edit($id)
    {
      $data['title']='Modification d\'un profil';
      $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `admin_profil` WHERE MD5(`PROFIL_ID`)="'.$id.'"');
       $data['statut']=$this->Model->getRequete('SELECT * FROM `statut` WHERE 1');
      $this->load->view('Profil_Update_View',$data);
    }

  //sauvegarder les donnees dans la base de donnees
  public function update()
  {
    $id=$this->input->post('PROFIL_ID');
    $description=$this->input->post('DESCRIPTION');
    $gveh = $this->input->post('GVEH');
    $gcl=$this->input->post('GCL');
    $statut_id=$this->input->post('STATUT_ID');

    $depenses=$this->input->post('DEPENSES');
    $chauffeur = $this->input->post('CHAUFFEURS');
    $locations=$this->input->post('LOCATIONS');
    $admin=$this->input->post('ADMINISTRATION');
    $tbd=$this->input->post('TBD');
   
    $this->form_validation->set_rules('DESCRIPTION', '', 'required',array(
      'required' => 'La description est obligatoire'));
    $this->form_validation->set_rules('GVEH', '', 'required',array(
      'required' => 'GVEH est obligatoire'));
    $this->form_validation->set_rules('GCL', '', 'required',array(
        'required' => 'GCL est obligatoire'));
    $this->form_validation->set_rules('STATUT_ID', '', 'required',array(
          'required' => 'Le statut est obligatoire'));
   

    if (!$this->form_validation->run()) {
    // La validation a échoué, charger à nouveau le formulaire avec les erreurs
    $data['title']='Modification d\'un profil';
    $data['datas']=$this->Model->getRequeteOne('SELECT * FROM `admin_profil` WHERE `PROFIL_ID`="'.$id.'"');
    $data['statut']=$this->Model->read('statut');
    $data['STATUT_ID']=$this->input->post('STATUT_ID');
    $this->load->view('Profil_Update_View',$data);


    }
     else {
    // La validation a réussi, traiter les données du formulaire
    //Prepare data for update
    $data_update = array(
      'DESCRIPTION'=>$description,
      'GVEH' => $gveh,
      'GCL' => $gcl,
      'STATUT_ID ' => $statut_id,
      'TBD'=>$tbd,
      'ADMINISTRATION' => $admin,
      'LOCATIONS' => $locations,
      'CHAUFFEURS' => $chauffeur,
      'DEPENSES' => $depenses,
      
    );

    $table='admin_profil';
    $criteres=array('PROFIL_ID'=>$id);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' . "Modification effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    $this->Model->update($table,$criteres,$data_update);
     
    redirect(base_url('profil/Profil'));
    }

  }

public function traiter($id)
  {
    $data=$this->Model->getRequeteOne('SELECT * FROM admin_profil WHERE MD5(PROFIL_ID)="'.$id.'"');
    $statut='Réactivation';
    $statuts=1;
    if ($data['PROFIL_ID']==1) {
     $statut='Désactivation';
     $statuts=2;
    }
    $table='admin_profil';
    $criteres=array('PROFIL_ID'=>$data['PROFIL_ID']);
    
    $data_update = array(
      'STATUT_ID' => $statuts,
    );

    $this->Model->update($table,$criteres,$data_update);
    $data['msg'] = '<div class="alert alert-success text-center" id="msg">' .$statut. " effectuée avec succès" . '</div>';
    $this->session->set_flashdata($data);
    redirect(base_url('profil/Profil'));

  }





}





















?>