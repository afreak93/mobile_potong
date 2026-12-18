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




class MYPDF extends TCPDF {

 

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
$pdf->SetFont('helvetica', '', 10);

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


$subheader = '

        <table>

            <tr>
                <td width="100%" align = "center" > TOKO '.strtoupper($toko->nama_toko).'</td>
            </tr>
             <tr>
                <td width="100%" align = "center" > ALAMAT '.strtoupper($toko->alamat_toko).'</td>
            </tr>
            <tr>
                <td width="100%" align = "center" > TELEPON '.strtoupper($toko->telepon_toko).'</td>
            </tr>

            '
            ;
    
$subheader .=        '</table>';
$pdf->Line(11.4,25,200,25);
$pdf->Line(11.4,26,200,26);


// print a block of text using Write()
$pdf->writeHTML($subheader, true, false, true, false, '');



$pdf->SetFont('times', '', 9);
$subheaderdataobjek = '<br>
        <table >
            <tr>
                <td width="20%" align = "left"  >Nama peternak</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.$profil->nama_peternak.' </td>

                <td width="20%" align = "left"  >Total berat panen ayam</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.idr($fcr->berat_ayam).' Kg. </td>
            </tr>
            <tr>
                <td width="20%" align = "left"  >Nama kandang</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.$profil->nama_kandang.' </td>

                 <td width="20%" align = "left"  >Total berat pakan ayam</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.idr($fcr->berat_pakan).' Kg. </td>
            </tr>
            <tr>
                <td width="20%" align = "left"  >Tanggal produksi</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.convertDate($profil->tgl_produksi).' </td>

                 <td width="20%" align = "left"  >Nilai FCR</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.idr($fcr->fcr).' </td>
            </tr>
            <tr>
                <td width="20%" align = "left"  >Jumlah ayam</td>
                <td width="1%" align = "center"  >:</td>
                <td width="20%" align = "left"  > '.idr($profil->jml_ayam).' Ekor </td>
            </tr>
            ';
         
    
$subheaderdataobjek .=        '</table>';
$pdf->writeHTML($subheaderdataobjek, true, false, true, false, '');

$subheader = '<br>
        <table >
            <tr>
                <td width="100%" align = "left"  >Modal paron</td>
            </tr>
            ';
         
    
$subheader .=        '</table>';
$pdf->writeHTML($subheader, true, false, true, false, '');





$modalparon = '<br>
        <table border="0.5" cellpadding="2">
            <tr>
                <td width="5%" align = "center"  >No.</td>
                <td width="13%" align = "center"  >Tgl Transaksi</td>
                <td width="25%" align = "center" > Nama Barang</td>
                <td width="17%" align = "center" > Harga </td>
                <td width="7%" align = "center" > Jumlah</td>
                <td width="17%" align = "center" > Subtotal</td>
                <td width="16%" align = "center" > Keterangan</td>
            </tr>
            ';
            $no=1;
            $totalmodal = array();
            if(!empty($modal)){
           
            foreach($modal as $k) {
                $totalmodal[] = $k->subtotal_debet; 
                $ket = ($k->subtotal_debet < 0) ? 'Pengembalian' : '';
$modalparon .= '<tr>
                <td width="5%" align = "left"> '.$no++.' </td>
                <td width="13%" align = "center"> '.convertDate($k->tgl_transaksi).' </td>
                <td width="25%" align = "left"> '.$k->nm_barang.' </td>
                <td width="17%" align = "right"> '.idr($k->harga_debet).' </td>
                <td width="7%" align = "center"> '.$k->jml_debet.' </td>
                <td width="17%" align = "right"> '.idr($k->subtotal_debet).' </td>
                <td width="16%" align = "center"> '.$ket.' </td>
            </tr>
            ';
            }
        }else{
$modalparon .= '<tr>
                <td width="100%" align = "center"> Tidak ada data </td>
            </tr>
            ';
            }
$modalparon .= '
            <tr>
                <td width="67%" align="center">Total</td>
                <td width="17%" align="right"> '.idr(array_sum($totalmodal)).' </td>
                <td width="16%" align = "center">  </td>
              
            </tr>
            ';
    
$modalparon .=        '</table>';






// print a block of text using Write()
$pdf->writeHTML($modalparon, true, false, true, false, '');


$headerpanen = '<br>
        <table >
            <tr>
                <td width="100%" align = "left"  >Panen paron</td>
            </tr>
            ';
         
    
$headerpanen .=        '</table>';
$pdf->writeHTML($headerpanen, true, false, true, false, '');





$modalpanen = '<br>
        <table border="0.5" cellpadding="2">
            <tr>
                <td width="5%" align = "center"  >No.</td>
                <td width="20%" align = "center"  >Tgl Transaksi</td>
                <td width="25%" align = "center" > Nama Barang</td>
                <td width="20%" align = "center" > Harga </td>
                <td width="10%" align = "center" > Jumlah</td>
                <td width="20%" align = "center" > Subtotal</td>
            </tr>
            ';
            $no=1;
            $totalpanen = array();
            if(!empty($panen)){
           
            foreach($panen as $p) {
                $totalpanen[] = $p->subtotal_kredit; 
$modalpanen .= '<tr>
                <td width="5%" align = "left"> '.$no++.' </td>
                <td width="20%" align = "center"> '.convertDate($p->tgl_transaksi).' </td>
                <td width="25%" align = "left"> '.$p->nm_barang.' </td>
                <td width="20%" align = "right"> '.idr($p->harga_kredit).' </td>
                <td width="10%" align = "center"> '.$p->jml_kredit.' </td>
                <td width="20%" align = "right"> '.idr($p->subtotal_kredit).' </td>
            </tr>
            ';
            }
        }else{
$modalpanen .= '<tr>
                <td width="100%" align = "center"> Tidak ada data </td>
            </tr>
            ';
            }
$modalpanen .= '
            <tr>
                <td width="80%" align="center">Total</td>
                <td width="20%" align="right"> '.idr(array_sum($totalpanen)).' </td>
              
            </tr>
            ';
    
$modalpanen .=        '</table>';






// print a block of text using Write()
$pdf->writeHTML($modalpanen, true, false, true, false, '');



$headertotal = '<br>
        <table >
            <tr>
                <td width="45%" align = "left"  >Laba Kotor Paron</td>
                <td width="10%" align = "left"  ></td>
                <td width="45%" align = "left"  >Laba Bersih Paron</td>
            </tr>
            ';
         
    
$headertotal .=        '</table>';
$pdf->writeHTML($headertotal, true, false, true, false, '');


$ketlbkotor = ((array_sum($totalpanen)-array_sum($totalmodal)) > 0 ) ? 'Keuntungan' : 'Kerugian';
$totlbkotor = abs((array_sum($totalpanen)-array_sum($totalmodal)));


$ketlbbersih = (((array_sum($totalpanen)-array_sum($totalmodal))/2) > 0 ) ? 'Keuntungan' : 'Keuntungan';
$totlbbersih = (((array_sum($totalpanen)-array_sum($totalmodal))/2) > 0 ) ? ((array_sum($totalpanen)-array_sum($totalmodal))/2) : '0' ;



$ket = '<br>
        <table   >
            <tr>
                <td width="10%" align = "left"  >Modal Paron</td>
                <td width="1%" align = "center" >: </td>
                <td width="25%" align = "right" >  '.idr(array_sum($totalmodal)).'</td>
                  <td width="27.2%" align = "right"  > '.$ketlbbersih .'</td>
                <td width="2%" align = "center" >: </td>
                <td width="20%" align = "right" > Rp. '.idr($totlbbersih). '</td>
              
            </tr>
             <tr>
                <td width="10%" align = "left"  >Panen Paron</td>
                <td width="1%" align = "center" >: </td>
                <td width="25%" align = "right" >  '.idr(array_sum($totalpanen)).'</td>
              
            </tr>
             <tr>
                <td width="10%" align = "left"  >'.$ketlbkotor.'</td>
                <td width="1%" align = "center" >: </td>
                <td width="25%" align = "right" > Rp. '.idr($totlbkotor). '</td>
              
            </tr>
            ';
           
    
$ket .=        '</table>';




// print a block of text using Write()
$pdf->writeHTML($ket, true, false, true, false, '');





    $style = array(
   
    'padding' => 'auto',
    'fgcolor' => array(128,0,0)
    
);
$codeid = 'TOKO CHICKEN APP';

$y = $pdf->getY();
$qr= $y-15;

// QRCODE,H : QR-CODE Best error correction
$pdf->write2DBarcode($codeid, 'QRCODE,H', 180, $qr, 15, 15, $style, 'N');



// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('stok_barang.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
