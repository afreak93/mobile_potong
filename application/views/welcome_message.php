
                        <!-- END PAGE HEADER-->
                        <div class="row widget-row">
                            <?php if ($this->jwt->group_id == 1) : ?>
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Total pembelian</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green icon-bulb hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlpembelian->ttl_penjualan - $ttlpembelian->ttl_penjualan_retur)  ?>"><?= idr($ttlpembelian->ttl_penjualan - $ttlpembelian->ttl_penjualan_retur)  ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                        <?php endif;?>
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Total penjualan</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-red icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlpenjualan->ttl_penjualan - $ttlpenjualan->ttl_penjualan_retur)  ?>"><?= idr($ttlpenjualan->ttl_penjualan - $ttlpenjualan->ttl_penjualan_retur)  ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            <?php if ($this->jwt->group_id == 1) : ?>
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
                        <?php endif; ?>
                            <a href="<?php echo site_url('dashboard/DashboardPiutang') ?>">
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
                             <a href="<?php echo site_url('dashboard/DashboardPenjualan') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Total Tonasi Penjualan Pertahun</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-yellow-gold icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">TON</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $jualtontahunan->jumlah_ton ?>"><?= $jualtontahunan->jumlah_ton ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                            <a href="<?php echo site_url('dashboard/DashboardPembelian') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Total Tonasi Pembelian Pertahun</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-blue-soft icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">TON</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $belitontahunan->jumlah_ton ?>"><?= $belitontahunan->jumlah_ton ?> </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                            <a href="<?php echo site_url('dashboard/DashboardPembelianDoc') ?>">
                             <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Total Pembelian DOC Pertahun</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-grey-cascade icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">DOS</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $belidoctahunan->jumlah_dus ?>"><?= $belidoctahunan->jumlah_dus ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>

                             <a href="<?php echo site_url('dashboard/DashboardDoc') ?>">
                             <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">Panen DOC</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green-jungle icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Transaksi</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= $daftarpeternakdoc->total_panen ?>"><?= $daftarpeternakdoc->total_panen ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                        </div>

                         <div class="row ">
                            <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik Kas Flow Bulanan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="densityChart" width="600" height="160"></canvas>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                      
                        <div class="row">
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik penjualan per bulan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="myChart"></canvas>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik transaksi</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="charttransaksi"></canvas>
                                    </div>
                                </div>
                            </div>
                           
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

                    
                      
                        <div class="row">
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered">
                                    <div class="portlet-title">
                                        <div class="caption">
                                            <i class="icon-share font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Recent Activities</span>
                                        </div>
                                        <div class="actions">
                                            <div class="btn-group">
                                                <a class="btn btn-sm blue btn-outline btn-circle" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true"> Filter By
                                                    <i class="fa fa-angle-down"></i>
                                                </a>
                                                <div class="dropdown-menu hold-on-click dropdown-checkboxes pull-right">
                                                    <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" /> Finance
                                                        <span></span>
                                                    </label>
                                                    <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" checked="" /> Membership
                                                        <span></span>
                                                    </label>
                                                    <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" /> Customer Support
                                                        <span></span>
                                                    </label>
                                                    <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" checked="" /> HR
                                                        <span></span>
                                                    </label>
                                                    <label class="mt-checkbox mt-checkbox-outline">
                                                        <input type="checkbox" /> System
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <div class="scroller" style="height: 300px;" data-always-visible="1" data-rail-visible="0">
                                            <ul class="feeds">
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-info">
                                                                    <i class="fa fa-check"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 4 pending tasks.
                                                                    <span class="label label-sm label-warning "> Take action
                                                                        <i class="fa fa-share"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> Just now </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="javascript:;">
                                                        <div class="col1">
                                                            <div class="cont">
                                                                <div class="cont-col1">
                                                                    <div class="label label-sm label-success">
                                                                        <i class="fa fa-bar-chart-o"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="cont-col2">
                                                                    <div class="desc"> Finance Report for year 2013 has been released. </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col2">
                                                            <div class="date"> 20 mins </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-danger">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 5 pending membership that requires a quick review. </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 24 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-info">
                                                                    <i class="fa fa-shopping-cart"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> New order received with
                                                                    <span class="label label-sm label-success"> Reference Number: DR23923 </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 30 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-success">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 5 pending membership that requires a quick review. </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 24 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-default">
                                                                    <i class="fa fa-bell-o"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> Web server hardware needs to be upgraded.
                                                                    <span class="label label-sm label-default "> Overdue </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 2 hours </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="javascript:;">
                                                        <div class="col1">
                                                            <div class="cont">
                                                                <div class="cont-col1">
                                                                    <div class="label label-sm label-default">
                                                                        <i class="fa fa-briefcase"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="cont-col2">
                                                                    <div class="desc"> IPO Report for year 2013 has been released. </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col2">
                                                            <div class="date"> 20 mins </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-info">
                                                                    <i class="fa fa-check"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 4 pending tasks.
                                                                    <span class="label label-sm label-warning "> Take action
                                                                        <i class="fa fa-share"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> Just now </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="javascript:;">
                                                        <div class="col1">
                                                            <div class="cont">
                                                                <div class="cont-col1">
                                                                    <div class="label label-sm label-danger">
                                                                        <i class="fa fa-bar-chart-o"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="cont-col2">
                                                                    <div class="desc"> Finance Report for year 2013 has been released. </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col2">
                                                            <div class="date"> 20 mins </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-default">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 5 pending membership that requires a quick review. </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 24 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-info">
                                                                    <i class="fa fa-shopping-cart"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> New order received with
                                                                    <span class="label label-sm label-success"> Reference Number: DR23923 </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 30 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-success">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> You have 5 pending membership that requires a quick review. </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 24 mins </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont">
                                                            <div class="cont-col1">
                                                                <div class="label label-sm label-warning">
                                                                    <i class="fa fa-bell-o"></i>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc"> Web server hardware needs to be upgraded.
                                                                    <span class="label label-sm label-default "> Overdue </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date"> 2 hours </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="javascript:;">
                                                        <div class="col1">
                                                            <div class="cont">
                                                                <div class="cont-col1">
                                                                    <div class="label label-sm label-info">
                                                                        <i class="fa fa-briefcase"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="cont-col2">
                                                                    <div class="desc"> IPO Report for year 2013 has been released. </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col2">
                                                            <div class="date"> 20 mins </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="scroller-footer">
                                            <div class="btn-arrow-link pull-right">
                                                <a href="javascript:;">See All Records</a>
                                                <i class="icon-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light tasks-widget bordered">
                                    <div class="portlet-title">
                                        <div class="caption">
                                            <i class="icon-share font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Tasks</span>
                                            <span class="caption-helper">tasks summary...</span>
                                        </div>
                                        <div class="actions">
                                            <div class="btn-group">
                                                <a class="btn blue-oleo btn-circle btn-sm" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true"> More
                                                    <i class="fa fa-angle-down"></i>
                                                </a>
                                                <ul class="dropdown-menu pull-right">
                                                    <li>
                                                        <a href="javascript:;"> All Project </a>
                                                    </li>
                                                    <li class="divider"> </li>
                                                    <li>
                                                        <a href="javascript:;"> AirAsia </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:;"> Cruise </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:;"> HSBC </a>
                                                    </li>
                                                    <li class="divider"> </li>
                                                    <li>
                                                        <a href="javascript:;"> Pending
                                                            <span class="badge badge-danger"> 4 </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:;"> Completed
                                                            <span class="badge badge-success"> 12 </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:;"> Overdue
                                                            <span class="badge badge-warning"> 9 </span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <div class="task-content">
                                            <div class="scroller" style="height: 312px;" data-always-visible="1" data-rail-visible1="1">
                                                <!-- START TASK LIST -->
                                                <ul class="task-list">
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Present 2013 Year IPO Statistics at Board Meeting </span>
                                                            <span class="label label-sm label-success">Company</span>
                                                            <span class="task-bell">
                                                                <i class="fa fa-bell-o"></i>
                                                            </span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Hold An Interview for Marketing Manager Position </span>
                                                            <span class="label label-sm label-danger">Marketing</span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> AirAsia Intranet System Project Internal Meeting </span>
                                                            <span class="label label-sm label-success">AirAsia</span>
                                                            <span class="task-bell">
                                                                <i class="fa fa-bell-o"></i>
                                                            </span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Technical Management Meeting </span>
                                                            <span class="label label-sm label-warning">Company</span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Kick-off Company CRM Mobile App Development </span>
                                                            <span class="label label-sm label-info">Internal Products</span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Prepare Commercial Offer For SmartVision Website Rewamp </span>
                                                            <span class="label label-sm label-danger">SmartVision</span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Sign-Off The Comercial Agreement With AutoSmart </span>
                                                            <span class="label label-sm label-default">AutoSmart</span>
                                                            <span class="task-bell">
                                                                <i class="fa fa-bell-o"></i>
                                                            </span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group dropup">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> Company Staff Meeting </span>
                                                            <span class="label label-sm label-success">Cruise</span>
                                                            <span class="task-bell">
                                                                <i class="fa fa-bell-o"></i>
                                                            </span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group dropup">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="last-line">
                                                        <div class="task-checkbox">
                                                            <label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                                                                <input type="checkbox" class="checkboxes" value="1" />
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                        <div class="task-title">
                                                            <span class="task-title-sp"> KeenThemes Investment Discussion </span>
                                                            <span class="label label-sm label-warning">KeenThemes </span>
                                                        </div>
                                                        <div class="task-config">
                                                            <div class="task-config-btn btn-group dropup">
                                                                <a class="btn btn-sm default" href="javascript:;" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                                    <i class="fa fa-cog"></i>
                                                                    <i class="fa fa-angle-down"></i>
                                                                </a>
                                                                <ul class="dropdown-menu pull-right">
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-check"></i> Complete </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-pencil"></i> Edit </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:;">
                                                                            <i class="fa fa-trash-o"></i> Cancel </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <!-- END START TASK LIST -->
                                            </div>
                                        </div>




  <?php
    $bulan= "";
    $jumlahperbulan=null;
    if($hasil){
    foreach ($hasil as $item)
    {
        $bln=convertMonth($item->bulan);
        $bulan .= "'$bln'". ", ";
        $jum=$item->jumlah_bulanan;
        $jumlahperbulan .= "$jum". ", ";
    }
    }

    ?>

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

      <?php
    $transaksi= "";
    $jumlah=null;
    if($typetransaksi){
        foreach ($typetransaksi as $item)
        {
            $type=$item->nama_type_transaksi;
            $transaksi .= "'$type'". ", ";
            $jml=$item->ttl;
            $jumlah .= "$jml". ", ";
        }
    }
    ?>

    <?php
    $jumlahkas_pengeluaran=null;
    if($PengeluaranKasBulanan){
        foreach ($PengeluaranKasBulanan as $k)
        {
            $jml=$k->jumlah_pengeluaran;
            $jumlahkas_pengeluaran .= "$jml". ", ";
        }
    }

    $jumlahkas_penerimaan=null;
    if($PenerimaanKasBulanan){
        foreach ($PenerimaanKasBulanan as $k)
        {
            $jml=$k->jumlah_penerimaan;
            $jumlahkas_penerimaan .= "$jml". ", ";
        }
    }
    ?>



                                        <div class="task-footer">
                                            <div class="btn-arrow-link pull-right">
                                                <a href="javascript:;">See All Records</a>
                                                <i class="icon-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


<script>

var densityCanvas = document.getElementById("densityChart");

Chart.defaults.global.defaultFontFamily = "Lato";
Chart.defaults.global.defaultFontSize = 13;

var pengeluarancasflow = {
  label: 'Pengeluaran',
  data: [<?php echo $jumlahkas_pengeluaran ?>],
  backgroundColor: 'rgba(20, 142, 219, 1)',
  borderWidth: 0,
  // yAxisID: "y-pengeluaran"
};

var penerimaancasflow = {
  label: 'Penerimaan',
  data: [<?php echo $jumlahkas_penerimaan ?>],
  backgroundColor: 'rgba(236, 248, 29, 1)',
  borderWidth: 0,
  // yAxisID: "y-penerimaan"
};

var bulancasflow = {
  labels: ["Januari", "Februari", "Maret", "April", "Mie", "Juni", "Juli", "Agustus","September","Oktober","November","Desember"],
  datasets: [pengeluarancasflow, penerimaancasflow]
};

var chartOptions = {
  scales: {
    xAxes: [{
      barPercentage: 1,
      categoryPercentage: 0.7
    }],
    // yAxes: [{
    //   id: "y-pengeluaran"
    // }, {
    //   id: "y-penerimaan"
    // }]
  }
};

var barChart = new Chart(densityCanvas, {
  type: 'bar',
  data: bulancasflow,
  options: chartOptions
});






















    var ctx = document.getElementById('myChart').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'bar',
        // The data for our dataset
        data: {
            labels: [<?php echo $bulan; ?>],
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
                data: [<?php echo $jumlahperbulan; ?>]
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

      var ct = document.getElementById('charttransaksi').getContext('2d');
    var c = new Chart(ct, {
        // The type of chart we want to create
        type: 'pie',
        // The data for our dataset
        data: {
            labels: [<?php echo $transaksi; ?>],
            datasets: [{
                label:' ',
                backgroundColor: [
                    'rgba(254, 251, 57, 0.85)',
                    'rgba(162, 47, 68, 1)',
                    'rgba(57, 254, 136, 0.85)',
                    'rgba(174, 104, 248, 1)',
                    'rgba(23, 37, 100, 0.9)'
                    ],
                borderColor: ['rgb(255, 99, 132)'],
                data: [<?php echo $jumlah; ?>]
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
                
              


         
  
     
  

