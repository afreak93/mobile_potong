<!DOCTYPE html>
<html lang="en" >
 
<head>
 
  <meta charset="UTF-8">
  <title><?= $toko->nama_toko ?></title>
    <style>
      @media print {
        @page {
          size: <?= $toko->lebar_struk ?>mm auto;
          margin: 0;
        }

        body {
          margin: 0;
          padding: 0;
        }

        body * {
          visibility: hidden;
        }

        .page-head {
          display: none;
        }

        #section-to-print, #section-to-print * {
          visibility: visible;
        }

        #section-to-print {
          margin: 0;
          padding: 0;
          position: absolute;
          left: 0;
          top: 0;
        }
      }

      #invoice-POS {
        width: <?= $toko->lebar_struk ?>mm;
        margin: 0 auto;
        font-family: "Lucida Console", "Courier New", monospace;
        font-size: 10px;
        line-height: 1.7;
      }

      #invoice-POS h1 {
        font-size: 13px;
        margin: 0;
      }

      #invoice-POS h2 {
        font-size: 11px;
        margin: 0;
        font-weight: normal;
      }

      #invoice-POS h3 {
        font-size: 10px;
        margin: 0;
        font-weight: normal;
      }

      #invoice-POS h4 {
        font-size: 9px;
        margin: 0;
        font-weight: normal;
      }

      #invoice-POS p {
        font-size: 9px;
        margin: 0;
      }

      #invoice-POS #top, #invoice-POS #mid, #invoice-POS #bot {
        border-bottom: 1px dotted;
        padding-bottom: 2px;
        /*margin-bottom: 4px;*/
      }

      #invoice-POS #pay {
        text-align: right;
      }

      #invoice-POS table {
        width: 100%;
        border-collapse: collapse;
        font-size: 8.5px;
      }

      #invoice-POS td {
        vertical-align: top;
      }

      #invoice-POS .item-name {
        font-weight: bold;
      }

      #invoice-POS #legalcopy {
        margin-top: 6px;
        font-size: 8.5px;
        text-align: center;
      }
      #invoice-POS #midtopgaris{
        height: 15px;
      
        border-top: 1px ;
        border-top-style: dotted;
      }
      #invoice-POS .tabletitle {
        font-size: 1.1em;
        text-align:center;
      }
      
      #invoice-POS #midtop{
        height: 15px;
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

  <div id='section-to-print'>
    <div id="invoice-POS">
      <center id="top">
        <h2><?= $toko->nama_toko ?></h2>
        <h3><?= $toko->alamat_toko ?></h3>
        <h3>Telp. <?= $toko->telepon_toko ?></h3>
      </center>

      <div id="bot">
        <div id="table">
          <table>
            <tr class="tabletitle" height='15px' id="mid">
              <td><h4><?= $transaksi->no_transaksi ?></h4></td>
              <td align="right"><h4><?= id_date(substr($transaksi->created_at,0,10))?> <?=substr($transaksi->created_at,11,8) ?></h4></td>
            </tr>
          </table>

          <table>
            <tr class="tabletitle" height='10px' id="mid">
              <td>Item</td>
              <td>Jml</td>
              <td align="right">Harga</td>
              <td align="right">Subtotal</td>
            </tr>

            <?php foreach ($transaksi_detail as $k) { ?>
              <tr height='13px'>
                <td colspan="4" class="item-name"><?= $k->nm_barang ?></td>
              </tr>
              <tr height='9px'>
                <td></td>
                <td align="center"><?= $k->jml ?>x</td>
                <td align="right"><?= idrP($k->harga) ?></td>
                <td align="right"><?= idrP($k->subtotal) ?></td>
              </tr>
            <?php } ?>

            <tr class="tabletitle"  id='midtopgaris'>
              <td ></td>
              <td align="right" id='pay'>Total:</td>
              <td colspan="2" id='pay'>Rp <?= idrP($transaksi->total) ?></td>
            </tr>

            <tr class="tabletitle" id='midtop'>
              <td ></td>
              <td align="right" id='pay'>Bayar:</td>
              <td colspan="2" id='pay'>Rp <?= idrP($transaksi->bayar) ?></td>
            </tr>

            <tr class="tabletitle" id='midtop'>
              <td ></td>
              <td align="right" id='pay'>Kembali:</td>
              <td colspan="2" id='pay'>Rp <?= idrP($transaksi->kembali) ?></td>
            </tr>
          </table>
        </div>

        <div id="legalcopy">
          <strong>Terimakasih Telah Berkunjung Di Toko <?= $toko->nama_toko ?></strong><br>
          Barang yang sudah dibeli tidak dapat dikembalikan.
        </div>
        <div id="footer-spacer"></div>
      </div>
    </div>
  </div>
 
 

  
<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pink">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
              
            </div>
            
                <div class="modal-body">       
                    <button class="btn red-pink btn-block btn-outline " onclick="cetakNota()"> <i class="fa fa-print"></i>CETAK NOTA</button>

                    <button class="btn green-jungle btn-block btn-outline sbold uppercase" onclick="kirimWa()"><i class="fa fa-phone-square"></i> KIRIM WHATSAPP</button>


                    <?php 
                    $tr = "";
                      $hrg_jual = [];
                      $pot_harga = [];
                      $subttljual = [];
                      foreach($transaksiwa as $t) {
                        $hrg_jual[] = $t->subtotaljualawal;
                        $pot_harga[] = $t->subtotalpotonganharga;
                        $subttljual[] = $t->subtotaljual;

                         $tr .= $t->nm_barang."%0A++++++++++++".$t->jumlah."x"."+++++++".idrP($t->harga_jual)."+++++++".idrP($t->subtotaljualawal)."%0A";
                        };

                      $pesan = "https://api.whatsapp.com/send/?phone=".$pelanggan->telepon."&text=Nota Online%0A++++++++++++++++".ucwords($toko->nama_toko)."%0A"."++".ucwords($toko->alamat_toko)."%0A ++++++++++++Telp+:+".$toko->telepon_toko." %0A--------------------------------------------%0A".$transaksi->no_transaksi."+++".convertDate(substr($transaksi->tgl_transaksi,0,10))."%0AItem+++++Jml++++++++Harga+++++++++Sub Total%0A".$tr."%0A--------------------------------------------%0A++++++++++++++++++Harga Jual+:+Rp.+".idrP(array_sum($hrg_jual))."%0A++++++++++++++++++++++++Diskon+:+Rp.+".idrP(array_sum($pot_harga))."%0A+++++++++++++++++++++++++++Total+:+Rp.+".idrP(array_sum($subttljual))."%0A++++++++++++++++++++++++++Bayar+:+Rp.+".idrP($transaksi->bayar)."%0A++++++++++++++++++++++Kembali+:+Rp.+".idrP($transaksi->kembali)."%0A%0ATerimakasih Telah Berkunjung Di+".$toko->nama_toko."%0ASolusi+Cantik+dan+Sehat+Untuk+Kulit+Anda.&type=phone_number&app_absent=0";
                    ?>
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark red-pink btn-outline btn-circle" onclick="closePrintView()" data-dismiss="modal">Tutup</button>
                          
                        </div>
                    </div>
            
          
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-form"></div>

<script>

   function adjustFooterSpacer() {
    const printable = document.getElementById('invoice-POS');
    const spacer = document.getElementById('footer-spacer');

    const pxToMm = px => px * 0.264583;
    const lineHeightMM = 3.5;

    const currentHeightMM = pxToMm(printable.offsetHeight);
    const targetHeightMM = Math.ceil(currentHeightMM / lineHeightMM) * lineHeightMM + 0.7;

    const additionalSpace = targetHeightMM - currentHeightMM;
    spacer.style.height = `${Math.min(additionalSpace, 0.7)}mm`;
  }

  document.addEventListener("DOMContentLoaded", adjustFooterSpacer);

$(document).ready(function(){

    $('#tujuan-modal').modal('show');

      // 
      // window.location.href = 'your page';

});

function cetakNota(){
    // Panggil penyesuaian spacer sebelum print
    adjustFooterSpacer();

    // Tunggu sedikit supaya spacer benar-benar diterapkan di DOM
    setTimeout(() => {
        window.print();
        setTimeout(closePrintView, 3000);
        window.close();
    }, 100); // jeda 100ms
}

// function cetakNota(){
//     window.print();
//     setTimeout("closePrintView()", 3000);
//     window.close();
// }

function kirimWa(){
 window.open('<?= $pesan?>');
 setTimeout("closePrintView()", 1000);
}

  function closePrintView() {
        document.location.href = '<?= $this->areaUrl ?>';
    }
  
</script>
</body>
 
</html>