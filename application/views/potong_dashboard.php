
                        <!-- END PAGE HEADER-->
                        <div class="row widget-row">
                         
                            <a href="<?php echo site_url('dashboard/DashboardPotongHutang') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Hutang suplier</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-purple icon-screen-desktop hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlhtgpembelian->ttlhutang)  ?>"><?= idr($ttlhtgpembelian->ttlhutang)  ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                      
                            <a href="<?php echo site_url('dashboard/DashboardPotongPiutang') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Piutang pelanggan</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-blue icon-users hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlhtgpenjualan->ttlhutang)  ?>"><?= idr($ttlhtgpenjualan->ttlhutang)  ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                     
                    
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik Tonasi Penjualan Bulanan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="ChartTonBulanan"></canvas>
                                    </div>
                                </div>
                            </div>
                              <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik Tonasi Pembelian Bulanan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="ChartBeliTonBulanan"></canvas>
                                    </div>
                                </div>
                            </div>
                           
                        </div>

              
       <?php
    $bulan_jual_ton= "";
    $jualtonperbulan=null;
    if($jualton){
    foreach ($jualton as $item)
    {
        $bln=convertMonth($item->bulan);
        $bulan_jual_ton .= "'$bln'". ", ";
        $jum=$item->jumlah_ton;
        $jualtonperbulan .= "$jum". ", ";
    }
    }

    ?>

    <?php
    $bulan_beli_ton= "";
    $belitonperbulan=null;
    if($beliton){
    foreach ($beliton as $item)
    {
        $bln=convertMonth($item->bulan);
        $bulan_beli_ton .= "'$bln'". ", ";
        $jum=$item->jumlah_ton_beli;
        $belitonperbulan .= "$jum". ", ";
    }
    }

    ?>
                  
                      
                     


<script>


    var ctton = document.getElementById('ChartTonBulanan').getContext('2d');
    var chart = new Chart(ctton, {
        // The type of chart we want to create
        type: 'bar',
        // The data for our dataset
        data: {
            labels: [<?php echo $bulan_jual_ton; ?>],
            datasets: [{
                label:' ',
                backgroundColor: [
                    'rgba(57, 90, 254, 1)', 
                    'rgba(234, 57, 254, 0.86)', 
                    'rgba(175, 254, 57, 1)',
                    'rgba(254, 139, 57, 0.86)',
                    'rgba(57, 254, 201, 0.86)',
                    'rgba(208, 254, 57, 0.86)',
                    'rgba(254, 57, 57, 0.85)',
                    'rgba(254, 251, 57, 0.85)',
                    'rgba(162, 47, 68, 1)',
                    'rgba(57, 254, 136, 0.85)',
                    'rgba(174, 104, 248, 1)',
                    'rgba(23, 37, 100, 0.9)'
                    ],
                borderColor: ['rgb(255, 99, 132)'],
                data: [<?php echo $jualtonperbulan; ?>],
            }]
        },
        // Configuration options go here
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero:true
                    }
                }]
            }
        }
    });

     var ctbeli = document.getElementById('ChartBeliTonBulanan').getContext('2d');
    var chart = new Chart(ctbeli, {
        // The type of chart we want to create
        type: 'bar',
        // The data for our dataset
        data: {
            labels: [<?php echo $bulan_beli_ton; ?>],
            datasets: [{
                label:' ',
                backgroundColor: [
                    'rgba(57, 90, 254, 1)', 
                    'rgba(234, 57, 254, 0.86)', 
                    'rgba(175, 254, 57, 1)',
                    'rgba(254, 139, 57, 0.86)',
                    'rgba(57, 254, 201, 0.86)',
                    'rgba(208, 254, 57, 0.86)',
                    'rgba(254, 57, 57, 0.85)',
                    'rgba(254, 251, 57, 0.85)',
                    'rgba(162, 47, 68, 1)',
                    'rgba(57, 254, 136, 0.85)',
                    'rgba(174, 104, 248, 1)',
                    'rgba(23, 37, 100, 0.9)'
                    ],
                borderColor: ['rgb(255, 99, 132)'],
                data: [<?php echo $belitonperbulan; ?>]
            }]
        },
        // Configuration options go here
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero:true
                    }
                }]
            }
        }
    });

  
</script>

<script src="<?php echo base_url('assets/global/plugins/counterup/jquery.waypoints.min.js') ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/global/plugins/counterup/jquery.counterup.min.js') ?>  " type="text/javascript"></script>
                
              


         
  
     
  

