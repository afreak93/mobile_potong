



<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
         
          
             
                  
                            <div class="portlet  box green">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-cubes"></i>Detail penjualan barang </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-scrollable">
                                        <table class="table table-striped table-bordered table-advance table-hover">
                                            <thead>
                                                <tr>
                                                    <th><center>
                                                        <i class="fa fa-briefcase"></i> Nama Barang </center> </th>
                                                    <th > <center>
                                                        <i class="fa fa-money"></i> Harga </center> </th>
                                                    <th> <center>
                                                        <i class="fa fa-shopping-cart"></i> Jumlah </center> </th>
                                                    <th> <center> <i class="fa fa-money"></i> Subtotal </center> </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php 
                                                $subtotal[]='';
                                                foreach ($pembelian as $k) {
                                                    $subtotal[]=$k->subtotal_kredit;
                                                 ?>
                                                    
                                                <tr>
                                                    <td class="highlight">
                                                        <div class="success"></div>
                                                        <a href="javascript:;"> <?= $k->nm_barang?> </a>
                                                    </td>
                                                    <td align="right"> <?= idr($k->harga_kredit)?> </td>
                                                    <td align="center"> <?= idr($k->jml_kredit)?> </td>
                                                   <td align="right"> <?= idr($k->subtotal_kredit)?> </td>
                                                </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td class="highlight" colspan="3" align="right">
                                                       
                                                        Total Penjualan 

                                                    </td>
                                                  
                                                   <td align="right" class="warning"> <?= idr(array_sum($subtotal)) ?> </td>
                                                </tr>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>  

                       
             
                <div class="modal-footer">
                    <button type="button" class="btn dark btn-outline" data-dismiss="modal">Tutup</button>
                </div>
            
            
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<script>
 
 

    $('#tujuan-modal').modal('show');
    $('.btn-add-tujuan').hide();
    $('.edit-wp').hide();


    function edit(id){
        $('.view-wp').hide();
        $('.edit-wp').show();
        $('.btn-add-tujuan').show();
        $('.btn-edit').hide();
    }

    function load_datatable() {
        table.ajax.reload(null,false);
    }
    

    $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();
        main.submitAjax($(this), {f_success:load_datatable});
    });


    // form tambah rekening

    function tambahRekening() {
        $('#tambah-rekening-modal').modal('show');
    }



    $('#form-tambah-rekening').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            beforeSend:function(){
                $('#btn-submit-rekening').button('loading')
            }
        })
        .done(function(data) {
            console.log("success");
            if (data.success) 
            {
                $('#notif-no-rekening').html('')
                $('select[name=kodeBankTujuan').val(data.rek.BankId)
                $('input[name=noRekeningTujuan').val(data.rek.NoRekeningTujuan)
                $('input[name=namaRekeningTujuan').val(data.rek.NamaRekeningTujuan)
                $('#tambah-rekening-modal').modal('hide');
            }
            else
            {
                $('#notif-no-rekening').html(data.message)
            }
        })
        .fail(function() {
            console.log("error");
        })
        .always(function() {
            $('#btn-submit-rekening').button('reset')
            console.log("complete");
        });
        
    });

 
    // plugin
    $(".mask-no-rekening").inputmask({
        "mask": "9",
        "repeat": 15,
        "greedy": false
    }); 
     $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'yyyy-mm-dd',
                autoclose: true
            });

      
    
    
</script>