<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    function __construct(){
        parent::__construct();
    }
    
    //fonction pour charger la view login
    public function index()
    {
    $this->load->view('Login_View');
    }
    
    //fonction pour se connecter
    public function login(){
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $this->form_validation->set_rules('username','Username','trim|required');
        $this->form_validation->set_rules('password','Password','trim|required');
        //validation des donnees
        if($this->form_validation->run()){
        $users=$this->Model->getRequeteOne('SELECT * FROM `admin_users` JOIN admin_profil ON admin_profil.PROFIL_ID=admin_users.PROFIL_ID WHERE `USERNAME` LIKE "'.$username.'" AND admin_users.STATUT_ID=1 AND `PWD` LIKE MD5("'.$password.'")');
        if($users){ //si les identifiants saisies sont exitest dans la base
             //preparation des sessions
            $session = array(
                    'USER_ID' => $users['USER_ID'],
                    'PROFIL_ID' => $users['PROFIL_ID'],
                    'NOM' => $users['NOM'],
                    'PRENOM' => $users['PRENOM'],
                    'USERNAME' => $users['USERNAME'],
                    'PROFIL' => $users['DESCRIPTION'],
                    'GVEH' => $users['GVEH'],
                    'GCL' => $users['GCL'],
                    'TBD' => $users['TBD'],
                    'ADMINISTRATION' => $users['ADMINISTRATION'],
                    'LOCATIONS' => $users['LOCATIONS'],
                    'CHAUFFEURS' => $users['CHAUFFEURS'],
                    'DEPENSES'=>$users['DEPENSES'],
                    'status' => 'login'
                );
                $this->session->set_userdata($session);
                redirect(base_url().'Login/welcom');
            } else {
                redirect(base_url().'Login?pesan=gagal');
            }
        } else {
        $this->load->view('Login_View');
        }
    }



    public function welcom()
    {
     $this->load->view('Welcom_View');
    }


    //fonction pour se deconnecter
    public function logout(){
     $this->session->sess_destroy();
     redirect(base_url().'Login?pesan=logout');
    }


  //send email
  public function testsendmail()
  {
      $email_to = 'barekensabealexiss@gmail.com';
      $copyextern=array();
      $file_to_attach=array();
      $team=array();
      $message='Test email migration';
      $subject='Migration test mail';
     $this->notifications->send_mail_migration($email_to,$subject,$copyextern,$message,$file_to_attach,$team);
  }




}