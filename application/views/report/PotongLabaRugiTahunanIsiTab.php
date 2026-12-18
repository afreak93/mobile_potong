   <div class="tab-pane active" id="tab_1">
        <div class="portlet light ">
            <div class="portlet-title">
                <div class="actions">
                    <div class="btn-group btn-group-devided" data-toggle="buttons">
                        <div class="form-group form-horizontal filter">
                            <div class="form-group">
                        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="portlet-body">
                <table class="table table-bordered table-hover" id="tableHarian">
                    <thead>
                        <tr role="row" class="heading" id="tableHeader">
                            <th> Tahun </th>
                            <th> Pembelian</th>
                            <th> Mati Beli</th>
                            <th> Beban </th>
                            <th> Penjualan </th>
                            <th> Mati Jual</th>
                            <th> Untung / Rugi</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                </table>            
            </div>
        </div>
    </div>

<script>

     var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableHarian"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('PotongLabaRugi/getDatatableTahunan/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
            "columnDefs" : [
                {
                    targets :[1,2,3,4,5,6],
                    className : 'dt-body-center',
                    orderable : true
                }

            ]
        }
    });


</script>