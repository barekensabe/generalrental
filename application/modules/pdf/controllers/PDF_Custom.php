<?php
require('pdfinclude/fpdf/fpdf.php');

class PDF_Custom extends fpdf {
    // En-tête
    function Header() {
        $logo = 'assets/img/logo.png';
        $this->SetFont('Arial', 'B', 12);
        $this->Image($logo, 10, 10, 30, 20);
        $this->Cell(0, 10, 'Facture', 0, 1, 'C');
        $this->Ln(15);
    }

    // Pied de page
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

?>