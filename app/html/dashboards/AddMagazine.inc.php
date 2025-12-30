<?php
$nmForm = "dashboard?AddMagazine";
$nmForm2 = "dashboard?Magazine";
$nmTable = "e_magz";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$content_title = "";
$content_front = "";
// $content_front = $_GET["page_id"];
$content_text = "";
$content_sinopsis = "";
$content_lat = "";
$content_long = "";
$content_photo = "";
$content_photo2 = "";
$content_download_link = "";
$active = "";
$id_concat = "";
$content_tag = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["content_id"])) {
	$exe = _del($nmTable,"content_id",MyIdDecode($_GET["content_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

//cara untuk edit record
if($edit == "active" && isset($_GET["content_id"])) {
	$query = "select * from ".$nmTable." where content_id = ".MyIdDecode($_GET["content_id"]);
	$iData=sAllData($query);

	for($a=0,$b=count($iData);$a<$b;$a++) {
		$content_id = $iData[$a]["content_id"];
		$content_title = $iData[$a]["content_title"];
		$content_front = $iData[$a]["content_front"];
		// $id_concat = $iData[$a]["id_concat"];
		$content_text = $iData[$a]["content_text"];
		$content_sinopsis = $iData[$a]["content_sinopsis"];
		$content_photo = $iData[$a]["content_photo"];
		$content_photo2 = $iData[$a]["content_photo2"];
		$content_download_link = $iData[$a]["content_download_link"];
		$active = $iData[$a]["active"];
		$content_tag = $iData[$a]["content_tag"];
	}
}


if(isset($_POST["Save"]) || isset($_POST["Update"])) {

	if(isset($_POST["content_title"])) $content_title = $_POST["content_title"];
	if(isset($_POST["content_front"])) $content_front = $_POST["content_front"];
	// if(isset($_POST["id_concat"])) $id_concat = $_POST["id_concat"];
	if(isset($_POST["content_text"])) $content_text = $_POST["content_text"];
	if(isset($_POST["content_sinopsis"])) $content_sinopsis = $_POST["content_sinopsis"];
	if(isset($_POST["content_photo"])) $content_photo = $_POST["content_photo"];
	if(isset($_POST["content_photo2"])) $content_photo2 = $_POST["content_photo2"];
	if(isset($_POST["content_lat"])) $content_lat = $_POST["content_lat"];
	if(isset($_POST["content_long"])) $content_long = $_POST["content_long"];
	if(isset($_POST["content_download_link"])) $content_download_link = $_POST["content_download_link"];
	if(isset($_POST["active"])) $active = $_POST["active"];
	if(isset($_POST["content_tag"])) $content_tag = $_POST["content_tag"];
	
	$tbField[0] = "content_id";
	$tbField[1] = "content_title";
	$tbField[2] = "content_create_by";
	$tbField[3] = "content_front";
	$tbField[4] = "content_text";
	$tbField[5] = "content_sinopsis";
	$tbField[6] = "content_photo";
	$tbField[7] = "content_photo2";
	$tbField[8] = "content_download_link";
	$tbField[9] = "active";
	$tbField[10] = "content_tag";
	
	if(isset($_POST["Save"])) $content_id = maxId("content_id",$nmTable);
	if(isset($_POST["Update"])) $content_id = $_POST["content_id"];
	$tbIsi[0] = $content_id;
	$tbIsi[1] = "'".$content_title."'";
	$tbIsi[2] = "'".$_SESSION["user-id"]."'";
	$tbIsi[3] = "'".$content_front."'";
	$tbIsi[4] = "'".addslashes($content_text)."'";
	$tbIsi[5] = "'".addslashes($content_sinopsis)."'";
	$tbIsi[6] = "'".$content_photo."'";
	$tbIsi[7] = "'".$content_photo2."'";
	$tbIsi[8] = "'".$content_download_link."'";
	$tbIsi[9] = "'".$active."'";
	$tbIsi[10] = "'".$content_tag."'";
	
	
	$nmField = compile_array($tbField);
	$isiField = compile_array($tbIsi);

	if(isset($_POST["Save"])) {
		$nmField = compile_array($tbField);
		$isiField = compile_array($tbIsi);

		$exe = _ins($nmTable,$nmField,$isiField,0);
		// echo "Insert into ".$nmTable." (".$nmField.") values (".$isiField.")";
		echo "<script>window.alert('".$ssm."');</script>";
	}
	if(isset($_POST["Update"])) {
		$compileSet = compile_array2($tbField,$tbIsi);
		// echo $compileSet;
		$exe = _upd($nmTable,$compileSet,$tbField[0],$tbIsi[0],0);
		echo "<script>window.alert('".$sum."');</script>";
	}
	echo "<script>window.parent.document.location.href='".$nmForm2."';</script>";
}
if(isset($_POST["Cancel"])) {
	echo "<script>window.parent.document.location.href='".$nmForm2."';</script>";
}

$query="select * from ".$nmTable." order by content_create desc";
$ViewData=sAllData($query);

$query="select * from web_content_page order by page_title asc";
$ContData=sAllData($query);

$query="select * from web_content_category order by concat_title asc";
$ContData2=sAllData($query);

?>
    <script type="text/javascript" src="../../assets/tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: "#content_text"
        });
    </script>


	<form class="form-horizontal" role="form" name="contentAdd" method="POST" action="<?php echo $nmForm;?>">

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
							<li class="active">Add E-Magz</li>
						</ol>
					</div>
					<div class="section-body">

						<!-- BEGIN HORIZONTAL FORM - BASIC ELEMENTS-->
						<div class="card">
							<div class="card-body">
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">E-Magz Title</label>
										<div class="col-sm-10">
											<input type="hidden" name="content_id" id="content_id" value="<?php echo $content_id;?>">
											<input type="text" class="form-control" id="content_title"  name="content_title" value="<?php echo $content_title;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label">Display Text</label>
										<div class="col-sm-10">
											<textarea id="content_sinopsis" cols="100" name="content_sinopsis" rows="5"><?php echo $content_sinopsis;?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label">E-Magz Description</label>
										<div class="col-sm-10">
											<textarea id="content_text" cols="100" name="content_text" rows="10"><?php echo $content_text;?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label">E-Magz Tag</label>
										<div class="col-sm-10">
											<textarea id="content_tag" cols="100" name="content_tag" rows="2"><?php echo $content_tag;?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label for="regular13" class="col-sm-2 control-label">Download Link</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" id="content_download_link"  name="content_download_link" value="<?php echo $content_download_link;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
										</div>
									</div>
									<div class="form-group">
										<label for="help13" class="col-sm-2 control-label">Media / Photo / Picture</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" readonly id="content_photo"  name="content_photo" value="<?php echo $content_photo;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
											<button type="button" name="Cancel" class="btn" onclick="open('dashboard?ChooseMedia&sta=content_photo','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
										</div>
									</div>
									<div class="form-group">
										<label for="help13" class="col-sm-2 control-label">Media / Photo / Picture 2</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" readonly id="content_photo2"  name="content_photo2" value="<?php echo $content_photo2;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
											<button type="button" name="Cancel" class="btn" onclick="open('dashboard?ChooseMedia&sta=content_photo2','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
										</div>
									</div>
									<div class="form-group">
										<label for="help13" class="col-sm-2 control-label">Display Home (Active)</label>
										<div class="col-sm-10">
											<label class="radio-inline radio-styled">
												<input type="radio" id="content_front" <?php if($content_front == "1") echo "checked";?> name="content_front" value="1"><span>Active</span>
											</label>
											<label class="radio-inline radio-styled">
												<input type="radio" id="content_front" <?php if($content_front == "0") echo "checked";?> name="content_front" value="0"><span>Deactive</span>
											</label>
										</div>
									</div>
									<div class="form-group">
										<label for="help13" class="col-sm-2 control-label">Active</label>
										<div class="col-sm-10">
											<label class="radio-inline radio-styled">
												<input type="radio" id="active" <?php if($active == "1") echo "checked";?> name="active" value="1"><span>Active</span>
											</label>
											<label class="radio-inline radio-styled">
												<input type="radio" id="active" <?php if($active == "0") echo "checked";?> name="active" value="0"><span>Deactive</span>
											</label>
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
					</div>
					<!-- END SECTION ACTION -->
				</section>
			</div><!--end #content-->
			<!-- END CONTENT -->
		</form>
