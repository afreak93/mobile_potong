<style type="text/css" media="screen">
    .page-sidebar{
        



  position:fixed;

 

  

  

    }   
</style>

<div class="page-sidebar-wrapper">
	<!-- BEGIN SIDEBAR -->
	<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
	<!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
	<div class="page-sidebar navbar-collapse collapse">
		<!-- BEGIN SIDEBAR MENU -->
		<!-- DOC: Apply "page-sidebar-menu-light" class right after "page-sidebar-menu" to enable light sidebar menu style(without borders) -->
		<!-- DOC: Apply "page-sidebar-menu-hover-submenu" class right after "page-sidebar-menu" to enable hoverable(hover vs accordion) sub menu mode -->
		<!-- DOC: Apply "page-sidebar-menu-closed" class right after "page-sidebar-menu" to collapse("page-sidebar-closed" class must be applied to the body element) the sidebar sub menu mode -->
		<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
		<!-- DOC: Set data-keep-expand="true" to keep the submenues expanded -->
		<!-- DOC: Set data-auto-speed="200" to adjust the sub menu slide up/down speed -->
		<?php $page_sidebar_menu_closed = ($this->input->cookie('sidebar_closed')) ? 'page-sidebar-menu-closed' : '' ; ?>
		<?php  ?>

		<ul class="page-sidebar-menu <?php echo $page_sidebar_menu_closed ?> " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
			<li class="heading">
                <h3 class="uppercase">Modul Aplikasi</h3>
            </li>
            <li class="nav-item  ">
                <?= form_dropdown('gantiModul', @$modulDD, $this->jwt->modul,'class="form-control select2 input-xs" id="gantiModul"'); ?>

            </li>

			<?php
			 foreach ($this->menus as $m) {
			 	$active_main = ($this->router->fetch_class()==$m->link) ? 'active open' : '' ;
			  ?>
				<?php $submenu = $this->menuModel->getsubmenu($m->id_menu,$this->jwt->group_id); 
					if($submenu->num_rows() > 0) {
						$subId = $this->menuModel->getParent($this->router->fetch_class());
						$active_tag = ($subId==$m->id_menu) ? 'active open' : '';
				?>
				<li class="nav-item <?= $active_tag ?>">
                            <a href="javascript:;" class="nav-link nav-toggle">
                                <i class="<?= $m->icon ?>"></i>
                                <span class="title"><?= $m->nama_menu ?></span>
                                <span class="selected"></span>
                                <span class="arrow open"></span>
                            </a>
                            <ul class="sub-menu">
                            <?php foreach ($submenu->result() as $sub) { 
                            	$active_main = ($this->router->fetch_class()==$sub->link) ? 'active open' : '' ;
                            	?>
                                <li class="nav-item <?= $active_main ?> ">
                                    <a href="<?php echo site_url($sub->link)  ?>" class="nav-link ">
                                        <span class="title"><?= $sub->nama_menu?> </span>
                                    </a>
                                </li>
                             <?php } ?>
                                
                            </ul>
             </li> 

				<?php } else { ?>
					<li class="nav-item <?= $active_main ?> ">
                    	<a href="<?php echo site_url($m->link) ?>" class="nav-link ">
                        	<i class="<?= $m->icon?>"></i>
                            <span class="title"><?= $m->nama_menu?></span>
                        </a>
                    </li>
             	<?php } ?>
             <?php } ?>

			
            <li class="nav-item  ">
				<a href="<?php echo site_url('auth/logout') ?>" class="nav-link ">
					<i class="icon-logout"></i>
                    <span class="title">Keluar</span>
                </a>
            </li>

		</ul>

		<!-- END SIDEBAR MENU -->
	</div>
	<!-- END SIDEBAR -->
</div>

<script>
        

    $('#gantiModul').change(function(event) {
        console.log($(this).val());
        
        $.post('<?= site_url('auth/gantiModul') ?>', {modulId: $(this).val(),[csrfName]:csrfHash }, function(data, textStatus, xhr) {
            if(data.success == true)
            {
                console.log('success');
                window.location.href ="<?php echo site_url('dashboard') ?>";
            }
        });
    });
</script>
