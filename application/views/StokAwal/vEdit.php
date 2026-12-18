<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Edit Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Master Barang <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $master_barang_id = $row->master_barang_id;
                                            $master_barang_id_name = '';                                            
                                            if (!empty($master_barang_id))
                                                $master_barang_id_name = $this->masterBarangModel->get($master_barang_id)->{$this->masterBarangModel->label};
                                        ?>
                                        <select name='master_barang_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterBarangModel') ?>'>
                                            <option value="<?php echo $master_barang_id ?>" selected="selected"><?php echo $master_barang_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Satuan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $satuan_id = $row->satuan_id;
                                            $satuan_id_name = '';                                            
                                            if (!empty($satuan_id))
                                                $satuan_id_name = $this->satuanModel->get($satuan_id)->{$this->satuanModel->label};
                                        ?>
                                        <select name='satuan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/satuanModel') ?>'>
                                            <option value="<?php echo $satuan_id ?>" selected="selected"><?php echo $satuan_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Master Group <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $master_group_id = $row->master_group_id;
                                            $master_group_id_name = '';                                            
                                            if (!empty($master_group_id))
                                                $master_group_id_name = $this->masterGroupHargaModel->get($master_group_id)->{$this->masterGroupHargaModel->label};
                                        ?>
                                        <select name='master_group_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterGroupHargaModel') ?>'>
                                            <option value="<?php echo $master_group_id ?>" selected="selected"><?php echo $master_group_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Harga <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="harga" id="harga" placeholder="Harga" value="<?php echo $row->harga ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_master_harga_satuan" value="<?php echo $id_master_harga_satuan; ?>" />
            
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline' > Simpan Perubahan  </button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                    
            </div>
        </div>
    </div>
</div>