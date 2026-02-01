<?php
$uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_segments = explode('/', $uri_path);
$url = $uri_segments[2];
?>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AJHERNAK</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo "$_SESSION[namauser]"; ?></a>
        </div>
      </div>      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
		<li class="nav-item">
            <a href="index.php" class="nav-link<?php if($url=='dashboard.php'){echo " active"; }?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
        </li>
        <li class="nav-item<?php if(($url=='kelas.php')or($url=='jurusan.php')or($url=='mapel.php')or($url=='semester.php')or($url=='tapel.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='kelas.php')or($url=='jurusan.php')or($url=='mapel.php')or($url=='semester.php')or($url=='tapel.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-house-user"></i>
              <p>
                Master Sekolah
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">3</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="kelas.php" class="nav-link<?php if($url=='kelas.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-chair"></i>
				  <p>kelas</p>
				</a>
              </li>
			  <li class="nav-item">
				<a href="jurusan.php" class="nav-link<?php if($url=='jurusan.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-plane-departure"></i>
				  <p>Jurusan</p>
				</a>
			  </li>
			  <li class="nav-item">
				<a href="mapel.php" class="nav-link<?php if($url=='mapel.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-quran"></i>
				  <p>Mapel</p>
				</a>
			  </li>	 		 			  			 			  
            </ul>
        </li>
		<li class="nav-item<?php if(($url=='guru.php')or($url=='murid.php')or($url=='jabatan.php')or($url=='jabatanguru.php')or($url=='muridber.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='guru.php')or($url=='murid.php')or($url=='jabatan.php')or($url=='jabatanguru.php')or($url=='muridber.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Master User
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">3</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
				<a href="guru.php" class="nav-link<?php if($url=='guru.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-user-check"></i>
				  <p>Guru</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="jabatanguru.php" class="nav-link<?php if(($url=='jabatan.php')or($url=='jabatanguru.php')){echo " active"; }?>">
				  <i class="nav-icon fas fa-wheelchair"></i>
				  <p>Jabatan Guru</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="murid.php" class="nav-link<?php if($url=='murid.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-user-shield"></i>
				  <p>Murid</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="muridber.php" class="nav-link<?php if($url=='muridber.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-user-times"></i>
				  <p>Murid Berhenti</p>
				</a>
			 </li>			  
            </ul>
        </li>
		<li class="nav-item<?php if(($url=='aturtapel.php')or($url=='atursms.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='aturtapel.php')or($url=='atursms.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-sync"></i>
              <p>
                Pengaturan Tapel
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
				<a href="atursms.php" class="nav-link<?php if($url=='atursms.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-street-view"></i>
				  <p>Semester</p>
				</a>
			 </li>
			 <li class="nav-item">
				<a href="aturtapel.php" class="nav-link<?php if($url=='aturtapel.php'){echo " active"; }?>">
				  <i class="nav-icon fas fa-star-half-alt"></i>
				  <p>Tapel</p>
				</a>
			 </li>			 		 
            </ul>
        </li>
		<li class="nav-item<?php if(($url=='absensi.php')or($url=='absensiinfo.php')or($url=='absensitambah.php')or($url=='absensilihat.php')){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if(($url=='absensi.php')or($url=='absensiinfo.php')or($url=='absensitambah.php')or($url=='absensilihat.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-check"></i>
              <p>
                Absensi
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="absensi.php" class="nav-link<?php if(($url=='absensi.php')or($url=='absensiinfo.php')or($url=='absensitambah.php')or($url=='absensilihat.php')){echo " active"; }?>">
				<i class="nav-icon fas fa-user-edit"></i>
				<p>Absensi</p>
				</a>
		  </li>
		  <li class="nav-item">
			<a href="abs_kegiatan.php" class="nav-link<?php if(($url=='abs_kegiatan.php')){echo " active"; }?>">
				<i class="nav-icon fas fa-street-view"></i>
				<p>Absensi Kegiatan</p>
            </a>
		   </li>			 		 
          </ul>
        </li>		 
		  <li class="nav-item">
			<a href="kelasnaik.php" class="nav-link<?php if($url=='kelasnaik.php'){echo " active"; }?>">
			  <i class="nav-icon fas fa-sort-numeric-up-alt"></i>
			  <p>Kenaikan Kelas</p>
			</a>
		  </li>			 
		  <li class="nav-item">
            <a href="closing.php" class="nav-link<?php if(($url=='closing.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-vote-yea"></i>
              <p>Closingan</p>
            </a>
          </li>
		  <li class="nav-item">
            <a href="akses.php" class="nav-link<?php if(($url=='akses.php')or($url=='aksestambah.php')){echo " active"; }?>">
              <i class="nav-icon fas fa-universal-access"></i>
              <p>Hak Akses Menu</p>
            </a>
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