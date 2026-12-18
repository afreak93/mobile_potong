<!DOCTYPE html>
<html lang="en" >
 
<head>
 
  <meta charset="UTF-8">
  <title><?= $toko->nama_toko ?></title>
 
  <style>
@media print {
    .page-break { display: block; page-break-before: always; }
}

#invoice-POS {

  padding: 0mm;
  margin: 0 auto;
  width: 92mm;
  font-family: "Lucida Console", "Courier New", monospace;
}
#invoice-POS ::selection {
  background: #f31544;
  color: #FFF;
}
#invoice-POS ::moz-selection {
  background: #f31544;
  color: #FFF;
}
#invoice-POS h1 {
  font-size: 1.5em;
  color: #222;
}
#invoice-POS h2 {
  font-size: 1.2em;
}
#invoice-POS h3 {
  font-size: 1em;
  font-weight: 300;
  
}
#invoice-POS h4 {
  font-size: .8em;
  font-weight: 300;
  
}
#invoice-POS p {
  font-size: .9em;
  color: #666;
  
}
#invoice-POS #top, #invoice-POS #mid, #invoice-POS #bot {
  /* Targets all id with 'col-' */
  border-bottom: 1px ;
    border-bottom-style: dotted;
}

#invoice-POS #midtop{
  /* Targets all id with 'col-' */
   height: 25px;

}

#invoice-POS #midtopgaris{
  /* Targets all id with 'col-' */
   height: 25px;
  border-top: 1px ;
    border-top-style: dotted;
}
#invoice-POS #top {
  min-height: 0px;
}
#invoice-POS #mid {
  min-height: 80px;
}
#invoice-POS #bot {
  min-height: 50px;
}
#invoice-POS #pay {
  font-size: .9em;
  text-align: right;
}
/*#invoice-POS #top .logo {
  height: 40px;
  width: 150px;
  background: url(https://www.sistemit.com/wp-content/uploads/2020/02/SISTEMITCOM-smlest.png) no-repeat;
  background-size: 150px 40px;
}*/
#invoice-POS .clientlogo {
  float: left;
  height: 60px;
  width: 60px;
  background: url(https://www.sistemit.com/wp-content/uploads/2020/02/SISTEMITCOM-smlest.png) no-repeat;
  background-size: 60px 60px;
  border-radius: 50px;
}
#invoice-POS .info {
  display: block;
  margin-left: 0;
}
#invoice-POS .title {
  float: right;
}
#invoice-POS .title p {
  text-align: right;
}
#invoice-POS table {
  width: 100%;
  border-collapse: collapse;
}
#invoice-POS .tabletitle {
  font-size: 1.1em;
  text-align:center;
}

#invoice-POS .item {
  
  font-size: 1.2em;
}
#invoice-POS .itemtext {
  font-size: 1.1em;
}
#invoice-POS #legalcopy {
  margin-top: 5mm;
}
 
    </style>
 
  <script>
  window.console = window.console || function(t) {};
</script>
 
 
 
  <script>
  if (document.location.search.match(/type=embed/gi)) {
    window.parent.postMessage("resize", "*");
  }
</script>
 
 
</head>
 
<body translate="no" >
 
 
  <div id="invoice-POS">
 
    <center id="top">
    <!--   <div class="logo"></div> -->
      <!-- <div class="info">  -->
        <h2><?= $toko->nama_toko ?></h2>
        <h2><?= $toko->alamat_toko ?></h2>
        <h3>Telp. <?= $toko->telepon_toko ?></h3>
      <!-- </div>End Info -->
    </center><!--End InvoiceTop-->
 
 
    <div id="bot">
 
                    <div id="table">
                       <table>
                            <tr class="tabletitle" height='30px' id='mid' >
                                <td ><h4><?=  $transaksi->no_transaksi?></h4></td>
                                <td ><h4><?=  $transaksi->created_at?></h4></td>
                            </tr>
                        </table>
                        <table>
                            <tr class="tabletitle" height='35px' id="mid">
                                <td >Item</td>
                                <td >Jml</td>
                                <td >Harga</td>
                                <td >Sub Total</td>
                            </tr>
                            <?php foreach ($transaksi_detail as $k) { ?>
                            <tr class="service" height='26px'>
                                <td colspan="4"><?= $k->nm_barang?></td>
                            </tr>
                            <tr height='18px'>
                                <td ></td>
                                <td align='center'><?= $k->jml?>X</td>
                                <td align='right'><?= idr($k->harga)?></td>
                                <td align='right'><?= idr($k->subtotal)?></td>
                            </tr>
                            <?php } ?>
 
                        
                            <tr class="tabletitle" id='midtopgaris'>
                                <td colspan='2' id='pay'></td>
                                <td id='pay' >Total :</td>
                                <td id='pay' >Rp <?= idr($transaksi->total)?></td>
                            </tr>

                            <tr class="tabletitle" id='midtop'>
                                <td colspan='2' id='pay'></td>
                                <td id='pay'>Bayar :</td>
                                <td id='pay'>Rp <?= idr($transaksi->bayar)?></td>
                            </tr>


                            <tr class="tabletitle" id='midtop'>
                                <td colspan='2' id='pay'></td>
                                <td id='pay'>Kembali :</td>
                                <td id='pay'>Rp <?= idr($transaksi->kembali)?></td>
                            </tr>
 
                        </table>
                    </div><!--End Table-->
 
                    <div id="legalcopy">
                        <strong>Terimakasih Telah Berkunjung Di Toko <?= $toko->nama_toko?></strong>  Barang yang sudah dibeli tidak dapat dikembalikan.
                        
                    </div>
 
                </div><!--End InvoiceBot-->
  </div><!--End Invoice-->
 
</body>
 
</html>