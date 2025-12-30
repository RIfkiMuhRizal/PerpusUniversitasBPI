<?php
$nmForm = "dashboard?AddUser";
$nmForm2 = "dashboard?Manage";
$nmTable = "user_login";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$user_fullname = "";
$user_name = "";
$user_profile = "";
$user_pass = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["user_id"])) {
	$exe = _del($nmTable,"user_id",MyIdDecode($_GET["user_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

//cara untuk edit record
if($edit == "active" && isset($_GET["user_id"])) {
	$query = "select * from ".$nmTable." where user_id = ".MyIdDecode($_GET["user_id"]);
	$iData=sAllData($query);

	for($a=0,$b=count($iData);$a<$b;$a++) {
		$user_id = $iData[$a]["user_id"];
		$user_fullname = $iData[$a]["user_fullname"];
		$user_name = $iData[$a]["user_name"];
		$user_profile = $iData[$a]["user_profile"];
		$user_pass = $iData[$a]["user_pass"];
	}
}


if(isset($_POST["Save"]) || isset($_POST["Update"])) {

	if(isset($_POST["user_fullname"])) $user_fullname = $_POST["user_fullname"];
	if(isset($_POST["user_name"])) $user_name = $_POST["user_name"];
	if(isset($_POST["user_profile"])) $user_profile = $_POST["user_profile"];
	if(isset($_POST["user_pass"])) $user_pass = $_POST["user_pass"];
	
	$tbField[0] = "user_id";
	$tbField[1] = "user_fullname";
	$tbField[2] = "user_create_by";
	$tbField[3] = "user_name";
	$tbField[4] = "user_profile";
	$tbField[5] = "user_pass";
	
	if(isset($_POST["Save"])) $user_id = maxId("user_id",$nmTable);
	if(isset($_POST["Update"])) $user_id = $_POST["user_id"];
	$tbIsi[0] = $user_id;
	$tbIsi[1] = "'".$user_fullname."'";
	$tbIsi[2] = "'".$_SESSION["user-id"]."'";
	$tbIsi[3] = "'".$user_name."'";
	$tbIsi[4] = "'".$user_profile."'";
	$tbIsi[5] = "'".$user_pass."'";
	
	
	$nmField = compile_array($tbField);
	$isiField = compile_array($tbIsi);

	if(isset($_POST["Save"])) {
		$nmField = compile_array($tbField);
		$isiField = compile_array($tbIsi);

		$exe = _ins($nmTable,$nmField,$isiField,0);
		echo "<script>window.alert('".$ssm."');</script>";
	}
	if(isset($_POST["Update"])) {
		$compileSet = compile_array2($tbField,$tbIsi);
		// echo $compileSet;
		$exe = _upd($nmTable,$compileSet,$tbField[0],$tbIsi[0],0);
		echo "<script>window.alert('".$sum."');</script>";
	}
}

$query="select * from ".$nmTable." order by user_create desc";
$ViewData=sAllData($query);

?>
		<!-- BEGIN BASE-->
		<div id="base">

			<!-- BEGIN OFFCANVAS LEFT -->
			<div class="offcanvas">
			</div><!--end .offcanvas-->
			<!-- END OFFCANVAS LEFT -->

			<!-- BEGIN CONTENT-->
			<div id="content">
				<section>
					<div class="section-header">
						<ol class="breadcrumb">
							<li class="active">Add User</li>
						</ol>
					</div>
					<div class="section-body">
						<form class="form-horizontal row-fluid" method="POST" action="<?php echo $nmForm;?>" enctype="multipart/form-data">

						<!-- BEGIN HORIZONTAL FORM - BASIC ELEMENTS-->
						<div class="card">
							<div class="card-body">
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">Fullname</label>
										<div class="col-sm-10">
											<input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id;?>">
											<input type="text" class="form-control" id="user_fullname"  name="user_fullname" value="<?php echo $user_fullname;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Fullname">
										</div>
									</div>
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">Username</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" id="user_name"  name="user_name" value="<?php echo $user_name;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set your username">
										</div>
									</div>
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">Password</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" id="user_pass"  name="user_pass" value="<?php echo $user_pass;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set your password">
										</div>
									</div>
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">Profile</label>
										<div class="col-sm-10">
											<select tabindex="1" name="user_profile" id="user_profile" data-placeholder="Select here.." class="form-control">
												<option value="">Select here..</option>
												<option <?php if($user_profile == "owner") echo "selected";?> value="owner">Owner</option>
												<option <?php if($user_profile == "staff") echo "selected";?> value="staff">Staff</option>
												<option <?php if($user_profile == "admin") echo "selected";?> value="admin">Admin</option>
											</select>
										</div>
									</div>
							</div><!--end .card-body -->
						</div><!--end .card -->
						<!-- END HORIZONTAL FORM - BASIC ELEMENTS-->

					</div>

					<!-- BEGIN SECTION ACTION -->
					<div class="section-action style-primary">
						<div class="section-action-row">
							<a class="btn ink-reaction btn-icon-toggle" href="<?php echo $nmForm2;?>"><i class="fa fa-chevron-left"></i></a>
						</div>
						<div class="section-floating-action-row">
							<button type="submit" name="<?php if($edit == "active") echo "Update";else echo "Save";?>" class="btn ink-reaction btn-floating-action btn-lg btn-accent"><i class="md md-send"></i></button>
						</div>
						</form>   
					</div>
					<!-- END SECTION ACTION -->

				</section>
			</div><!--end #content-->
			<!-- END CONTENT -->
