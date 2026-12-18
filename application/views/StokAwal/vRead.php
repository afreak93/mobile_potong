<section class='content'>
    <div class='row'>
        <div class='col-xs-12'>
            <div class='portlet light'>
                <div class='portlet-title'>
                    <div class='caption'>
                        <?php echo btnBack() ?>
                        <span class='caption-subject bold'></span>
                    </div>
                    <div class="actions">
                        <?php echo btnEdit($row->id_master_harga_satuan) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <?php
                            $master_barang_id = $row->master_barang_id;
                            if (!empty($master_barang_id)) 
                            {
                                $master_barang_id_name = $this->masterBarangModel->get($master_barang_id)->{$this->masterBarangModel->label};
                            }
                            else
                            {
                                $master_barang_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Master Barang</td>
                            <td><?php echo $master_barang_id_name; ?></td>
                        </tr>
                        <?php
                            $satuan_id = $row->satuan_id;
                            if (!empty($satuan_id)) 
                            {
                                $satuan_id_name = $this->satuanModel->get($satuan_id)->{$this->satuanModel->label};
                            }
                            else
                            {
                                $satuan_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Satuan</td>
                            <td><?php echo $satuan_id_name; ?></td>
                        </tr>
                        <?php
                            $master_group_id = $row->master_group_id;
                            if (!empty($master_group_id)) 
                            {
                                $master_group_id_name = $this->masterGroupHargaModel->get($master_group_id)->{$this->masterGroupHargaModel->label};
                            }
                            else
                            {
                                $master_group_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Master Group</td>
                            <td><?php echo $master_group_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Harga</td>
                            <td><?php echo $row->harga; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>