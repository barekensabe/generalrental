<?php
require('pdfinclude/fpdf/fpdf.php');

class Pdf extends CI_Controller
{

 public function Header()
    {
       $logo='assets/img/logo.png';
        $this->SetFont('Arial','B',12);
        $this->Image(''.$logo.'',10,10,30,20);
        $this->Cell(0,10,'Facture',0,1,'C');
        $this->Ln(15);
    }

 public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',6);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    private function isVowel($string) {
      $array = ['a','e','i','o','u','y'];
  
      for ($i=0; $i<count($array); $i++) { 
        if ($string[0] === $array[$i]) return "d'".$string;
      }
  
      return 'de '.$string;
    }
  
  
    private function lastCorrection($string, $money) {
      $dictionary = array('million', 'millions', 'milliard', 'milliards');
  
      for ($i=0; $i<count($dictionary); $i++) { 
        $word = $dictionary[$i];
  
        $length1 = strlen($string);
        $length2 = strlen($word);
  
        $last = substr($string, $length1-$length2, $length1);
        if ($last == $word) return $this->isVowel($money);
      }
  
      return $money;
    }
  
  
    private function corrections($string) {
      // supprime 'cent-' ou 'mille-' ou 'un mille'
      $string = str_replace("cent-", "cent ", $string);
      $string = str_replace("mille-", "mille ", $string);
      $string = str_replace("un mille", "mille", $string);
      $string = str_replace("-million", " million", $string);
      $string = str_replace("million-", "million ", $string);
      $string = str_replace("millions-", "millions ", $string);
      $string = str_replace("milliard-", "milliard ", $string);
      $string = str_replace("milliards-", "milliards ", $string);
  
  
      $dictionary = array(
          200 => 'deux cent',
          300 => 'trois cent',
          400 => 'quatre cent',
          500 => 'cinq cent',
          600 => 'six cent',
          700 => 'sept cent',
          800 => 'huit cent',
          900 => 'neuf cent'
        );
  
      // cents
      foreach ($dictionary as $words => $word) {
        $length1 = strlen($string);
        $length2 = strlen($word);
  
        $last = substr($string, $length1-$length2, $length1);
        if ($last == $word) $string .= "s";
      }
  
  
      return $string;
    }
  
  
    private function dictionary() {
      return array(
        0					=> 'zéro',
        1					=> 'un',
        2					=> 'deux',
        3					=> 'trois',
        4					=> 'quatre',
        5					=> 'cinq',
        6					=> 'six',
        7					=> 'sept',
        8					=> 'huit',
        9					=> 'neuf',
        10					=> 'dix',
        11					=> 'onze',
        12					=> 'douze',
        13					=> 'treize',
        14					=> 'quatorze',
        15					=> 'quinze',
        16					=> 'seize',
        17					=> 'dix-sept',
        18					=> 'dix-huit',
        19					=> 'dix-neuf',
        20					=> 'vingt',
        21					=> 'vingt et un',
        30					=> 'trente',
        31					=> 'trente et un',
        40					=> 'quarante',
        41					=> 'quarante et un',
        50					=> 'cinquante',
        51					=> 'cinquante et un',
        60					=> 'soixante',
        61					=> 'soixante et un',
  
        70					=> 'soixsante-dix',
        71					=> 'soixante et onze',
        72					=> 'soixante-douze',
        73					=> 'soixante-treize',
        74					=> 'soixante-quatorze',
        75					=> 'soixante-quinze',
        76					=> 'soixante-seize',
        77					=> 'soixante-dix-sept',
        78					=> 'soixante-dix-huit',
        79					=> 'soixante-dix-neuf',
  
        80					=> 'quatre-vingts',
        81					=> 'quatre-vingt-un',
        82					=> 'quatre-vingt-deux',
        83					=> 'quatre-vingt-trois',
        84					=> 'quatre-vingt-quatre',
        85					=> 'quatre-vingt-cinq',
        86					=> 'quatre-vingt-six',
        87					=> 'quatre-vingt-sept',
        88					=> 'quatre-vingt-huit',
        89					=> 'quatre-vingt-neuf',
  
        90					=> 'quatre-vingts-dix',
        91					=> 'quatre-vingt-onze',
        92					=> 'quatre-vingt-douze',
        93					=> 'quatre-vingt-treize',
        94					=> 'quatre-vingt-quatorze',
        95					=> 'quatre-vingt-quinze',
        96					=> 'quatre-vingt-seize',
        97					=> 'quatre-vingt-dix-sept',
        98					=> 'quatre-vingt-dix-huit',
        99					=> 'quatre-vingt-dix-neuf',
        100					=> 'cent',
  
        1000				=> 'mille',
        1000000				=> 'millions',
        1000000000 			=> 'milliard',
      );
    }
  
  
    private function conversion($number) {
      $hyphen			= '-';
      $conjunction	= '-';
      $separator		= '-';
      $dictionary		= $this->dictionary();
  
  
  
      if (!is_numeric($number)) {
        return false;
      }
  
  
      $string = null;
  
      switch (true) {
        case $number <= 21 || $number == 31 || $number == 41 || $number == 51 ||
           $number == 61 || ($number >= 70 && $number <= 100):
          $string = $dictionary[$number];
          break;
  
  
        case $number < 100:
          $tens	= ((int) ($number / 10)) * 10;
          $units 	= $number % 10;
          $string = $dictionary[$tens];
          if ($units) {
            $string .= $hyphen . $dictionary[$units];
          }
          break;
        
        case $number < 1000:
          $hundreds  = $number / 100;
          $remainder = $number % 100;
  
          if ($hundreds >= 2) {
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
          } else {
            $string = $dictionary[100];
          }
  
          if ($remainder) {
            $string .= $conjunction . $this->conversion($remainder);
          }
          break;
  
        case $number >= 1000000000:
          $value = 1000000000;
          $milliards  = intval( $number / $value );
          $remainder = $number - $value*$milliards;
  
  
          if ($milliards >= 2) {
            $string = $dictionary[$milliards] . ' ' . $dictionary[1000000000] . 's';
          } else {
            $string = $dictionary[$milliards] . ' ' .  $dictionary[1000000000];
          }
          
          if ($remainder) {
            $string .= $conjunction . $this->conversion($remainder);
          }	
          break;
  
        default:
          $million = 1000000;
          $baseUnit = pow(1000, floor(log($number, 1000)));
          $numBaseUnits = (int) ($number / $baseUnit);
          $remainder = $number % $baseUnit;
  
          $string = $this->conversion($numBaseUnits) . ' ' . $dictionary[$baseUnit];
          if ($baseUnit == $million && $numBaseUnits < 2) $string = substr($string, 0, -1);
  
          if ($remainder) {
            $string .= $remainder < 100 ? $conjunction : $separator;
            $string .= $this->conversion($remainder);
          }
          break;
      }
  
  
      return $string;
    }



    private function init($number, $money, $centimes) {
      $string = '';
      $string_number = '';
      $string_float = '';
  
  
      // parameters float
      $float = null;
  
      if (strpos($number, '.') !== false) {
        list($number, $float) = explode('.', $number);
      }
  
  
      if (strlen($float) > 0 && $float[0] < 1) {
        $float = $float[1];
  
      } else if (strlen($float) === 1) {
        $float *= 10;
      }
  
  
  
  
      // number
      $string_number = $this->conversion($number);
      $string_number = $this->corrections($string_number);
  
  
      // if money
      $string_number .= ' '.$this->lastCorrection($string_number, $money);
      if ($number < 2) $string_number = substr($string_number, 0, -1);
  
  
  
  
      // float
      if ($float > 0 && $float < 100) {
        $string_float = $this->conversion($float);
        
  
        $string_float = ' et ' . $this->corrections($string_float);
  
  
        $string_float .= ' '.$centimes;
        if ($float < 2) $string_float = substr($string_float, 0, -1);
  
  
        if ($number == 0) {
          $string_number = '';
          $string_float = str_replace(" et ", "", $string_float);
          
  
          // is money first character is vowel
          $string_float .= " ".$this->isVowel(substr($money, 0, -1));
        }
      }
  
  
  
      $string = $string_number . $string_float;
  
  
  
      return $string;
    }
  
    
public function index()
    {
$locationid=$this->input->post('LOCATION_ID');
$locationdetailid=$this->input->post('LOCATION_DET_ID');
$decision =$this->input->post('DECISION');
$numcommande =$this->input->post('NUM_BON');
$categorie =$this->input->post('CATEGORIE');
$numero =$this->input->post('NUM');

if($categorie==1) {
  $comment='FACTURATION';
  $statut=5;
}
if($categorie==0) {
  $comment='PROFORMA';
  $statut=7;
}

$data_facturation = array(
  'LOCATION_ID'=>$locationid,
  'USER_ID'=>$this->session->userdata('USER_ID'),
  'COMMENTAIRE'=>$comment,
  'STATUT_LOC_ID'=>$statut,
  'NUM'=>$numero
);
$this->Model->create('location_traitement',$data_facturation);

$tabl='location';
$criteress=array('LOCATION_ID'=>$locationid);
if($categorie==1) {
  $data_up = array(
    'NUM_FACTURE'=>$numero,
    'STATUT_LOC_ID'=>5
  );
}
if($categorie==0) {
  $data_up = array(
    'NUM_PROF'=>$numero,
    'STATUT_LOC_ID'=>7
  );
}
$this->Model->update($tabl,$criteress,$data_up);


$clients=$this->Model->getRequeteOne('SELECT WEEKEND_INCLUS,NUM_FACTURE,NUM_PROF,DEVISE,location.LOCATION_ID,ADRESSE,client.NOM,client.PRENOM,client.TEL,client.EMAIL FROM location_details JOIN `location` ON location.LOCATION_ID=location_details.LOCATION_ID JOIN client ON client.CLIENT_ID=location.CLIENT_ID WHERE location.`LOCATION_ID`="'.$locationid.'"');
$datefacturation=date('d-m-Y');
// Instanciation de la classe FPDF
$pdf = new FPDF();
$pdf->AddPage();
$bckground='assets/backgroundimg/bckground1.png';
$logo='assets/img/logo.png';
$pdf->SetFont('Arial','B',12);
$pdf->Image(''.$bckground.'',0,0,210,297);
$pdf->Image(''.$logo.'',10,10,30,20);
if($categorie==1) {
$pdf->setFillColor(230,230,230);
$pdf->Cell(0,7,'FACTURE',0,1,'C');
$boncommande=' Bon de commande : '.$numcommande;
$pro='Facture numéro : G.R.L-'.$clients['NUM_FACTURE'].'';
}else{
$pdf->setFillColor(230,230,230); 
$pdf->Cell(0,7,'PROFORMA',0,1,'C');
$boncommande='';
$pro=$pro='Proformat numéro : G.R.L-'.$clients['NUM_PROF'].'';
}
$pdf->SetFont('Arial','B',9);
$pdf->SetXY(50, 20);
$pdf->MultiCell(0,7,'Dealer in: Car hire services, Airport Transfers Safaris, Importing & Purchasing vehicles online,
Real Estate, Event Management, Interpreting and Translation');
$pdf->Ln(7);

$pdf->SetFont('Arial','B',8);
$pdf->SetXY(10, 45);
$pdf->MultiCell(70,7,utf8_decode('IDENTIFICATION DU VENDEUR
Nom : G.R.L
Adresse: Hôtel source du Nil, Bureau 106
NIF: 400042664, RC: 02939
Tél: +257 79 092 015 / 61 182 000
Assujeti à la TVA : Oui/Non
Centre fiscal Bujumbura
Secteur d\'activités:Location des véhicules
Forme juridique : S.U'));
$pdf->SetXY(80, 45);
$pdf->MultiCell(70,7,utf8_decode('IDENTIFICATION DU CLIENT
Nom : '.utf8_decode($clients['NOM'].' '.$clients['PRENOM']).'
Adresse : '.utf8_decode($clients['ADRESSE']).'
Assujeti à la TVA : Oui/Non
Tél: '.utf8_decode($clients['TEL']).'
Email : '.utf8_decode($clients['EMAIL']).''));
$pdf->SetXY(150, 45);
$pdf->MultiCell(50,7,utf8_decode('DETAILS
Date : '.$datefacturation.'
'.$pro.'
'.$boncommande.''));

$pdf->Ln(48);

// En-tête
$pdf->SetFont('Arial','B',12);
$pdf->Cell(45,10,utf8_decode('Période'),1);
$pdf->Cell(40,10,'Type',1);
$pdf->Cell(40,10,'Destination',1);
$pdf->Cell(20,10,'Plaque',1);
$pdf->Cell(10,10,'QT',1);
$pdf->Cell(12,10,'PU',1);
$pdf->Cell(24,10,'PVTHTVA',1);
$pdf->Ln();

// Données

$criter='location_details.LOCATION_ID="'.$locationid.'"';
$datas=$this->Model->getRequete('SELECT location_details.`LOCATION_ID`,veh_marque.DESCRIPTION MARQUE,veh_modele.DESCRIPTION MODEL,vehicule.PLAQUE,location_details.DEBUT,location_details.FIN,location_details.DESTINATION,location_details.PRIX,location.MONTANT_TOTAL FROM location_details JOIN `location` ON location.LOCATION_ID=location_details.LOCATION_ID JOIN vehicule ON vehicule.VEHICULE_ID=location_details.VEHICULE_ID JOIN veh_marque ON veh_marque.MARQUE_ID=vehicule.MARQUE_ID JOIN veh_modele ON veh_modele.MODELE_ID=vehicule.MODELE_ID WHERE '.$criter.'');
$MONTANT=0;
foreach ($datas as $val)
{
    //calcul du montant total
$date1 = new DateTime($val['DEBUT']);
$date2 = new DateTime($val['FIN']);
$interval = $date1->diff($date2);
$numberOfDays = ($interval->days)+1;

//FONCTION QUI ENLEVE LES WEEKEND
$workingDays = $this->notifications->getWorkingDays($val['DEBUT'], $val['FIN']);
$montanttotal=$val['PRIX']*$workingDays;
$jrs=$workingDays;
if($clients['WEEKEND_INCLUS']==1)
{
  $montanttotal=$val['PRIX']*$numberOfDays;
  $jrs=$numberOfDays;
}


$pdf->SetFont('Arial','',8);
$pdf->Cell(45,10,date('d/m/Y', strtotime($val['DEBUT'])).' au '.date('d/m/Y', strtotime($val['FIN'])).' ('.$jrs.' Jrs)',1);
$pdf->Cell(40,10,$val['MARQUE'].' '.$val['MODEL'],1);
$pdf->Cell(40,10,$val['DESTINATION'],1);
$pdf->Cell(20,10,$val['PLAQUE'],1);
$pdf->Cell(10,10,'1',1);
$pdf->Cell(12,10,number_format($val['PRIX'], 0, '', ' '),1);
$pdf->Cell(24,10,number_format($montanttotal, 0, '', ' '),1);
$pdf->Ln();
$MONTANT+=$montanttotal;

}

$pdf->SetFont('Arial','',8);
$pdf->Cell(45,10,'PVT HTVA',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(20,10,'',1);
$pdf->Cell(10,10,'',1);
$pdf->Cell(12,10,'',1);
$pdf->Cell(24,10,number_format($MONTANT, 0, '', ' ').' '.$clients['DEVISE'],1);
$pdf->Ln();

$pdf->SetFont('Arial','',8);
$pdf->Cell(45,10,'TVA',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(20,10,'',1);
$pdf->Cell(10,10,'',1);
$pdf->Cell(12,10,'',1);
$pdf->Cell(24,10,'',1);
$pdf->Ln();

$pdf->SetFont('Arial','',8);
$pdf->Cell(45,10,'TOTAL TVAC',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(40,10,'',1);
$pdf->Cell(20,10,'',1);
$pdf->Cell(10,10,'',1);
$pdf->Cell(12,10,'',1);
$pdf->Cell(24,10,'',1);
$pdf->Ln();

$pdf->SetFont('Arial','B',10);
$pdf->MultiCell(180,10,utf8_decode('NB : Les non assujettis à la TVA ne remplissent pas les deux dernières lignes.'));

$money = "Fbu";
$centimes = "";
$montantEnLettres = $this->init($MONTANT, $money, $centimes);

$pdf->MultiCell(180,10,utf8_decode('Nous disons '.$montantEnLettres.''));

$pdf->MultiCell(50,10,utf8_decode('Pour G.R.L
Nom :
Poste :
Signature '));

$pdf->SetXY(140, 240);
$pdf->MultiCell(50,10,utf8_decode('Fait à Bujumura, le ..../..../.....'));

$pdf->Ln(6);
$pdf->SetFont('Arial','I',7);
// $pdf->MultiCell(250,10,utf8_decode('COMPTE BANCAIRE: BCB: 20002-13111.00101180895.87, IBB: 20003-18101-000004242-01-95, BANCOBU: 200002-11101.0753102010153, ECOBANK: 20007-38125023659
//                                                                                                                      SITE WEB : generalrental.bi'));

$pdf->SetY(-15);
$pdf->SetFont('Arial','I',6);
//$pdf->Cell(0,10,'Page '.$pdf->PageNo().'',0,0,'C');
// Output PDF
$pdf->Output();
}
}

?>