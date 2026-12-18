<style type="text/css">
    .tebal {
       font-family: Tahoma, Geneva, sans-serif;
font-size: 24px;
letter-spacing: 2px;
word-spacing: 2px;
color: #000000;
font-weight: 700;
text-decoration: none;
font-style: normal;
font-variant: normal;
text-transform: none;
    }

</style>
<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Tambah Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-for" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-12 col-xs-12'>
                                <div class='form-group'>
                                  
                                  
                                    <label class='col-md-4 col-xs-2 control-label'> 
                                      <label class="mt-checkbox mt-checkbox-outline"> DOC
                                        <?php $checked = ($doc==1) ? 'checked' : ''; ?>
                                        <input type="checkbox" value="1" name="doc" <?= $checked?> />
                                          <span></span>
                                      </label>
                                    </label>
                                      
                                    
                                    <div class='col-md-2 col-xs-3'>
                                       <select name='tahun' id='tahun' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/TahunModel') ?>' required>
                                        <?php $selected = ($tahun=='') ? '' : 'selected'; ?>
                                       <option value="<?= $tahun ?>" selected="<?= $selected?>"><?= $tahun ?></option>
                                        </select>
                                    </div>
                           
                        
                                    <div class='col-md-3 col-xs-6'>
                                        <div class="input-group">
                                            <select class="form-control" name="bulan">
                                                <?php foreach ($bulan as $key=>$value) {
                                                    $selected = ($key==$bulanpilih) ? 'selected' : '';
                                                 ?>
                                                    <option value="<?= $key ?>" <?= $selected?> ><?= $value ?></option>
                                                <?php } ?>
                                            </select>
                                            <span class="input-group-btn"> 
                                                <button class="btn blue" type="submit">Tampilkan</button>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                           
                            
                        </div>

                       
              
                    </div>
            
                
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div> 


<div class="row">
        <div class="col-md-12">
            <!-- BEGIN SAMPLE TABLE PORTLET-->
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-balance-scale"></i>Laporan laba rugi  </div>
                    <div class="tools">
                        <a href="javascript:;" class="collapse"> </a>
                        <a href="#portlet-config" data-toggle="modal" class="config"> </a>
                        <a href="javascript:;" class="reload"> </a>
                        <a href="javascript:;" class="remove"> </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr>
                                 
                                    <th> </th>
                                    <th> </th>
                                    <th>  </th>
                                    <th> </th>
                                    <th> </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                  
                                    <td> Penjualan </td>
                                    <td>  </td>
                                    <td>  </td>
                                     <td>  </td>
                                    <td align="center">
                                        Rp. <?= idr($Penjualan)?>
                                    </td>
                                </tr>
                                <tr>
                              
                                    <td> Retur Penjualan </td>
                                    <td>  </td>
                                    <td> </td>
                                    <td align="center">Rp. <?= idr($ReturPenjualan)?> </td>
                                    <td></td>
                                </tr>
                                  <tr>
                              
                                    <td> </td>
                                    <td>  </td>
                                    <td> </td>
                                    <td > </td>
                                   <td align="center">(Rp. <?= idr($ReturPenjualan)?> ) </td>
                                </tr>
                                 <tr class="success tebal">
                                    
                                    <td> Penjualan bersih</td>
                                     <td> </td>
                                    <td>  </td>
                                    <td>  </td>
                                   <td align="center">Rp. <?php $pb = $Penjualan-$ReturPenjualan;
                                   echo idr($pb)?> </td>
                                </tr>
                                 <tr>
                                     
                                    <td> Harga pokok penjualan : </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                 <tr>
                                     
                                    <td> Persediaan awal barang dagangan (awal)  </td>
                               
                                    <td></td>
                                    <td></td>
                                    <td align="center">Rp. <?= idr(@$PersediaanAwal)?> </td>
                                    <td></td>
                                </tr>
                                  <tr>
                                  
                                    <td> Pembelian  </td>
                                    <td></td>
                                    <td align="center">Rp. <?php $Pbl = $Pembelian+$StokAwal; echo idr($Pbl)?> </td>  
                                    <td></td>
                                    <td></td>
                                </tr>
                                 <tr>
                                  
                                    <td> Beban angkut pembelian  </td>
                                     <td> </td>  
                                   <td align="center">Rp. <?= idr($BebanPembelian)?> </td>  
                                   <td> </td>  
                                   <td> </td>  
                                </tr>
                                <tr>
                                  
                                    <td>   </td>
                                     <td> </td>  
                                   <td align="center">Rp. <?php $bp= $Pbl+$BebanPembelian; echo idr($bp)?> </td>  
                                   <td> </td>  
                                   <td> </td>  
                                </tr>

                                <tr>   
                                     
                                    <td> Retur pembelian </td>
                                      <td align="center">Rp. <?= idr($ReturPembelian)?> </td>
                                     <td></td>
                                    <td></td>
                                     <td></td>
                                </tr>
                                 <tr>   
                                    <td></td>
                                    <td></td>
                                    <td align="center">(Rp. <?= idr($ReturPembelian)?> )</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                 <tr class="success tebal">
                                 
                                    <td> Pembelian bersih </td>
                                    <td></td> 
                                    <td></td> 
                                   <td align="center">Rp. <?php $pembelianbersih =$bp-$ReturPembelian; echo idr($pembelianbersih) ?> </td>
                                    <td></td> 
                                </tr>
                                <tr>   
                                   
                                    <td> Barang tersedia untuk dijual </td>
                                    <td>  </td>
                                    <td>  </td>
                                     <td align="center">Rp. <?php $barangTersedia = $PersediaanAwal+ $pembelianbersih; echo idr($barangTersedia) ?> </td>
                                   <td>  </td>
                                </tr>
                                  <tr>   
                                    
                                    <td> Persediaan akhir barang dagangan </td>
                                    <td> </td>
                                    <td> </td>
                                   <td align="center">(Rp. <?= idr($PersediaanAkhir)?>) </td>
                                    <td> </td>
                                </tr>

                                 <tr>   
                                    
                                    <td> Harga pokok penjualan</td>
                                     <td></td>
                                    <td></td>
                                    <td> </td>
                                    <td align="center">( Rp. <?php $HPP = $barangTersedia-$PersediaanAkhir;
                                        echo idr($HPP);
                                    ?> )</td>
                                </tr>

                                   <tr class="success tebal">  
                                    
                                    <td> Laba kotor</td>
                                    <td> </td> 
                                    <td>  </td>
                                    <td> </td>
                                    <td align="center"> Rp. <?php $LabaKotor = $pb-$HPP;
                                        echo idr($LabaKotor);
                                    ?> </td>
                                </tr>
                                   <tr>  
                                 
                                    <td> Beban usaha :</td>
                                     <td> </td> 
                                    <td>  </td>
                                    <td> </td>
                                     <td> </td>
                                    
                                </tr>

                                   <tr>   
                                    
                                    <td> Jumlah beban usaha</td>
                                      <td> </td> 
                                    <td>  </td>
                                    <td> </td>
                                     <td align="center">( Rp. <?= idr($BebanUsaha) ?> )</td>
                                </tr>

                                 <tr class="warning tebal">   
                                    
                                    <td> Laba usaha</td>
                                     <td>  </td>
                                    <td>  </td>
                                    <td>  </td>
                                   <td align="center"> Rp. <?php $LabaUsaha = $LabaKotor-$BebanUsaha; echo idr($LabaUsaha) ?> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- END SAMPLE TABLE PORTLET-->
        </div>
    </div>

