<?php
require_once("../configure_first.php");
$username = $_SESSION["user-nama"];
if(isset($_POST["Login"]) && $username && $_POST["input-password"]) {

	$query = "select * from user_login where upper(user_name) = upper('".$username."') and upper(user_pass) = upper('".$_POST["input-password"]."')";
	// echo $query;
	$iData=sAllData($query);
	
	$user_id = 0;

	for($a=0,$b=count($iData);$a<$b;$a++) {
		$user_id = $iData[$a]["user_id"];
		$user_nama = $iData[$a]["user_name"];
		// $id_logprof = $iData[$a]["id_logprof"];
		$user_fullname = $iData[$a]["user_fullname"];
		$user_profile = $iData[$a]["user_profile"];
		// $id_empl = $iData[$a]["id_empl"];
	}
	
	if($user_id <> 0) {
		// $cekin = lastlogin($user_id,"login");
		$_SESSION["user-id"] = $user_id;
		$_SESSION["user-nama"] = $user_nama;
		// $_SESSION["id-profil"] = $id_logprof;
		$_SESSION["user_fullname"] = $user_fullname;
		$_SESSION["user-profile"] = $user_profile;
		// $_SESSION["id_empl"] = $id_empl;
		// echo "<script>window.alert('".$weme."');</script>";
		echo "<script>window.parent.document.location.href='../dashboards/index.php';</script>";
	}else{
		// $cekin = lastlogin(0,"Try to Login");
		echo "<script>window.alert('User & Password salah !!!');</script>";
		// echo "<script>window.parent.document.location.href='index.php';</script>";
	}
}

if(isset($_POST["Login"]) && !$username && !$_POST["input-password"]) {
	echo "<script>window.alert('Silahkan diisi Username & Password !!!');</script>";
	echo "<script>window.parent.document.location.href='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title><?php echo $header["login"];?></title>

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
		<!-- END STYLESHEETS -->

		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
		<script type="text/javascript" src="../../assets/js/libs/utils/html5shiv.js?1403934957"></script>
		<script type="text/javascript" src="../../assets/js/libs/utils/respond.min.js?1403934956"></script>
		<![endif]-->
	</head>
	<body class="menubar-hoverable header-fixed " style="background-image: url('<?php echo $background["login"];?>')">

		<!-- BEGIN LOGIN SECTION -->
		<section class="section-account">
			<div class="img-backdrop"></div>
			<div class="spacer"></div>
			<div class="card contain-sm style-transparent">
				<div class="card-body">
					<div class="row">
						<div class="col-sm-5">
							<br/>
							<span class="text-lg text-bold text-primary">Locked by user</span>
							<br/><br/>
							<form class="form floating-label" action="index.php" accept-charset="utf-8" method="post">
								<div class="form-group">
									<input type="password" class="form-control" id="input-password" name="input-password">
								</div>
								<br/>
								<div class="row">
									<div class="col-xs-6 text-left">
									</div><!--end .col -->
									<div class="col-xs-6 text-right">
										<button class="btn btn-floating-action btn-primary" type="submit" name="Login"><i class="fa fa-unlock"></i></button>
									</div><!--end .col -->
								</div><!--end .row -->
							</form>
						</div><!--end .col -->
					</div><!--end .card -->
				</section>
				<!-- END LOGIN SECTION -->

				<!-- BEGIN JAVASCRIPT -->
				<script src="../../assets/js/libs/jquery/jquery-1.11.2.min.js"></script>
				<script src="../../assets/js/libs/jquery/jquery-migrate-1.2.1.min.js"></script>
				<script src="../../assets/js/libs/bootstrap/bootstrap.min.js"></script>
				<script src="../../assets/js/libs/spin.js/spin.min.js"></script>
				<script src="../../assets/js/libs/autosize/jquery.autosize.min.js"></script>
				<script src="../../assets/js/libs/nanoscroller/jquery.nanoscroller.min.js"></script>
				<script src="../../assets/js/core/source/App.js"></script>
				<script src="../../assets/js/core/source/AppNavigation.js"></script>
				<script src="../../assets/js/core/source/AppOffcanvas.js"></script>
				<script src="../../assets/js/core/source/AppCard.js"></script>
				<script src="../../assets/js/core/source/AppForm.js"></script>
				<script src="../../assets/js/core/source/AppNavSearch.js"></script>
				<script src="../../assets/js/core/source/AppVendor.js"></script>
				<script src="../../assets/js/core/demo/Demo.js"></script>
				<!-- END JAVASCRIPT -->

			</body>
		</html>
