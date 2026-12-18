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
                        <?php echo btnEdit($row->id_setting_toko) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nama Toko</td>
                            <td><?php echo $row->nama_toko; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat Toko</td>
                            <td><?php echo $row->alamat_toko; ?></td>
                        </tr>
                        <tr>
                            <td>Telepon Toko</td>
                            <td><?php echo $row->telepon_toko; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Pemilik</td>
                            <td><?php echo $row->nama_pemilik; ?></td>
                        </tr>
                        <?php $logo_img = (isset($row)) ? $row->logo_img : ''; ?>
                        <tr>
                            <td>Logo</td>
                            <td>
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('uploads/temp/'.$logo_img); ?>" alt="Image">
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>