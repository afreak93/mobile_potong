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
                                    <label class="col-md-4 control-label">Periode Tanggal</label>
                                    <div class="col-md-2">
                                        <div class="input-group input-large date-picker input-daterange">
                                            <input type="text" class="form-control" name="from" required value="<?= date('d-m-Y') ?>">
                                            <span class="input-group-addon"> sampai </span>
                                            <input type="text" class="form-control" name="to" required value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            </br>
                            <div class="row">
                               <div class="col-md-12"> 
                                    <label class="col-md-4 control-label">Keterangan</label>
                                    <div class="col-md-3">
                                        <select name="ket" class="form-control ">
                                            <option value=""></option>
                                            <option value="Cass">Cass</option>
                                            <option value="Hutang">Hutang</option>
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
                                    <th width="15%"> <center>Tanggal<center></th>
                                    <th width="20%"> <center>No transaksi<center></th>
                                    <th width="20%"> <center>Pelanggan<center></th>
                                    <th width="10%"> <center>Total Belanja<center></th>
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

<div id="modal-potongan"></div>

<script type="text/javascript">    
    $('#form-mutasi').submit(function(event) 
    {
        event.preventDefault()

        $.ajax({
            url: '<?= $this->areaUrl.'cekPenjualan' ?>',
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
                            "<td>"+val.tgl_transaksi+"</td>"+
                            "<td><a href=javascript:void(0) onClick=tambah("+val.id_transaksi+")>"+val.no_transaksi+"</a></td>"+
                            "<td>"+val.nama+"</td>"+
                            "<td align='right'><input type='hidden' class='subtotalrincianId' value='"+val.total +"'>"+idr(val.total)+"</td>"+
                            "<td align='right'>"+idr(val.total_bayar)+"</td>"+
                            "<td align='right'>"+idr(val.sisa_hutang)+"</td>"+
                             "<td align='center'>"+val.keterangan+"</td>"+
                           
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

 function tambah(referenceId) 
    {
        $('#modal-potongan').load('<?= $this->areaUrl."viewPenjualan" ?>',{ referenceId:referenceId,[csrfName]:csrfHash  } , function(){});
    }

    
</script>