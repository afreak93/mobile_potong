<style type="text/css" media="screen">
   @media 
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

    /* Force table to not be like tables anymore */
    .content .portlet .portlet-body .tabel-mobile table { 
        display: block; 
    }

     .content .portlet .portlet-body .tabel-mobile thead{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile tbody{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile th{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile td{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile tr{ 
        display: block; 
    }
    
    /* Hide table headers (but not display: none;, for accessibility) */
   .content .portlet .portlet-body .tabel-mobile  thead tr { 
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    
  .content .portlet .portlet-body .tabel-mobile  tr { border: 1px solid #ccc; }
    
    .content .portlet .portlet-body .tabel-mobile  td { 
        /* Behave  like a "row" */
        border: none;
        border-bottom: 1px solid #eee; 
        position: relative;
        padding-left: 50%; 
        text-align: center; 
        font-size: 10px;
    }
    
    .content .portlet .portlet-body .tabel-mobile td:before { 
        /* Now like a table header */
        position: absolute;
        /* Top/left values mimic padding */
        top: 6px;
        left: 6px;
        width: 45%; 
        padding-right: 10px; 
        white-space: nowrap;
    }
    
    /*
    Label the data
    */
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(1):before { content: "Tanggal"; text-align: center ;}
 .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(2):before { content: "Uraian";text-align: center; }
  .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(3):before { content: "Akun"; text-align: center; }
   .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(4):before { content: "Penerimaan";text-align: center;  }
   .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(5):before { content: "Pengeluaran";text-align: center;  }
}

   
}
 
</style>

<section class='content'>
 
        <div class='col-md-12'>
            <div class='portlet light portlet-fit portlet-datatable bordered'>
                <div class='portlet-title'>
                    
                    <div class="caption font-dark" style="display: inline-block; ">
                        <form class="form-horizontal" id="form-mutasi" name="fmutasi">
                           <div class="input-group input-large date-picker input-daterange" style="float: left; margin: 5px;">
                                            <input type="text" class="form-control" name="from" required value="<?= date('d-m-Y') ?>">
                                            <span class="input-group-addon"> sampai </span>
                                            <input type="text" class="form-control" name="to" required value="<?= date('d-m-Y') ?>">


                                        </div>

                         <div class="input-group input-large" style="float: left; margin:5px ">
                                           <select name='kasir_id' id='pilih'  class='form-control'>
                                            <option value="" selected>Semua Operator</option>
                                            <?php foreach ($users as $k) { ?>
                                                <option value="<?= $k->id?>"><?= $k->first_name?></option>
                                            <?php } ?>
                                               
                                           </select>
                        </div>
                        <div style="float: left; margin: 5px;">
                             <button class="btn green btn-outline btn-circle"><i class="icon-magnifier"></i></button>
                        </div>  

                    </form>                     
                    </div>
                    <div class="actions">

                          <span class="badge badge-info">Rp.  <b id="total"> Periodik</b></span> 
                            <span class="badge badge-info">Rp.  <b id="totalrealtime"> Realtime</b></span>
                      
                    </div>
                </div>
                <div class='portlet-body'>
              
                    <div class="tabel-mobile">
                      
                        <table cellpadding="2px" class="table table-bordered table-hover table-striped table-responsive-sm ">
                            <thead>
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="10%"> <center>Tanggal<center></th>
                                    <th width="50%"> <center>Uraian<center></th>
                                    <th width="8%"> <center>Kas<center></th>
                                    <th width="16%"> <center>Penerimaan<center></th>
                                    <th width="16%"> <center>Pengeluaran<center></th>
                                    
                                </tr>
                            </thead>
                            <tbody id="tableRincianMutasi" class="tbl-font">
                                <tr>
                                    <td colspan="7" align="center"> <i>Tidak ada data</i></td>
                                </tr>
                            </tbody>
                        </table>
                    
                    </div>

                </div>
            </div>
        </div>

  
</section>

<div id="modal-form"></div>



<script type="text/javascript">    
    $('#form-mutasi').submit(function(event) 
    {
        event.preventDefault()

        $.ajax({
            url: '<?= $this->areaUrl.'cekKas' ?>',
            type: 'GET',
            data : $(this).serialize(),
            beforeSend: function (e) {
                App.blockUI({
                    target: '#tableRincianMutasi',
                    animate: true
                });
            }
        })
        .done(function(res) {
            console.log("success");
            $('#tableRincianMutasi').html('');
            if(res.total==null){
                $('#total').html('0');
                $('#totalrealtime').html(idr(res.totalrealtime));    
            }else{
                if(res.total < 0){
                    $('#total').html('-'+idr(Math.abs(res.total)));
                }else{
                    $('#total').html(idr(res.total));
                }
                if(res.totalrealtime<0){
                    $('#totalrealtime').html('-'+idr(Math.abs(res.totalrealtime)));
                }else{
                    $('#totalrealtime').html(idr(res.totalrealtime));    
                }
                    
            }
            
            $.each(res.data, function(index, val) {
               
                
                var t = "<tr>"+
                            "<td align='center'>"+val.tgl_transaksi+"</td>"+
                            "<td>"+val.uraian+"</td>"+
                            "<td align='center'> <span class='badge badge-warning'>"+val.account+"</span></td>"+
                            "<td align='right'><input type='hidden' class='subtotalrincianId' value='"+val.total +"'><span class='badge  badge-success'>"+idr(val.kredit)+"</span></td>"+
                            "<td align='right'><span class='badge badge-danger'>"+idr(val.debet)+"</span></td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                 
            });

          
        })
        .fail(function() {
            console.log("error");
            $('.help-block').html('terjadi kesalahan')
        })
        .always(function() {
            console.log("complete");
            App.unblockUI('#tableRincianMutasi');

        });
    })


        function sum(input){ 
             if (toString.call(input) !== "[object Array]")
                return false;
                var total =  0;
                for(var i=0;i<input.length;i++)
                  {                  
                    if(isNaN(input[i])){
                    continue;
                     }
                      total += Number(input[i]);
                   }
                 return total;
        }
    /* Fungsi formatRupiah */
function idr(angka){
        nilai = angka;
      var number_string = nilai.toString(),

                        split   = number_string.split(','),
                        sisa    = split[0].length % 3,
                        rupiah  = split[0].substr(0, sisa),
                        ribuan  = split[0].substr(sisa).match(/\d{1,3}/gi);

        
                            console.log(ribuan);
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiah += separator + ribuan.join('.');

                    }
                    if(nilai == 0){
                        return 0;
                    }else{
                        return rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;

                    }
                    
}


     function PotongModal(tipe, potongtransaksiId) 
                {
                    $('#modal-form').load('<?= $this->areaUrl."formModal" ?>',{ tipe: tipe, potongtransaksiId:potongtransaksiId,[csrfName]:csrfHash } , function(){});
                }

    
</script>