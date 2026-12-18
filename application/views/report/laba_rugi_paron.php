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

  p {
 font-family: Tahoma, Geneva, sans-serif;
font-size: 14px;
letter-spacing: 2px;
word-spacing: 2px;
color: #271DDB;
font-weight: 700;
text-decoration: none;
font-style: normal;
font-variant: normal;
text-transform: uppercase;
}

</style>
<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Laporan laba rugi paron</span>
                </div>
                  <div class="actions">


                     <button class="btn btn-circle btn-outline blue tambah" id="btn-add-tujuan" onClick="tambah()" title="Tambah Peternak" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Saving..." ><i class="fa fa-lg fa-users"></i> Analisa peternak</button>
                   <!--  <?php echo btnCreate() ?> -->
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-for" class="form-horizontal"'); ?>

                    <div class='form-body'> 
                        <div class='row'>
                          <div class="col-md-3 col-xs-12">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb bg-grey-steel text-uppercase margin-bottom-10 bordered">
                                    <h2 class="widget-thumb-heading">Laba Bersih</h2>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green fa fa-money hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle hidden-xs">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $lababersih/2 ?>"><p>Rp. <?= @idr($lababersih/2) ?></p> </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                                 <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb bg-grey-steel text-uppercase margin-bottom-10 bordered">
                                    <h2 class="widget-thumb-heading">Kerugian</h2>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green fa fa-money hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle hidden-xs">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $lababersih/2 ?>"><p>Rp. <?= @idr($rugibersih) ?></p> </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                                  <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb bg-grey-steel text-uppercase margin-bottom-10 bordered">
                                    <h2 class="widget-thumb-heading">Laba bersih - kerugian</h2>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green fa fa-money hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle hidden-xs">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $lababersih/2 ?>"><p>Rp. <?= @idr(($lababersih/2)-$rugibersih) ?></p> </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                          <div class="col-md-5 col-xs-12">

                           <div class="form-group form-horizontal">
                            <div class='col-md-12 col-xs-12'>
                                <div class='form-group'>
                                        <label class="col-md-8 control-label col-xs-2">Periode Tanggal</label>
                                        <div class="col-md-4 col-xs-5">
                                            <div class="input-group input-large date-picker input-daterange">
                                              <?php $tglfrom = ($tglFrom == '') ? date('d-m-Y') : $tglFrom;
                                                $tglto = ($tglTo == '') ? date('d-m-Y') : $tglTo; 
                                              ?>
                                                <input type="text" class="form-control" name="from" required value="<?= $tglfrom ?>">
                                                <span class="input-group-addon"> s/d </span>
                                                <input type="text" class="form-control" name="to" required value="<?= $tglto ?>">
                                            </div>
                                        </div>
                                </div>
                              </div>

                              <div class="col-md-12"> 
                                   <div class="form-group"> 
                                   <label class="col-md-8 control-label col-xs-2"></label>                    
                                      <div class="icheck-inline col-md-4 col-xs-7">
                                        <?php
                                            $chkproduksi = ($chkProduksi == "") ? "" : 'checked';
                                            $chkpanen = ($chkPanen == "") ? "" : 'checked';
                                         ?>
                                          <label> 
                                            <input type="checkbox" class="icheck" value="1" name="produksi" <?= $chkproduksi ?>  /> Produksi 
                                          </label>
                                          <label> 
                                            <input type="checkbox" class="icheck" value="2" name="panen" <?= $chkpanen ?> /> Panen 
                                          </label>
                                      </div>
                                    </div>
                                </div>

                                <div class='col-md-12'>
                                    <div class='form-group'>
                                        <label class='col-md-8 control-label col-xs-2'></label>
                                        <div class='col-md-4 col-xs-7'>
                                            <select name='peternak' class='form-control select2-ajax' data-url='<?php echo site_url('Labarugiparon/ddPeternak/VTransaksiParonModel') ?>'> 
                                              <option value="<?php echo $peternakId ?>" selected="selected"><?php echo $namaPeternak ?></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="col-md-12">
                                        <button class="btn btn-sm blue btn-outline btn-circle pull-right" type="submit"> <i class="fa fa-search fa-lg"></i> Cari</button> 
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
                                      <td align="center" width="15%">Peternak</td>
                                      <td align="center" width="15%">Nama Kandang</td>
                                      <td align="center" width="10%">Tgl Produksi</td>
                                      <td align="center" width="10%">Tgl Panen</td>
                                      <td align="center" width="10%">Modal</td>
                                      <td align="center" width="10%">Panen</td>
                                      <td align="center" width="10%">Keuntungan</td>
                                      <td align="center" width="15%">Keterangan</td>
                                      <td align="center" width="5%">Aksi</td>
                                    </tr>
                            </thead>
                            <tbody>
                              <?php 
                              		$totalpeternak=[];
                              		$totalkandang=[];
                                    $totalmodal=[];
                                    $totalpanen=[];
                                    $totalkeuntungan=[];
                              foreach ($peternak as $p) { 

                              	$totalpeternak[]=$p->nama_peternak;
                              	?>
                                <tr>
                                  <td align="center"><?= strtoupper($p->nama_peternak) ?></td>
                                  <td colspan="8"></td>
                                </tr>
                                <?php foreach ($kandang as $k) { ?>
                                  <?php if($p->id_master_peternak==$k->id_master_peternak) {
                                  	$totalkandang[]= $k->nama_kandang;
                                  ?>
                                  <tr>
                                    <td align="center"></td>
                                    <td align="center"><?= $k->nama_kandang ?></td>
                                    <td colspan="7" align="center"></td>
                                  </tr>

                                  <?php 
                                   
                                    foreach ($produksi as $pk) { 
                                    

                                    $status_produksi = ($pk->status_produksi == 1) ? "<span class='label label-sm label-info'> Sedang produksi
                                                                            <i class='fa fa-share'></i>
                                                                        </span>" : "<span class='label label-sm label-success'> Panen
                                                                            <i class='fa fa-check'></i>
                                                                        </span>";

                                    ?>
                                    <?php if($k->id_master_kandang==$pk->id_master_kandang) {

                                      $totalmodal[]       = $pk->modal;
                                      $totalpanen[]       = $pk->panen;
                                      $totalkeuntungan[]  = $pk->keuntungan;
                                    ?>
                                  
                                    <tr>
                                      <td align="center"></td>
                                      <td align="center"></td>
                                      <td align="center"><?= convertDate($pk->tgl_produksi) ?></td>
                                      <td align="center"><?= convertDate($pk->tgl_panen) ?></td>
                                      <td align="right"><?= idr($pk->modal) ?></td>
                                      <td align="right"><?= idr($pk->panen) ?></td>
                                      <td align="right"><?= idr($pk->keuntungan) ?></td>
                                      <td align="center"><?= $status_produksi ?></td>
                                      <td align="center"> <a href="<?php echo site_url('Labarugiparon/cetak/'.$pk->id_kandang_produksi) ?>" target="_blank" title=""><i class="fa fa-print"></a></td>
                                    </tr>
                                    <?php } ?>
                                  <?php } ?>
                                <?php } ?>  
                              <?php } ?>
                              <?php } ?>
                               <tr>
                                    <td align="center" colspan="3"><p>Jumlah Peternak : <?= idr(count($totalpeternak)) ?> /
                                    	 Kandang : <?= idr(count($totalkandang)) ?></p></td>
                                    <td align="center" valign="middle" ><p>Total</p></td>
                                    <td align="right"><p><?= idr(array_sum($totalmodal)) ?></p></td>
                                    <td align="right"><p><?= idr(array_sum($totalpanen)) ?></p></td>
                                    <td align="right"><p><?= idr(array_sum($totalkeuntungan)) ?></p></td>
                                    <td align="center" colspan="2"><p> Laba Bersih : <?= idr(array_sum($totalkeuntungan)/2) ?></p></td>
                                   
                                  </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- END SAMPLE TABLE PORTLET-->
        </div>
    </div>


<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12 col-xs-12 col-sm-12">
          <div class="portlet light ">
            <div class="portlet-title">
                <div class="caption caption-md">
                    <i class="icon-bar-chart font-dark hide"></i>
                    <span class="caption-subject font-dark bold uppercase">Laporan Penjualan Barang</span>
                    <span class="caption-helper"></span>
                </div>

                <div class="actions">
                      <div class="btn-group">
                                                <a class="btn btn-sm blue btn-outline btn-circle" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">Filter
                                                    <i class="fa fa-angle-down"></i>
                                                </a>
                                                <div class="dropdown-menu hold-on-click dropdown-checkboxes pull-right">
                                                      <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" class="form-filter-checkbox"  name="doc[]" value="2" /> Panen
                                                          <span></span>
                                                      </label>
                                                      <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" class="form-filter-checkbox"  name="doc[]" value="1" /> Non Panen
                                                          <span></span>
                                                      </label>
                                                    
                                                   
                                                </div>
                                            </div>
               
                </div>
            </div>
            <div class="portlet-body">
              <table class="table  table-hover " id="tableMasterBarang">
                <thead>
                    <tr role="row" class="heading" id="tableHeader">

                        <th width="50%"> Nama Peternak </th>
                        <th width="25%"> Keuntungan </th>
                        <th width="25%"> Kerugian </th>
                        
                    </tr>
                </thead>
                <tbody> </tbody>
              </table>                      
            </div>
          </div>
          </div>           
        </div>
      </div>
    </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div id="modal-form"></div>

<script type="text/javascript">



     function tambah() 
    {
        $('#tujuan-modal').modal('show');
    }
    
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableMasterBarang"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Labarugiparon/getDatatableAnalisaPeternak/') ?>"
            },
            "order": [
                [1, "desc"]
            ],
            "columnDefs" : [
                {
                    targets :[1,2],
                    className : 'dt-body-center',
                    orderable : true
                }

            ]
        }
    });
</script>
