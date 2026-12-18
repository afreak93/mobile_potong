<div class='row'>
    <div class='col-md-12 col-sm-12 col-xs-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption caption-md">
                     <?php echo btnBack() ?>
                    <i class="icon-bar-chart font-dark hide"></i>
                    <span class="caption-subject font-dark bold uppercase">Data panen doc</span>
                </div>
                <div class="actions">
                    <div class="btn-group btn-group-devided" data-toggle="buttons">
                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm active">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option1" value="pantau">pantau</label>
                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option2" value="panen">panen
                            <!-- <span class="badge badge-danger"> 2 </span> -->
                        </label>
                        <label class="btn btn-transparent blue-oleo btn-no-border btn-outline btn-circle btn-sm">
                            <input type="radio" name="jenisview" class="toggle form-filter-radio" id="option2" value="" >Semua hari
                            <!-- <span class="badge badge-danger"> 2 </span>                                -->
                        </label>
                    </div>
                </div>
            </div>
            <div class='portlet-body'>
           
                <div class='table-container'>
                    <div class="table-actions-wrapper">
                        <select class="table-group-action-input form-control input-inline input-small input-sm">
                            <option value="">Pilih</option>
                            <option value="simpan">Simpan</option>
                           
                        </select>
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableMasterBarangDoc">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th width="15%"> Nama Barang </th>
                                <th width="15%"> Jumlah Box</th>
                                <th width="15%"> Jumlah Ayam</th>
                                <th width="15%"> Usia</th>
                                <th width="38%"> Pelanggan</th>
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableMasterBarangDoc"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Dashboard/getDatatableDashboardPanenDoc/') ?>"
            },
            "order": [
                [4, "desc"]
            ]
        }
    });
</script>