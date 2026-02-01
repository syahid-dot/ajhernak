<?php
$uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_segments = explode('/', $uri_path);
$url = $uri_segments[2];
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
		<?php
		if (is_array($menu) || is_object($menu)){
		foreach($menu as $row){
			$detail = $koneksi->menusub($row['id_menu'], $_SESSION['idlem'], $_SESSION['idguru']);		
			$jml = $koneksi->menujml($row['id_menu'], $_SESSION['idlem'], $_SESSION['idguru']);		
			if(is_null($detail)){
			$hakx = $koneksi->hakx($url);
			$hkx = isset($hakx['id_menu']) ? $hakx['id_menu'] : '';
		?>
			<li class="nav-item">
				<a href="<?php echo"$row[link]"; ?>" class="nav-link<?php if($hkx==$row['id_menu']){echo " active"; }?>">
				  <i class="nav-icon <?php echo"$row[icon]"; ?>"></i>
				  <p><?php echo"$row[nama_utama]"; ?></p>
				</a>
			</li>
		<?php
			}else{
			$haky = $koneksi->haky($url);
			$idm = isset($haky['id_menu']) ? $haky['id_menu'] : '';
			$ids = isset($haky['id_sub']) ? $haky['id_sub'] : '';
		?>
        <li class="nav-item<?php if($idm==$row['id_menu']){echo " menu-open"; }?>">
            <a href="#" class="nav-link<?php if($idm==$row['id_menu']){echo " active"; }?>">
              <i class="nav-icon <?php echo"$row[icon]"; ?>"></i>
              <p>
                <?php echo"$row[nama_utama]"; ?>
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right"><?php echo"$jml[jml]"; ?></span>
              </p>
            </a>
		<?php
		foreach($detail as $rows){
		?>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo"$rows[link]"; ?>" class="nav-link<?php if($ids==$rows['id_sub']) {echo " active"; }?>">
                  <i class="fas fa-circle nav-icon"></i>
                  <p><?php echo"$rows[nama_submenu]"; ?></p>
                </a>
              </li>			  			               
            </ul>
		<?php
				}
		?>
        </li> 		
		<?php			
			}
		}
		}
		?>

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