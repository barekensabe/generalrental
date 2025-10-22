<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @author alexis@mediabox.bi
 *Cette classe est charge de logger tous les actions de l'utilisateur, c ad trace de tous les traces et fonction que l'utilisateurs appelle.
 *Pour mettre en place cette action il faut d'abord 
 ##########################################################
 I.CREER CETTE TABLE
 --
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `logs` varchar(500) NOT NULL,
  `date_time` datetime NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_adresse` varchar(50) NOT NULL COMMENT 'adresse ip',
  `operating_system` varchar(100) NOT NULL COMMENT 'se',
  `browser_used` varchar(100) NOT NULL COMMENT 'navigateur'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
######################################################
 II.METTRE CETTE LIGNE DANS LE DOSSIER application/config/hook.php
 
 $hook['post_controller_constructor'][] = array(
    'class'    => 'Statistics',
    'function' => 'log_activity',
    'filename' => 'Statistics.php',
    'filepath' => 'hooks'
 );

 $hook['post_controller_constructor'][]tableau 2 dimension si le hook contient une autre hook

 III.CREER LA CLASSE "Statistics" DANS LE DOSSIER application/hooks
 
 IV. DANS LE FICHIER application/config/config.php  FAIRE ENABLE 

 $config['enable_hooks'] = TRUE
 Pour plus de details visiter https://codeigniter.com/userguide3/general/hooks.html
 */



class Statistics {

    function __construct() {
        $this->ci = & get_instance();//besoin d'un instance CI pour utilisation des classe
        $this->ci->load->library("user_agent");
        $this->ci->load->helper("url");
        $this->ci->load->library("session");
    }


    public function log_activity(){

       $ip = $_SERVER["REMOTE_ADDR"];
       $url = current_url();
       $date = date("d/m/Y H:i:s");
       $user = ($this->ci->session->userdata("USERNAME")) ? $this->ci->session->userdata("USERNAME") : 'Anonymous';
       $user_id = ($this->ci->session->userdata("USER_ID")) ? $this->ci->session->userdata("USER_ID") : '-1';
       $method = $_SERVER["REQUEST_METHOD"];
       $browser = $this->ci->agent->browser.' version '.$this->ci->agent->version;
       $os = $this->ci->agent->platform;
       $uri= uri_string();
       $logs = sprintf("%s-%s-%s--%s", $date,$url,$method,$uri);
       $enc_logs = $logs;
       //$CI->router->class;//recuperation de la classe
       //$CI->router->method;
        // Le "i" après le délimiteur du pattern indique que la recherche ne sera pas sensible à la casse
        if (preg_match("/asset/i", $uri)) {//si le uri contient le mot asset j'ignore car le dossier asset est dEdiie au style
            //echo "Un résultat a été trouvé.";
        } else {
            $this->ci->Model->create("logs",array("logs"=>$enc_logs,"date_time"=>date("Y-m-d H:i:s"),"username"=>$user,'user_id'=>$user_id,'ip_adresse'=>$ip,'operating_system'=>$os,'browser_used'=>$browser));
        }
    }
}
