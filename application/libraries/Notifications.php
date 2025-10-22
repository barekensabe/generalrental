<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifications extends CI_Controller
{
  protected $CI;

  public function __construct()
  {
      $this->CI = & get_instance();
      $this->CI->load->library('email');
      $this->CI->load->model('Model');
  }

public function phpMailerLib($value='')
    {
        require_once(APPPATH.'third_party/phpmailer/src/PHPMailer.php');
        require_once(APPPATH.'third_party/phpmailer/src/SMTP.php');
        require_once(APPPATH.'third_party/phpmailer/src/Exception.php');
        $objMail = new PHPMailer\PHPMailer\PHPMailer();
        return $objMail;
    }

//send email avec le gatway de migration

public function send_mail_migration($to, $subject,$cc_email, $message,$attach) {

    $this->email = $this->phpMailerLib();
    $this->email->isSMTP();
    $this->email->SMTPDebug = 0; // Mettez à 2 pour afficher les erreurs
    $this->email->Host = 'ssl://vps.mediabox.bi'; // Remplacez par votre serveur SMTP

    $this->email->SMTPAuth = true;
    $this->email->Username = 'alexis@mediabox.bi'; // Remplacez par votre adresse email
    
    $this->email->Password = '#5q7fzZndH)V'; // Remplacez par votre mot de passe
    $this->email->SMTPSecure = 'tls';
    $this->email->Port = 465;
    try {
        // Destinataire
        $this->email->setFrom('contact@migration.gov.bi', 'Notification-Gestion véhicules');
        
        $this->email->addAddress($to);
        if (!empty($cc_email)) {
            // code...

            foreach ($cc_email as $kcc => $emailc) {
              if (!empty($emailc)) {
                // code...
                $this->email->addCC($emailc);
              }
                
            }
        }
        // Contenu du message
        $this->email->isHTML(true);
        $this->email->CharSet = "UTF-8";

        $this->email->Subject = $subject;
        $this->email->Body    = $message;
        if (!empty($attach)) {
            foreach ($attach as $keyatt => $att)
            $this->email->addAttachment($att);
        }
        // Envoi du message
        $this->email->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}


//CALCULER LE NOMBRE DE JOURS SANS WEEKEND
public function getWorkingDays($startDate, $endDate) {
    $workingDays = 0;
    $currentDate = new DateTime($startDate);
    $endDate = new DateTime($endDate);
    while ($currentDate <= $endDate) {
        $currentDayOfWeek = $currentDate->format('N'); // 1 (for Monday) through 7 (for Sunday)
        
        if ($currentDayOfWeek <= 5) { // Monday to Friday
            $workingDays++;
        }
        
        $currentDate->modify('+1 day');
    }
  
    return $workingDays;
  }






//CONVERSION CHIFFRE EN LETTRE
public function convertirEnLettres($montant)
{
        $lettres = array(
            0 => 'zéro',
            1 => 'un',
            2 => 'deux',
            3 => 'trois',
            4 => 'quatre',
            5 => 'cinq',
            6 => 'six',
            7 => 'sept',
            8 => 'huit',
            9 => 'neuf',
            10 => 'dix',
            11 => 'onze',
            12 => 'douze',
            13 => 'treize',
            14 => 'quatorze',
            15 => 'quinze',
            16 => 'seize',
            20 => 'vingt',
            30 => 'trente',
            40 => 'quarante',
            50 => 'cinquante',
            60 => 'soixante',
            70 => 'soixante-dix',
            80 => 'quatre-vingt',
            90 => 'quatre-vingt-dix'
        );
    
        if ($montant < 0 || $montant > 100000000) {
            return "Montant invalide pour cette fonction.";
        }
    
        if ($montant < 17) {
            return $lettres[$montant];
        }
    
        if ($montant < 70) {
            if ($montant < 20) {
                return 'dix-' . $lettres[$montant - 10];
            }
            $tens = (int)($montant / 10) * 10;
            $units = $montant % 10;
            $result = $lettres[$tens];
            if ($units) {
                $result .= '-' . $lettres[$units];
            }
            return $result;
        }
    
        if ($montant < 80) {
            return 'soixante-' . convertirEnLettres($montant - 60);
        }
    
        if ($montant < 90) {
            return 'quatre-vingt-' . convertirEnLettres($montant - 80);
        }
    
        if ($montant < 100) {
            return 'quatre-vingt-dix-' . convertirEnLettres($montant - 90);
        }
    
        if ($montant < 1000) {
            $hundreds = (int)($montant / 100);
            $remainder = $montant % 100;
            $result = $lettres[$hundreds] . ' cents';
            if ($remainder) {
                $result .= ' ' . convertirEnLettres($remainder);
            }
            return $result;
        }
    
        if ($montant < 2000) {
            return 'mille ' . convertirEnLettres($montant - 1000);
        }
    
        if ($montant < 1000000) {
            $thousands = (int)($montant / 1000);
            $remainder = $montant % 1000;
            $result = convertirEnLettres($thousands) . ' mille';
            if ($remainder) {
                $result .= ' ' . convertirEnLettres($remainder);
            }
            return $result;
        }
    
        if ($montant < 2000000) {
            return 'un million ' . convertirEnLettres($montant - 1000000);
        }
    
        if ($montant < 100000000) {
            $millions = (int)($montant / 1000000);
            $remainder = $montant % 1000000;
            $result = convertirEnLettres($millions) . ' millions';
            if ($remainder) {
                $result .= ' ' . convertirEnLettres($remainder);
            }
            return $result;
        }
    
        return "Montant trop élevé pour cette fonction.";
    }
    
}
?>