<?php
//============================================================+
// File name   : example_050.php
// Begin       : 2009-04-09
// Last Update : 2013-05-14
//
// Description : Example 050 for TCPDF class
//               2D Barcodes
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: 2D barcodes.
 * @author Nicola Asuni
 * @since 2008-03-04
 */

class Watermark extends TCPDF {
    //Page header
    public function Header() {
        // get the current page break margin
        $bMargin = $this->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // set bacground image
        $img_file = K_PATH_IMAGES.'tcpdf_logo.jpg';
        $this->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
        // restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $this->setPageMark();
    }
}



class MYPDF extends TCPDF {

    public function Header() {
    
       
        $tahun =date('Y');
        $logo_bank_jatim = "<img src=\"assets/logo/logo-bank-jatim-merah.jpg\" width=\"110\" height=\"50\"/>";
        $logo_sumenep = "<img src=\"assets/logo/sumenep.jpg\" width=\"70\" height=\"70\"/>";
        $this->SetFont('times', 'b', 11);
        if(count($this->pages)===1){
        $isi_header="<table align=\"center\" >
                    <tr>
                        <td align=\"left\" rowspan=\"4\" width=\"15%\"> ".$logo_sumenep."</td>
                        <td align=\"center\" width=\"80%\">TOKO CHICKEN APP</td>
                        <td align=\"right\" rowspan=\"4\" width=\"5%\"></td>
                        
                    </tr>
                   
                     <tr>
                        <td align=\"center\">Jl. Kamboja No. 29 Telp. (0328) 661925 / 662905 Fax (0328) 667149</td>
                    </tr>
                     <tr>
                        <td align=\"center\">SUMENEP</td>
                    </tr>
                    
                    

                </table>";
                $this->Line(10,30,200,30);
         $this->Line(10,30.5,200,30.5);
     

//$pdf->Text(167, 59, $codeid);
        }else{
        	$isi_header="";
        }

        $this->writeHTML($isi_header, true, false, false, false, '');
        
    	
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}


// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pd = new Watermark(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Nicola Asuni');
$pdf->SetTitle('Dokumen SPOPD');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 050', PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// NOTE: 2D barcode algorithms must be implemented on 2dbarcode.php class file.

// set font
$pdf->SetFont('helvetica', '', 11);

// add a page
$pdf->AddPage();


// -- set new background ---

// get the current page break margin
$bMargin = $pdf->getBreakMargin();
// get current auto-page-break mode
$auto_page_break = $pdf->getAutoPageBreak();
// disable auto-page-break
$pdf->SetAutoPageBreak(false, 0);
// set bacground image
$img_file = K_PATH_IMAGES.'';
$pdf->Image($img_file, 170, 7, 33, 15, '', '', '', false, 300, '', false, false, 0);
// restore auto-page-break status
$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
// set the starting point for the page content
$pdf->setPageMark();


$subheader = '<br><br><br>

        <table>

            <tr>
                <td width="100%" align = "center" >LAPORAN REKAP STOK BARANG</td>
            </tr>

            '
            ;
    
$subheader .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($subheader, true, false, true, false, '');



$pdf->SetFont('times', '', 11);
$subheaderdataobjek = '<br>
        <table border="1">
            <tr>
                <td width="10%" align = "center"  >NO.</td>
                <td width="20%" align = "center"  >ID BARANG</td>
                <td width="20%" align = "center" > KD SKU </td>
                <td width="35%" align = "center" > NAMA BARANG </td>
                <td width="15%" align = "center" > STOK </td>
            </tr>
            ';
            $no=1;
            foreach($stok as $k) {
$subheaderdataobjek .= '<tr>
                <td width="10%" align = "left"> '.$no++.' </td>
                <td width="20%" align = "left"> '.$k->id_master_barang.' </td>
                <td width="20%" align = "left"> '.$k->kd_sku.' </td>
                <td width="35%" align = "left"> '.$k->nm_barang.' </td>
                <td width="15%" align = "center" > '.$k->stokbarang.' </td>
            </tr>
            ';
            }
    
$subheaderdataobjek .=        '</table>';





// print a block of text using Write()
$pdf->writeHTML($subheaderdataobjek, true, false, true, false, '');






//     $style = array(
//     'border' => 2,
//     'padding' => 'auto',
//     'fgcolor' => array(128,0,0),
//     'bgcolor' => array(255,255,64)
// );
// $codeid = '26 Desember 2019';

// // QRCODE,H : QR-CODE Best error correction
// $pdf->write2DBarcode($codeid, 'QRCODE,H', 170, 33, 25, 25, $style, 'N');



// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('stok_barang.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
