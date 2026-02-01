<?php
$uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_segments = explode('/', $uri_path);
$url = $uri_segments[3];
$menu = $koneksi->menu($_SESSION['idlem'], $_SESSION['idguru']);
?>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light"><?php echo "$_SESSION[pendek]"; ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo "$_SESSION[nama]"; ?></a>
        </div>
      </div>      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
		  <li class="nav-item">
            <a href="index.php" class="nav-link<?php if($url=='index.php'){echo " active"; }?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
		  <li class="nav-item<?php if(($url=='absensi.php')or($url=='abs_kegiatan.php')or($url=='abs_dpguru.php')or($url=='abs_gurutm.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='absensi.php')or($url=='abs_kegiatan.php')or($url=='abs_dpguru.php')or($url=='abs_gurutm.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-sync"></i>
              <p>
                Absensi
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
				<a href="absensi.php" class="nav-link<?php if($url=='absensi.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Mata Pelajaran</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="abs_kegiatan.php" class="nav-link<?php if($url=='abs_kegiatan.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Kegiatan</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="abs_dpguru.php" class="nav-link<?php if($url=='abs_dpguru.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Guru Datang Pulang</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="abs_gurutm.php" class="nav-link<?php if($url=='abs_gurutm.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Guru Tidak Masuk</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="abs_dpmurid.php" class="nav-link<?php if($url=='abs_dpmurid.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Murid Telat</p>
				</a>
			 </li>			 
            </ul>
          </li>		  
		<li class="nav-item<?php if(($url=='ra_mengajar.php')or($url=='ra_mengajarku.php')or($url=='ra_kegiatanku.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='ra_mengajar.php')or($url=='ra_mengajarku.php')or($url=='ra_kegiatanku.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-sync"></i>
              <p>
                Rekap Mengajar
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
				<a href="ra_mengajar.php" class="nav-link<?php if($url=='ra_mengajar.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mapel</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="ra_mengajarku.php" class="nav-link<?php if($url=='ra_mengajarku.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mengajarku</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="ra_kegiatanku.php" class="nav-link<?php if($url=='ra_kegiatanku.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Kegiatanku</p>
				</a>
			 </li>					 
            </ul>
          </li>
		  <li class="nav-item<?php if(($url=='ra_kelas.php')or($url=='ra_mengajarkelas.php')or($url=='ra_dpmengajar.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='ra_kelas.php')or($url=='ra_mengajarkelas.php')or($url=='ra_dpmengajar.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-sync"></i>
              <p>
                Rkp Absen Kelas
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
			 <li class="nav-item">
				<a href="ra_dpmengajar.php" class="nav-link<?php if($url=='ra_dpmengajar.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mapel Hari Ini</p>
				</a>
			 </li>
              <li class="nav-item">
				<a href="ra_kelas.php" class="nav-link<?php if($url=='ra_kelas.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mapel</p>
				</a>
			 </li>			 
              <li class="nav-item">
				<a href="ra_mengajarkelas.php" class="nav-link<?php if($url=='ra_mengajarkelas.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Kehadiran Mengajar</p>
				</a>
			 </li>
			 </li>
              <li class="nav-item">
				<a href="ra_kegiatan.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Kegiatan</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="ra_rekap.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Kalender Mapel</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="#ra_rekapkegiatan.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Kegiatan</p>
				</a>
			 </li>					 
            </ul>
          </li>	
		  <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-sync"></i>
              <p>
                Rkp Absen Murid
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
				<a href="ra_hariini.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mapel Hari Ini</p>
				</a>
			 </li>
              <li class="nav-item">
				<a href="ra_mingguan.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Mapel Mingguan</p>
				</a>
			 </li>
			 </li>
              <li class="nav-item">
				<a href="ra_mengajarku.php" class="nav-link">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Abs Kegiatan</p>
				</a>
			 </li>			 				
            </ul>
          </li>		  
		<li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="nav-icon fas fa-power-off"></i>
              <p>Keluar</p>
            </a>
        </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>