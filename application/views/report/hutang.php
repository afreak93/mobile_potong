<section class='content'>
 
        <div class='col-md-12'>
            <div class='portlet light portlet-fit portlet-datatable bordered'>
                <div class='portlet-title'>
                    <div class="caption font-dark">
                        <span class="caption-subject bold uppercase"> 
                        </span>
                    </div>
                    <div class="actions">
                       
                    </div>
                </div>
                <div class='portlet-body'>
                    <div class='table-container'>
                        <div class="col-md-9">
                        <form class="form-horizontal" id="form-mutasi" name="fmutasi">

                            <div class="row">
                               <div class="col-md-12"> 
                                    <label class="col-md-4 control-label">Suplier</label>
                                    <div class="col-md-3">
                                        <select name="suplier" class="form-control select2">
                                           <option value="">Semua</option>
                                           <?php foreach ($suplier as $k) { ?>

                                               <option value="<?= $k->nm_suplier ?>"><?= $k->nm_suplier ?></option>
                                           <?php } ?>
                                        </select>
                                    </div>
                                </div> 
                            </div>
                            </br>
                            <div class="row">
                               <div class="col-md-12"> 
                                    <label class="col-md-4 control-label">Keterangan</label>
                                    <div class="col-md-3">
                                        <select name="ket" class="form-control ">
                                            <option value="">Semua</option>
                                            <option value="JatuhTempo">Jatuh Tempo</option>
                                        </select>
                                    </div>
                                </div> 
                            </div>
                          
                            <br>
                            <div class="row">
                                <div class="col-md-12"> 
                                    <label class="col-md-5 control-label"></label>
                                    <div class="col-md-2">
                                        <button class="btn green btn-outline btn-circle"><i class="icon-magnifier"></i> Tampilkan</button>
                                    </div>
                                </div>  
                            </div>
                        </form>
                        </div>

                        <div class="col-md-3">
                                     <div class="note note-success">
                                        <h2 class="block"> Rp.  <b id="total"></b></h2>  
                                    </div>
                                </div> 
                    </div>
                    <br> <br>

                    
                    <div>

                      
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr role="row" class="heading" id="tableHeader">
                                    <th width="20%"> <center>No transaksi<center></th>
                                    <th width="15%"> <center>Tgl Transaksi<center></th>
                                    <th width="15%"> <center>Jatuh Tempo<center></th>
                                    <th width="20%"> <center>Suplier<center></th>
                                    <th width="10%"> <center>Total Piutang<center></th>
                                    <th width="10%"> <center>Total Bayar<center></th>
                                    <th width="10%"> <center>Sisa Hutang<center></th>
                                    <th width="10%"> <center>Keterangan<center></th>
                                </tr>
                            </thead>
                            <tbody id="tableRincianMutasi">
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



<script type="text/javascript">    
    $('#form-mutasi').submit(function(event) 
    {
        event.preventDefault()

        $.ajax({
            url: '<?= $this->areaUrl.'cekHutang' ?>',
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
            $.each(res.data, function(index, val) {
               
                
                var t = "<tr>"+
                            "<td>"+val.no_transaksi+"</td>"+
                            "<td>"+val.tgl_transaksi+"</td>"+
                            "<td>"+val.tgl_jatuh_tempo+"</td>"+
                            "<td>"+val.nm_suplier+"</td>"+
                            "<td align='right'>"+idr(val.total_hutang)+"</td>"+
                            "<td align='right'>"+idr(val.total_bayar)+"</td>"+
                            "<td align='right'><input type='hidden' class='subtotalrincianId' value='"+val.sisa_hutang+"'>"+idr(val.sisa_hutang)+"</td>"+
                             "<td align='center'>"+val.jatuh_tempo+"</td>"+
                           
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                  
                 
            });
            var arrRincianId = [];
                    var i            = 0;
                    $('.subtotalrincianId').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });
            $('#total').html(idr(sum(arrRincianId)));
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

    
</script>