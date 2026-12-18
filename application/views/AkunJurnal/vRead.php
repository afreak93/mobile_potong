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
                        <?php echo btnEdit($row->id_akun_jurnal) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Id Trx</td>
                            <td><?php echo $row->id_trx; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Transaksi</td>
                            <td><?php echo $row->tgl_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Account</td>
                            <td><?php echo $row->account; ?></td>
                        </tr>
                        <tr>
                            <td>Debet</td>
                            <td><?php echo $row->debet; ?></td>
                        </tr>
                        <tr>
                            <td>Kredit</td>
                            <td><?php echo $row->kredit; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>