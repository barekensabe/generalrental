<?php


class PDF_CONFIG extends MC_TABLE
{
function Header()
{

   //Put the watermark
  // include 'PDF_Rotate.php';
  // if (condition) {
  //   # code...
  // }
   

$this->SetFont('Arial','B',21);
   
    // $this->Image(''.base_url().'upload/banderole/socar.jpeg',35,5,30);
    //     $urlpass = base_url();
    //     $elementspas = explode("/", $urlpass);
    //    $nouveau_urlpass = null ;
    //     $indicepass = sizeof($elementspas);
    //     for ($i = 0; $i < ($indicepass - 2); $i++) {
    //         $nouveau_urlpass .=$elementspas[$i] . '/';
    //     }
    // $this->Image(''.$nouveau_urlpass.'upload/imageslogo.jpeg',50,5,30,30);
    // // $this->Ln(7); 
    // $this->SetX(80);
    // $this->Cell(90,5,'BIC VIE S.A.',0,1,'C');
    // $this->Ln(3); 
    // $this->SetFont('Arial','',14);
    // $this->SetX(80);
    // $this->Cell(90,5,'(BUSINESS INSURANCE',0,1,'C');
    // $this->SetX(80);
    // $this->Cell(90,5,'& REINSURANCE COMPANY)',0,1,'C');
    // $this->Ln(2); 
    // $this->SetFont('Arial','',10);
    // $this->SetX(80);
    // $this->SetTextColor(0, 128, 0);
    // $this->Cell(35,5,utf8_decode('Votre'),0,0,'R');
    // $this->SetTextColor(255, 0, 0);
    // $this->Cell(17,5,utf8_decode('Assureur'),0,0,'C');
    // $this->SetTextColor(0, 128, 0);
    // $this->Cell(38,5,utf8_decode('Préféré'),0,1,'L');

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
  $this->SetY(-15);
  $this->SetFont('Arial','B',10);
  $this->Cell(190,0,'',1,1,'C');
  $this->Cell(190,5,utf8_decode('N° DE COMPTE CRDB BANK BURUNDI SA : 0152807083702 BIC VIE/PENSION'),0,1,'C');
  // $this->Cell(190,5,utf8_decode('Site Web: www.bic.bi/, Email: info@bic.bi'),0,1,'C');
  // $user=$this->session->userdata('SOCAR_UTILISATEUR_EMAIL');
  // $this->Cell(190,5,utf8_decode('Cpte:'),0,1,'C');
}

}

?>