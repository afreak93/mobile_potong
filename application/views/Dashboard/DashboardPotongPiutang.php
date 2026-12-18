<div class="row">
    <div class="col-lg-6 col-xs-12 col-sm-12">
        <div class="portlet light ">
            <div class="portlet-title">
                <div class="caption caption-md">
                     <?php echo btnBack() ?>
                    <i class="icon-bar-chart font-dark hide"></i>
                    <span class="caption-subject font-dark bold uppercase">Laporan piutang pelanggan</span>
                    <span class="caption-helper"></span>
                </div>

                <div class="actions">
                      <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline blue" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                </div>
            </div>
            <div class="portlet-body">
                <div class="panel-group accordion" id="accordion3">
                    <div class="panel panel-default">
                        <div id="collapse_filter" class="panel-collapse collapse">       
                            <div class="panel-body">             
                                <div class="row">
                                    <div class="form-group form-horizontal filter">
                                        <div class="col-md-12"> 
                                            <div class="form-group">
                                                <label class="col-md-3 control-label">Nama Pelanggan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="fsearch">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <button class="btn btn-sm blue btn-outline btn-circle filter-submit pull-right"> <i class="fa fa-search fa-lg"></i> Cari</button> </div>
                                            <div class="col-md-6 no-space">
                                                <button class="btn btn-sm red btn-outline btn-circle filter-cancel pull-left"> <i class="fa fa-refresh fa-lg"></i> Reset</button> </div>
                                        </div>
                                    </div>  
                                </div>  
                            </div>  
                        </div>
                    </div>
                </div>
                <table class="table table-bordered table-hover" id="tableMasterBarang">
                    <thead>
                        <tr role="row" class="heading" id="tableHeader">
                            <th width="30%"> Nama Pelanggan </th>
                            <th width="30%"> Total hutang </th>
                            <th width="2%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                    </table>
                                    
            </div>
        </div>
    </div>
                           
</div>

<div id="modal-detail-penjualan"></div>

<script>

     var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableMasterBarang"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Dashboard/getDatatableDashboardPotongPiutang/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
            "columnDefs" : [
                {
                    targets :[2],
                    className : 'dt-body-center',
                    orderable : true
                },
                {
                    targets :[1],
                    className : 'dt-body-right',
                    orderable : true
                }

            ]
        }
    });

    function tambah(referenceId) 
    {
        $('#modal-detail-penjualan').load('<?= $this->areaUrlPotongPiutang."viewDetailPiutangLain" ?>',{ referenceId:referenceId,[csrfName]:csrfHash  } , function(){});

    }
</script>