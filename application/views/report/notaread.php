

<style>

body {
  background: rgb(204,204,204); 
}
page[size="A4"] {
  background: white;
  width: 21cm;
  height: 29.7cm;
  display: block;
  margin: 0 auto;
  margin-bottom: 0.5cm;
  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}
@media print {
  body, page[size="A4"] {
    margin: 0;
    box-shadow: 0;
  }
}



@media print {
  body * {
    visibility: hidden;
  }

  .page-head{
    display: none;
  }
  #section-to-print, #section-to-print * {
    visibility: visible;
  }
  #section-to-print {
   margin: 0;
   padding: 0;
    box-shadow: 0;
    position: center;
   
  }
}


#tabel
{
font-size:12px;
border-collapse:collapse;
}
#tabel  td
{
padding-left:1px;
border: 1px solid black;
}
</style>


  <div id='section-to-print'>

<center>
<table style='width:550px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>

  <!-- <img style="max-width: 50px; max-height: 50px" src="<?php echo base_url('uploads/setting_toko_logo/'.$toko->logo_img) ?>"  title="Klik untuk perbesar gambar" alt="image">  -->
   
  <td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
    <span style='font-size:12pt'><b><?php echo $toko->nama_toko?></b></span>
    </br>
    <?php echo $toko->alamat_toko?>
    </br>
    Telp : <?php echo $toko->telepon_toko?>
  </td>
  <td style='vertical-align:top' width='30%' align='left'>
    <b><span style='font-size:12pt'>FAKTUR PENJUALAN</span></b></br>
    No Trans. : <?= $transaksi->no_transaksi?></br>
    Tanggal : <?= convertDate(substr($transaksi->tgl_transaksi,0,10))?></br>
  </td>
</table>

<table style='width:550px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>
  <td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
    Nama Pelanggan : <?php echo $pelanggan->nama?></br>
    Alamat : <?php echo $pelanggan->alamat?>
  </td>
  <td style='vertical-align:top' width='30%' align='left'>
    No Telp : <?php echo $pelanggan->telepon?>
  </td>
</table>

<table cellspacing='0' style='width:550px; font-size:8pt; font-family:calibri;  border-collapse: collapse;' border='1'> 
  <tr align='center'>
    <td width='10%'>Kode Barang</td>
    <td width='20%'>Nama Barang</td>
    <td width='13%'>Harga</td>
    <td width='4%'>Qty</td>
    <td width='7%'>Discount</td>
    <td width='13%'>Total Harga</td>
  </tr>
  <?php 
    $subtotalarray=[];

   foreach ($transaksi_detail as $k) { 
      $subtotalarray[]=$k->subtotal;

    ?>
    <tr>
    <td><?= $k->master_barang_id?></td>
    <td><?= $k->nm_barang?></td>
    <td  style='text-align:right'> Rp. <?= idr($k->harga)?></td>
    <td  style='text-align:center'><?= $k->jml?></td>
    <td  style='text-align:right'>Rp. 0,00</td>
    <td style='text-align:right'>Rp. <?= idr($k->subtotal)?></td>
  </tr>
    
  <?php } ?>
 
 
  <tr>
    <td colspan = '5'><div style='text-align:right'>Total Yang Harus Di Bayar Adalah : </div></td>
    <td style='text-align:right'>Rp. <?= idr(array_sum($subtotalarray)); ?></td>
  </tr>
  <tr>
    <td colspan = '6'><div style='text-align:right'>Terbilang : <?= terbilang(array_sum($subtotalarray))?> Rupiah</div></td>
  </tr>
  <tr>
    <td colspan = '5'><div style='text-align:right'>Cash : </div></td>
    <td style='text-align:right'>Rp. <?= idr($transaksi->bayar) ?></td>
  </tr>
  <tr>
    <td colspan = '5'><div style='text-align:right'>Kembalian : </div></td><td style='text-align:right'>Rp. <?= idr($transaksi->kembali) ?></td>
  </tr>

</table>
 
<table style=' font-size:7pt;' >
  <tr>
    <td  align='center' width="25%">Diterima Oleh,</br></br><u>(............) </u> </td>
    <td width="25%" ></td>
    <td align='center' width="25%">TTD,</br></br><u>(...........)</u> </td>
  </tr>
</table>
</center>

</div>


<script>
$(document).ready(function(){

      window.print();
      setTimeout("closePrintView()", 3000);
      window.close();
      // window.location.href = 'your page';

});

  function closePrintView() {
        document.location.href = '<?= $this->areaUrl.'read/'.$id_transaksi ?>';
    }
  
</script>