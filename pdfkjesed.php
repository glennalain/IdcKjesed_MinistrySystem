<?php
require('fpdf/fpdf.php');

class PDF extends FPDF
{
    public function Header()
    {
        $this->SetFont('Courier', 'B', 10);
        $this->Write(10, utf8_decode('Iglesia de Cristo Kjésed'));
        $this->Image('img/logo.png', 180, 2, 25, 25, 'png');
        //$this->Ln(10);
        //$this->SetFont('Helvetica', 'B', 14);
        $this->Ln(10);
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Helvetica', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' / {nb}', 0, 0, 'C');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellidoPaterno = $_POST['apellido_paterno'];
    $apellidoMaterno = $_POST['apellido_materno'];
    $fechaing = $_POST['fechaing'];
    $fechanac = $_POST['fechanac'];
    // $lugarNacimiento = $_POST['naturalde'];
    $provincia = $_POST['provincia'];
    $distrito = $_POST['distrito'];
    $departamento = $_POST['departamento'];
    $ocupacion = $_POST['ocupacion'];
    $grado = $_POST['grado'];
    $civil = $_POST['civil'];
    $tipoDocumento = $_POST['tipo_documento'];
    $nrodoc = $_POST['nrodoc'];
    $email = $_POST['email'];

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage('portrait', 'letter');
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(0, 10, utf8_decode('REGISTRO DE PADRÓN DE SOCIOS'), 0, 1, 'C');
    // Columna 2 (foto)
    $pdf->SetXY(170,40); // Ajusta la posición X para la columna 2
    $pdf->Cell(35, 50, 'Foto', 1, 0, 'C');
    $pdf->SetXY(170,40);
    $pdf->Cell(34, 49, '', 1, 0, 'C');
    //Datos de Socio
    $pdf->Ln(-0);
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Nombre:', 1, 0, false);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(114, 10, utf8_decode($nombre), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Apellido Paterno:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(114, 10, utf8_decode($apellidoPaterno), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Apellido Materno:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(114, 10, utf8_decode($apellidoMaterno), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Fecha de Ingreso:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(114, 10, $fechaing, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Fecha de Nacimiento:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(114, 10, $fechanac, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(195, 10, 'LUGAR DE NACIMIENTO', 'LTRB', 0, 'C', false);
    // $pdf->SetFont('arial', '', 11);
    // $pdf->Cell(150, 10, $lugarNacimiento, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(30, 10, 'Departamento:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(40, 10, utf8_decode($departamento), 1);
    //$pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(21, 10, 'Provincia:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(44, 10, utf8_decode($provincia), 1);
    //$pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(17, 10, 'Distrito:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(43, 10, utf8_decode($distrito), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, utf8_decode('Ocupación:'), 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, utf8_decode($ocupacion), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, utf8_decode('Grado de Instrucción:'), 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, utf8_decode($grado), 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Estado Civil:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, $civil, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Tipo de Documento:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, $tipoDocumento, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, 'Nro. de Documento:', 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, $nrodoc, 1);
    $pdf->Ln();
    $pdf->SetFont('arial', 'B', 11);
    $pdf->Cell(45, 10, utf8_decode('Correo Eletrónico:'), 1);
    $pdf->SetFont('arial', '', 11);
    $pdf->Cell(150, 10, $email, 1);
    $pdf->Ln(15);
    $pdf->SetFont('arial', 'B', 11);
    //seccion de firmas
    $pdf->Cell(195, 80, '', 'LRTB', 0, 'C'); // Celda vacía para ocupar el espacio deseado
    $pdf->SetXY($pdf->GetX()-190, $pdf->GetY()+7); // Ajustar la posición Y hacia arriba
    $pdf->Cell(0,0, utf8_decode('ME COMPROMETO A CUMPLIR CON LA INSTITUCIÓN Y SUS ESTATUTOS'),0,0,'C'); // Celda con el texto centrado horizontalmente
    //huella digital
    $pdf->SetXY($pdf->GetX()-192, $pdf->GetY()+7);
    $pdf->Cell(33, 45, '', 1, 0, 'C');
    $pdf->SetFont('arial', 'B', 10);
    $pdf->SetXY($pdf->GetX()-33, $pdf->GetY()+35);
    $pdf->Cell(33, 10, 'HUELLA DIGITAL', 1, 0, 'C');
    $pdf->SetXY(100, 200);
    $pdf->Cell(55,5,'','T','C',false);
    $pdf->SetXY($pdf->GetX()+5, $pdf->GetY());
    $pdf->Cell(55,0,'FIRMA DEL ASOCIADO (A)',0,'C',false);
    $pdf->SetXY($pdf->GetX()-50, $pdf->GetY()+15);
    $pdf->Cell(55,5,'','T','C',false);
    $pdf->SetXY($pdf->GetX()+5, $pdf->GetY());
    $pdf->Cell(55,0,utf8_decode('SEC. DE ORGANIZACIÓN'),0,'C',false);
    $pdf->SetXY($pdf->GetX()+85,$pdf->GetY()-5);
    $pdf->Cell(55,5,'','T','C',false);
    $pdf->SetXY($pdf->GetX()+15, $pdf->GetY());
    $pdf->Cell(55,0,'PRESIDENTE',0,'C',false);
    $pdf->SetXY($pdf->GetX()-60,$pdf->GetY()+20);
    $pdf->Cell(55,5,'','T','C',false);
    $pdf->SetXY($pdf->GetX()+20, $pdf->GetY());
    $pdf->Cell(55,0,'FISCAL',0,'C',false);

    //$pdf->Output();
    $pdf->Output('D', 'Ficha_'.$apellidoPaterno.'_'.$apellidoMaterno.'_'.$nombre.'.pdf', true);
    exit();
}
