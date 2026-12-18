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
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Toko</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_toko" id="nama_toko" placeholder="Nama Toko" value="<?php echo $row->nama_toko ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat Toko</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="alamat_toko" id="alamat_toko" placeholder="Alamat Toko" value="<?php echo $row->alamat_toko ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Telepon Toko</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="telepon_toko" id="telepon_toko" placeholder="Telepon Toko" value="<?php echo $row->telepon_toko ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Pemilik</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_pemilik" id="nama_pemilik" placeholder="Nama Pemilik" value="<?php echo $row->nama_pemilik ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Logo</label>
                                    <div class='col-md-9'>
                                        <?php $logo_img = $row->logo_img ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("setting_toko_Logo/".$logo_img, "thumb") ?>" alt="">
                                            </div>
                                            <div>
                                                <span class="btn blue btn-outline btn-file">
                                                    <span class="fileinput-new"> Select image </span>
                                                    <span class="fileinput-exists"> Change </span>
                                                    <input type="file" name="image" value=""> </span>
                                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Set Tgl Manual</label>
                                    <div class="col-md-9">
                                        <?php $checked= ($row->set_tgl_manual=='true') ? 'checked' : '' ?>
                                        <input type="checkbox" class="make-switch"  <?= $checked ?> data-on-color="primary" name='set_tgl_manual' value='true' data-off-color="info">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="id_setting_toko" value="<?php echo $id_setting_toko; ?>" />
            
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