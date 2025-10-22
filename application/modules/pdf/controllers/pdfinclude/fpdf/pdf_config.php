<?php


class pdf_config extends mc_table
{
function Header()
{

   //Put the watermark
  // include 'PDF_Rotate.php';
  // if (condition) {
  //   # code...
  // }
   

$this->SetFont('Arial','B',8);
   
    //$this->Image(''.base_url().'upload/banderole/socar.jpeg',35,5,30);
        $urlpass = base_url();
        $elementspas = explode("/", $urlpass);
       $nouveau_urlpass = null ;
        $indicepass = sizeof($elementspas);
        for ($i = 0; $i < ($indicepass - 2); $i++) {
            $nouveau_urlpass .=$elementspas[$i] . '/';
        }
    // $this->Image(''.$nouveau_urlpass.'upload/imageslogo.jpeg',15,5,30,30);
    // $this->Ln(4); 
    // $this->Cell(190,5,utf8_decode('BUSINESS INSURANCE & REINSURANCE COMPANY S.A'),0,1,'C');
    // $this->SetFont('Arial','',8);
    // $this->Cell(190,5,utf8_decode('Entreprise régie par le code des assurances du Burundi'),0,1,'C');
    // $this->Cell(190,5,utf8_decode('Boulevard de l\'indépendance N 9, Immeuble The White Stone,'),0,1,'C');
    // $this->Cell(190,5,utf8_decode('Email info@bicvie.com / Tel 22 28 94 - 68 20 10 00 / Web : www.bicvie.com'),0,1,'C');
    
    
    
    // $this->Cell(80,5,'D\'ASSURANCES ET DE REASSURANCE VIE S.A',0,0,'C');
    
    // Saut de ligne
    // $this->Ln(20);
    // $this->SetY(45);
    
    // $this->Line(40,50,40, 280);
}
// Pied de page
// function Footer()
// {
//     // Positionnement à 1,5 cm du bas
//     $this->SetY(-20);
//     // Police Arial italique 8
//     $this->SetFont('Arial','I',8);
//     // Numéro de page
//     $this->Cell(0,10,$this->PageNo(),0,0,'C');
    
    
//  $this->Image(''.base_url().'upload/banderole/grandlogo.jpg',10,280,220);
// }

function Footer(){
  $this->SetY(-10);
  $this->SetFont('Arial','',6);
  $this->Cell(190,0,'',1,1,'C');
  $urlpass = base_url();
        $elementspas = explode("/", $urlpass);
       $nouveau_urlpass = null ;
        $indicepass = sizeof($elementspas);
        for ($i = 0; $i < ($indicepass - 2); $i++) {
            $nouveau_urlpass .=$elementspas[$i] . '/';
        }
        $this->Image(''.$nouveau_urlpass.'upload/footers.png',10,280,190,10);
  // $this->Cell(190,5,utf8_decode(strtoupper('nos comptes: ecobank 38125022813/ bancobu: 18849620101-82/crdb : 0152807083700/sopec: 1010100e0000450101/mecalpha: 30010020890159/ ucode:4397')),0,1,'C');
  // $this->Cell(190,5,utf8_decode('Site Web: www.bic.bi/, Email: info@bic.bi'),0,1,'C');
  // $user=$this->session->userdata('SOCAR_UTILISATEUR_EMAIL');
  // $this->Cell(190,5,utf8_decode('Cpte:'),0,1,'C');
  
}

}

?>