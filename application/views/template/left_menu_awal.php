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
			<li class="nav-item <?php if ($this->uri->segment(1) == 'dashboard') echo 'active' ?> ">
				<a href="<?php echo site_url('dashboard') ?>" class="nav-link">
					<i class="icon-bar-chart"></i>
                    <span class="title">Dashboard</span>
                </a>
            </li>

            <?php  if($this->group_id == 1) : ?>
            <li class="heading">
				<h3 class="uppercase">Master</h3>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Tahun') echo 'active' ?> ">
				<a href="<?php echo site_url('Tahun') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Tahun</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterSuplier') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterSuplier') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Suplier</span>
				</a>
			</li>
		<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterPelanggan') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterPelanggan') ?>" class="nav-link">
					<i class="icon-users"></i>
					<span class="title">Pelanggan</span>
				</a>
			</li> 
			<!-- <li class="nav-item <?php if ($this->uri->segment(1) == 'Satuan') echo 'active' ?> ">
				<a href="<?php echo site_url('Satuan') ?>" class="nav-link">
					<i class="icon-tag"></i> 
					 <span class="title"> Satuan</span>
				</a>
			</li> -->

			<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterBarang') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterBarang') ?>" class="nav-link">
					<i class="icon-cubes fa fa-cubes"></i> 
					 <span class="title"> Barang</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterBarangDoc') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterBarangDoc') ?>" class="nav-link">
					<i class="icon-cubes fa fa-cubes"></i> 
					 <span class="title"> Barang DOC</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterGroupHarga') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterGroupHarga') ?>" class="nav-link">
					<i class="icon-list"></i> 
					 <span class="title"> Group Harga</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'MasterHargaSatuan') echo 'active' ?> ">
				<a href="<?php echo site_url('MasterHargaSatuan') ?>" class="nav-link">
					<i class="icon-credit-card"></i> 
					 <span class="title">Harga Barang</span>
				</a>
			</li>

			<?php endif ?>
			
			
			<li class="heading">
				<h3 class="uppercase">Transaksi</h3>
			</li>
			<?php if ($this->group_id == 1) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'StokAwal') echo 'active' ?> ">
				<a href="<?php echo site_url('StokAwal') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Stok Awal</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'pembelian') echo 'active' ?> ">
				<a href="<?php echo site_url('pembelian/create') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Pembelian</span>
				</a>
			</li>
			<?php endif ?>

			<li class="nav-item <?php if ($this->uri->segment(1) == 'penjualan') echo 'active' ?> ">
				<a href="<?php echo site_url('penjualan/create') ?>" class="nav-link">
					<i class="icon-list"></i>
					<span class="title">Penjualan</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'beban') echo 'active' ?> ">
				<a href="<?php echo site_url('beban') ?>" class="nav-link">
					<i class="fa fa-list-alt"></i>
					<span class="title">Beban Pengeluaran</span>
				</a>
			</li>
				<li class="nav-item <?php if ($this->uri->segment(1) == 'setoran') echo 'active' ?> ">
				<a href="<?php echo site_url('setoran') ?>" class="nav-link">
					<i class="fa fa-list-alt"></i>
					<span class="title">Setoran uang kas</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'PenutupanKas') echo 'active' ?> ">
				<a href="<?php echo site_url('PenutupanKas') ?>" class="nav-link">
					<i class="fa fa-get-pocket"></i>
					<span class="title">Penutupan kas </span>
				</a>
			</li>

			 
	
			<?php if ($this->group_id == 1 ) : ?>
			<li class="heading">
				<h3 class="uppercase">Retur Transaksi</h3>
			</li>
			<?php endif ?>
			<?php if ($this->group_id == 1) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'ReturPembelian') echo 'active' ?> ">
				<a href="<?php echo site_url('ReturPembelian') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Pembelian</span>
				</a>
			</li>
			<?php endif ?>

			<?php if ($this->group_id == 1 ) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'ReturPenjualan') echo 'active' ?> ">
				<a href="<?php echo site_url('ReturPenjualan') ?>" class="nav-link">
					<i class="icon-list"></i>
					<span class="title">Penjualan</span>
				</a>
			</li>
			<?php endif ?>
		
			
			<?php if ($this->group_id == 1 ) : ?>
			<li class="heading">
				<h3 class="uppercase">Hutang/Piutang</h3>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'HutangSuplier') echo 'active' ?> ">
				<a href="<?php echo site_url('HutangSuplier') ?>" class="nav-link">
					<i class="icon-home"></i>
					<span class="title">Hutang Suplier</span>
				</a>
			</li>
		   <?php endif ?>
		   <?php if ($this->group_id == 1 || $this->group_id == 2) : ?>
			
			<li class="nav-item <?php if ($this->uri->segment(1) == 'PiutangPelanggan') echo 'active' ?> ">
				<a href="<?php echo site_url('PiutangPelanggan') ?>" class="nav-link">
					<i class="icon-list"></i>
					<span class="title">Piutang Pelanggan</span>
				</a>
			</li>
			 <?php endif ?>
		

			<?php if ($this->group_id == 1 || $this->group_id == 2) : ?>
				<li class="heading">
					<h3 class="uppercase">Laporan</h3>
				</li>
				<li class="nav-item <?php if ($this->uri->segment(1) == 'VStokBarang') echo 'active' ?> ">
					<a href="<?php echo site_url('VStokBarang') ?>" class="nav-link">
						<i class="icon-cubes fa fa-cubes"></i> 
						 <span class="title">Lap. Stok Barang</span>
					</a>
				</li>
			<?php endif; ?>
			<?php if ($this->group_id == 1) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Labarugi') echo 'active' ?> ">
				<a href="<?php echo site_url('Labarugi') ?>" class="nav-link">
					<i class="icon-cubes fa fa-balance-scale"></i> 
					 <span class="title">Lap. Laba rugi</span>
				</a>
			</li>
			
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Lappembelian') echo 'active' ?> ">
				<a href="<?php echo site_url('Lappembelian') ?>" class="nav-link">
					<i class="icon-login"></i>
					<span class="title">Lap. Pembelian</span>
				</a>
			</li>	
			<?php endif; ?>
			<?php if ($this->group_id == 1 || $this->group_id == 2) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Lappenjualan') echo 'active' ?> ">
				<a href="<?php echo site_url('Lappenjualan') ?>" class="nav-link">
					<i class="icon-logout"></i>
					<span class="title">Lap. Penjualan</span>
				</a>
			</li>
			<?php endif; ?>
			<?php if ($this->group_id == 1 ) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Laphutang') echo 'active' ?> ">
				<a href="<?php echo site_url('Laphutang') ?>" class="nav-link">
					<i class="icon-logout"></i>
					<span class="title">Lap. Hutang</span>
				</a>
			</li>
			<?php endif; ?>
				<?php if ($this->group_id == 1 || $this->group_id == 2) : ?>
				<li class="nav-item <?php if ($this->uri->segment(1) == 'Lappiutang') echo 'active' ?> ">
				<a href="<?php echo site_url('Lappiutang') ?>" class="nav-link">
					<i class="icon-logout"></i>
					<span class="title">Lap. Piutang</span>
				</a>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(2) == 'LapKas') echo 'active' ?> ">
				<a href="<?php echo site_url('Lapkas') ?>" class="nav-link">
					<i class="icon-logout"></i>
					<span class="title">Lap. Kas</span>
				</a>
			</li>	
			<?php endif ?>

			<?php if ($this->group_id == 1) : ?>
			<li class="heading">
				<h3 class="uppercase">Pengaturan</h3>
			</li>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Page') echo 'active' ?> ">
				<a href="<?php echo site_url('Page') ?>" class="nav-link">
					<i class="icon-settings"></i>
					<span class="title">Halaman</span>
				</a>
			</li>
			<?php endif ?>

			<li class="heading">
				<h3 class="uppercase">Akun</h3>
			</li>
			<?php if ($this->group_id == 1) : ?>
			<li class="nav-item <?php if ($this->uri->segment(1) == 'Users') echo 'active' ?> ">
				<a href="<?php echo site_url('Users') ?>" class="nav-link">
					<i class="icon-users"></i>
					<span class="title">Operator</span>
				</a>
			</li>
			<?php endif ?>
            <li class="nav-item <?php if ($this->uri->segment(1) == 'UbahKataSandi') echo 'active' ?> ">
				<a href="<?php echo site_url('UbahKataSandi') ?>" class="nav-link">
					<i class="icon-key"></i>
                    <span class="title">Ubah Kata Sandi</span>
                </a>
            </li>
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
