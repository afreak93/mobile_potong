<div class="row">
    <div class="col-lg-12 col-xs-12 col-sm-12">
        <div class="portlet light ">
            <div class="portlet-title">
                <div class="caption caption-md">
                     <?php echo btnBack() ?>
                    <i class="icon-bar-chart font-dark hide"></i>
                    <span class="caption-subject font-dark bold uppercase">Laporan Pembelian Barang Non DOC</span>
                    <span class="caption-helper"></span>
                </div>

                <div class="actions">
                	<div class="form-group form-horizontal filter">
                            <div class="form-group">
                            	<select name="suplier" class="form-control form-filter-radio select2-ajax" data-url='<?php echo site_url('form/dd/MasterSuplierModel') ?>'>
								</select>    
                            </div>
                	</div>
                	
                    <div class="btn-group btn-group-devided" data-toggle="buttons">


                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm active">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option1" value="ton">Ton</label>
                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option2" value="sak">Sak</label>
                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option2" value="nominal" >Nominal</label>
                    </div>
                </div>
            </div>
            <div class="portlet-body">
                <table class="table table-bordered table-hover" id="tableMasterBarang">
                    <thead>
                        <tr role="row" class="heading" id="tableHeader">
                            <th > Nama Barang </th>
                                <th> Januari</th>
                                <th> Februari</th>
                                <th> Maret </th>
                                <th> April</th>
                                <th> Mei</th>
                                <th> Juni</th>
                                <th> Juli</th>
                                <th> Agustus</th>
                                <th> September</th>
                                <th> Oktober</th>
                                <th> November</th>
                                <th> Desember</th>
                                <th width="3%">Total</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                    </table>
                                    
            </div>
        </div>
    </div>
                           
</div>


<script>

     var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableMasterBarang"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Dashboard/getDatatableDashboardPembelian/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
            "columnDefs" : [
                {
                    targets :[1,2,3,4,5,6,7,8,9,10,11,12,13],
                    className : 'dt-body-center',
                    orderable : true
                }

            ]
        }
    });
</script>