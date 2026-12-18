
                   
                  
                    <!-- BEGIN PAGE BASE CONTENT -->
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Begin: life time stats -->
                            <div class="portlet light portlet-fit portlet-datatable bordered">
                               
                                <div class="portlet-body">
                                    <div class="tabbable-line">
                                        <ul class="nav nav-tabs nav-tabs-lg">
                                            <li class="active">
                                                <a href="#tab_1" data-toggle="tab" onclick="load_harian()"> Harian </a>
                                            </li>
                                            <li>
                                                <a href="#tab_2" data-toggle="tab" onclick="load_bulanan()"> Bulanan
                                                    <!-- <span class="badge badge-success">4</span> -->
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#tab_3" data-toggle="tab" onclick="load_tahunan()"> Tahunan </a>
                                            </li>
                                            
                                        </ul>
                                        <div class="tab-content">
                                            <div id="isitab"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End: life time stats -->
                        </div>
                    </div>
                    <!-- END PAGE BASE CONTENT -->
             
          
        
<script>

    load_harian();

    function load_harian() 
    {
        $('#isitab').load('<?= $this->areaUrl."getPageIsiTabHarian" ?>',{ <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>" } , function(){});
    }


    function load_bulanan() 
    {
        $('#isitab').load('<?= $this->areaUrl."getPageIsiTabBulanan" ?>',{ <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>" } , function(){});
    }

    function load_tahunan() 
    {
        $('#isitab').load('<?= $this->areaUrl."getPageIsiTabTahunan" ?>',{ <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>" } , function(){});
    }


    

</script>
      
 
