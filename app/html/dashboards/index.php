<?php
require_once("../configure_first.php");

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title><?php echo $header["dashboard"];?></title>

		<!-- BEGIN META -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="keywords" content="your,keywords">
		<meta name="description" content="Short explanation about this website">
		<!-- END META -->

		<!-- BEGIN STYLESHEETS -->
		<link href='http://fonts.googleapis.com/css?family=Roboto:300italic,400italic,300,400,500,700,900' rel='stylesheet' type='text/css'/>
		<link type="text/css" rel="stylesheet" href="../../assets/css/theme-default/bootstrap.css?1422792965" />
		<link type="text/css" rel="stylesheet" href="../../assets/css/theme-default/materialadmin.css?1425466319" />
		<link type="text/css" rel="stylesheet" href="../../assets/css/theme-default/font-awesome.min.css?1422529194" />
		<link type="text/css" rel="stylesheet" href="../../assets/css/theme-default/material-design-iconic-font.min.css?1421434286" />
		<link type="text/css" rel="stylesheet" href="../../assets/css/theme-default/libs/summernote/summernote.css?1425218701" />
		<!-- END STYLESHEETS -->

		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
		<script type="text/javascript" src="../../assets/js/libs/utils/html5shiv.js?1403934957"></script>
		<script type="text/javascript" src="../../assets/js/libs/utils/respond.min.js?1403934956"></script>
		<![endif]-->
	</head>
	<body class="menubar-hoverable header-fixed ">
		<?php if(isset($_GET["UploadMedia"]) || isset($_GET["ChooseMedia"])) {}else{ ?>
			<!-- BEGIN HEADER-->
			<header id="header" >
				<div class="headerbar">
					<!-- Brand and toggle get grouped for better mobile display -->
					<div class="headerbar-left">
						<ul class="header-nav header-nav-options">
							<li class="header-nav-brand" >
								<div class="brand-holder">
									<a href="dashboard">
										<span class="text-lg text-bold text-primary"><?php echo $project["name"];?></span>
									</a>
								</div>
							</li>
							<li>
								<a class="btn btn-icon-toggle menubar-toggle" data-toggle="menubar" href="javascript:void(0);">
									<i class="fa fa-bars"></i>
								</a>
							</li>
						</ul>
					</div>
					<!-- Collect the nav links, forms, and other content for toggling -->
					<div class="headerbar-right">
						<ul class="header-nav header-nav-profile">
							<li class="dropdown">
								<a href="javascript:void(0);" class="dropdown-toggle ink-reaction" data-toggle="dropdown">
									<img src="../../assets/img/Favicon.png" alt="" />
									<span class="profile-info">
										<?php echo $_SESSION["user_fullname"];?>
										<small><?php echo $_SESSION["user-profile"];?></small>
									</span>
								</a>
								<ul class="dropdown-menu animation-dock">
									<li class="dropdown-header">Users</li>
									<li><a href="../../../" target="blank">Show Website</a></li>
									<li><a href="?ChangePassword">Change Password</a></li>
									<li><a href="dashboard">Configuration</a></li>
									<li class="divider"></li>
									<li><a href="../locked/index.php"><i class="fa fa-fw fa-lock"></i> Lock</a></li>
									<li><a href="../logout/index.php"><i class="fa fa-fw fa-power-off text-danger"></i> Logout</a></li>
								</ul><!--end .dropdown-menu -->
							</li><!--end .dropdown -->
						</ul><!--end .header-nav-profile -->
					</div><!--end #header-navbar-collapse -->
				</div>
			</header>
			<!-- END HEADER-->
		<?php } ?>

		<!-- BEGIN BASE-->
		<div id="base">

			<!-- BEGIN OFFCANVAS LEFT -->
			<div class="offcanvas">
			</div><!--end .offcanvas-->
			<!-- END OFFCANVAS LEFT -->

			<?php
			if(isset($_GET["AllContent"])) include("AllContent.inc.php");
			else if(isset($_GET["AddContent"])) include("AddContent.inc.php");
			else if(isset($_GET["AddContentChannel"])) include("AddContentChannel.inc.php");
			else if(isset($_GET["AllContentChannel"])) include("AllContentChannel.inc.php");
			else if(isset($_GET["AllPages"])) include("AllPages.inc.php");
			else if(isset($_GET["AddNew"])) include("AddNew.inc.php");
			else if(isset($_GET["AllCategory"])) include("AllCategory.inc.php");
			else if(isset($_GET["AddNewCategory"])) include("AddNewCategory.inc.php");
			else if(isset($_GET["Upload"])) include("Upload.inc.php");
			else if(isset($_GET["ChooseMedia"])) include("ChooseMedia.inc.php");
			else if(isset($_GET["UploadMedia"])) include("UploadMedia.inc.php");
			else if(isset($_GET["UploadMediaX"])) include("UploadMediaX.inc.php");
			else if(isset($_GET["Library"])) include("Library.inc.php");
			else if(isset($_GET["Manage"])) include("Manage.inc.php");
			else if(isset($_GET["AddUser"])) include("AddUser.inc.php");
			else if(isset($_GET["ChangePassword"])) include("ChangePassword.inc.php");
			else if(isset($_GET["RekapAbsensi"])) include("RekapAbsensi.inc.php");
			else if(isset($_GET["InputAbsensi"])) include("InputAbsensi.inc.php");
			else include("main.inc.php");
			?>

			<?php if(isset($_GET["UploadMediaX"]) || isset($_GET["UploadMedia"]) || isset($_GET["ChooseMedia"])) {}else{ ?>
				<!-- BEGIN MENUBAR-->
				<div id="menubar" class="menubar-inverse">
					<div class="menubar-fixed-panel">
						<div>
							<a class="btn btn-icon-toggle btn-default menubar-toggle" data-toggle="menubar" href="javascript:void(0);">
								<i class="fa fa-bars"></i>
							</a>
						</div>
						<div class="expanded">
							<a href="dashboard">
								<span class="text-lg text-bold text-primary "><?php echo $project["name"];?></span>
							</a>
						</div>
					</div>
					<div class="menubar-scroll-panel">

						<!-- BEGIN MAIN MENU -->
						<ul id="main-menu" class="gui-controls">

							<!-- BEGIN DASHBOARD -->
							<li>
								<a href="dashboard" >
									<div class="gui-icon"><i class="md md-home"></i></div>
									<span class="title">Beranda</span>
								</a>
							</li><!--end /menu-li -->

							<!-- BEGIN EMAIL -->
							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="fa fa-puzzle-piece fa-fw"></i></div>
									<span class="title">Tipe Dokumen</span>
								</a>
								<!--start submenu -->
								<ul>
									<?php
										$query="select * from web_content_page where active = 1 order by page_create asc";
										$ViewData=sAllData($query);
										
										for($a=0,$b=count($ViewData);$a<$b;$a++) {
									?>
										<li><a href="dashboard?AllContent&page_id=<?php echo MyIdEncode($ViewData[$a]["page_id"]);?>" <?php if((isset($_GET["AddContent"]) && isset($_GET["page_id"]) && $_GET["page_id"] == MyIdEncode($ViewData[$a]["page_id"])) || (isset($_GET["page_id"]) && $_GET["page_id"] == MyIdEncode($ViewData[$a]["page_id"]) && isset($_GET["AllContent"]))) echo "class=\"active\"";?>><span class="title"><?php echo $ViewData[$a]["page_title"];?></span></a></li>
									<?php } ?>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="fa fa-puzzle-piece fa-fw"></i></div>
									<span class="title">Pilih Kategori</span>
								</a>
								<!--start submenu -->
								<ul>
									<?php
										$query="select * from web_content_category where active = 1 order by concat_create asc";
										$ViewData=sAllData($query);
										
										for($a=0,$b=count($ViewData);$a<$b;$a++) {
									?>
										<li><a href="dashboard?AllContentChannel&concat_id=<?php echo MyIdEncode($ViewData[$a]["concat_id"]);?>" <?php if((isset($_GET["AddContentChannel"]) && isset($_GET["concat_id"]) && $_GET["concat_id"] == MyIdEncode($ViewData[$a]["concat_id"])) || (isset($_GET["concat_id"]) && $_GET["concat_id"] == MyIdEncode($ViewData[$a]["concat_id"]) && isset($_GET["AllContentChannel"]))) echo "class=\"active\"";?>><span class="title"><?php echo $ViewData[$a]["concat_title"];?></span></a></li>
									<?php } ?>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<!-- END EMAIL -->

							<!-- BEGIN DASHBOARD -->
							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="md md-web"></i></div>
									<span class="title">Dokumen</span>
								</a>
								<!--start submenu -->
								<ul>
									<li><a href="dashboard?AllPages" <?php if(isset($_GET["AllPages"])) echo "class=\"active\"";?>><span class="title">Semua Dokumen</span></a></li>
									<li><a href="dashboard?AddNew" <?php if(isset($_GET["AddNew"])) echo "class=\"active\"";?>><span class="title">Tambah Baru</span></a></li>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="md md-assignment"></i></div>
									<span class="title">Kategori</span>
								</a>
								<!--start submenu -->
								<ul>
									<li><a href="dashboard?AllCategory" <?php if(isset($_GET["AllCategory"])) echo "class=\"active\"";?>><span class="title">Semua Kategori</span></a></li>
									<li><a href="dashboard?AddNewCategory" <?php if(isset($_GET["AddNewCategory"])) echo "class=\"active\"";?>><span class="title">Tambah Baru</span></a></li>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="md md-add-to-photos"></i></div>
									<span class="title">Media</span>
								</a>
								<!--start submenu -->
								<ul>
									<li><a href="dashboard?Library" <?php if(isset($_GET["Library"])) echo "class=\"active\"";?>><span class="title">Semua Media</span></a></li>
									<li><a href="dashboard?Upload" <?php if(isset($_GET["Upload"])) echo "class=\"active\"";?>><span class="title">Upload</span></a></li>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->

							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="md md-done"></i></div>
									<span class="title">Absensi Mahasiswa</span>
								</a>
								<!--start submenu -->
								<ul>
									<li><a href="dashboard?InputAbsensi" <?php if(isset($_GET["InputAbsensi"])) echo "class=\"active\"";?>><span class="title">Input Absensi</span></a></li>
									<li><a href="dashboard?RekapAbsensi" <?php if(isset($_GET["RekapAbsensi"])) echo "class=\"active\"";?>><span class="title">Rekap Absensi</span></a></li>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<!-- END DASHBOARD -->

							<li class="gui-folder">
								<a>
									<div class="gui-icon"><i class="md md-person"></i></div>
									<span class="title">Users</span>
								</a>
								<!--start submenu -->
								<ul>
									<li><a href="dashboard?Manage" <?php if(isset($_GET["Manage"])) echo "class=\"active\"";?>><span class="title">Semua Data</span></a></li>
									<li><a href="dashboard?AddUser" <?php if(isset($_GET["AddUser"])) echo "class=\"active\"";?>><span class="title">Tambah User</span></a></li>
								</ul><!--end /submenu -->
							</li><!--end /menu-li -->
							<!-- END DASHBOARD -->

						</ul><!--end .main-menu -->
						<!-- END MAIN MENU -->

						<div class="menubar-foot-panel">
							<small class="no-linebreak hidden-folded">
								<span class="opacity-75">Copyright &copy; 2022</span> <strong><?php echo $project["name"];?></strong>
							</small>
						</div>
					</div><!--end .menubar-scroll-panel-->
				</div><!--end #menubar-->
				<!-- END MENUBAR -->
			<?php } ?>

		</div><!--end #base-->
		<!-- END BASE -->

		<!-- BEGIN JAVASCRIPT -->
		<script src="../../assets/js/libs/jquery/jquery-1.11.2.min.js"></script>
		<script src="../../assets/js/libs/jquery/jquery-migrate-1.2.1.min.js"></script>
		<script src="../../assets/js/libs/bootstrap/bootstrap.min.js"></script>
		<script src="../../assets/js/libs/spin.js/spin.min.js"></script>
		<script src="../../assets/js/libs/autosize/jquery.autosize.min.js"></script>
		<script src="../../assets/js/libs/nanoscroller/jquery.nanoscroller.min.js"></script>
		<script src="../../assets/js/libs/ckeditor/ckeditor.js"></script>
		<script src="../../assets/js/libs/ckeditor/adapters/jquery.js"></script>
		<script src="../../assets/js/libs/summernote/summernote.min.js"></script>
		<script src="../../assets/js/core/source/App.js"></script>
		<script src="../../assets/js/core/source/AppNavigation.js"></script>
		<script src="../../assets/js/core/source/AppOffcanvas.js"></script>
		<script src="../../assets/js/core/source/AppCard.js"></script>
		<script src="../../assets/js/core/source/AppForm.js"></script>
		<script src="../../assets/js/core/source/AppNavSearch.js"></script>
		<script src="../../assets/js/core/source/AppVendor.js"></script>
		<script src="../../assets/js/core/demo/Demo.js"></script>
		<script src="../../assets/js/core/demo/DemoFormEditors.js"></script>
		<!-- END JAVASCRIPT -->

	</body>
</html>
