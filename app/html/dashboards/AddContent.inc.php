<?php
$nmForm = "dashboard?AddContent&page_id=".$_GET["page_id"];
$nmForm2 = "dashboard?AllContent&page_id=".$_GET["page_id"];
$nmTable = "web_content";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$content_title = "";
// $id_page = "";
$id_page = MyIdDecode($_GET["page_id"]);
$content_text = "";
$content_sinopsis = "";
$content_lat = "";
$content_long = "";
$content_photo = "";
$content_photo3 = "";
$content_photo4 = "";
$content_photo2 = "";
$content_span = "";
$active = "1";
$id_concat = "";
$content_tag = "";
$content_type = "";
$content_embed = "";
$content_create = format_date($skr);
if(isset($_POST["content_type"])) $content_type = $_POST["content_type"];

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
		$content_type = $iData[$a]["content_type"];
		$content_title = $iData[$a]["content_title"];
		$id_page = $iData[$a]["id_page"];
		$id_concat = $iData[$a]["id_concat"];
		$content_text = $iData[$a]["content_text"];
		$content_sinopsis = $iData[$a]["content_sinopsis"];
		$content_photo = $iData[$a]["content_photo"];
		$content_photo3 = $iData[$a]["content_photo3"];
		$content_photo4 = $iData[$a]["content_photo4"];
		$content_photo2 = $iData[$a]["content_photo2"];
		$content_lat = $iData[$a]["content_lat"];
		$content_long = $iData[$a]["content_long"];
		$content_span = $iData[$a]["content_span"];
		$active = $iData[$a]["active"];
		$content_tag = $iData[$a]["content_tag"];
		$content_createdb = $iData[$a]["content_create"];
		$content_embed = $iData[$a]["content_embed"];
		$content_date = explode(" ",$content_createdb);
		$content_create = format_date($content_date[0]);
		$content_create2 = $content_date[1];
	}
}


if(isset($_POST["Save"]) || isset($_POST["Update"])) {

	if(isset($_POST["content_title"])) $content_title = $_POST["content_title"];
	if(isset($_POST["id_page"])) $id_page = $_POST["id_page"];
	if(isset($_POST["id_concat"])) $id_concat = $_POST["id_concat"];
	if(isset($_POST["content_text"])) $content_text = $_POST["content_text"];
	if(isset($_POST["content_sinopsis"])) $content_sinopsis = $_POST["content_sinopsis"];
	if(isset($_POST["content_photo"])) $content_photo = $_POST["content_photo"];
	if(isset($_POST["content_photo3"])) $content_photo3 = $_POST["content_photo3"];
	if(isset($_POST["content_photo4"])) $content_photo4 = $_POST["content_photo4"];
	if(isset($_POST["content_photo2"])) $content_photo2 = $_POST["content_photo2"];
	if(isset($_POST["content_lat"])) $content_lat = $_POST["content_lat"];
	if(isset($_POST["content_long"])) $content_long = $_POST["content_long"];
	if(isset($_POST["content_span"])) $content_span = $_POST["content_span"];
	if(isset($_POST["active"])) $active = $_POST["active"];
	if(isset($_POST["content_tag"])) $content_tag = $_POST["content_tag"];
	if(isset($_POST["content_type"])) $content_type = $_POST["content_type"];
	if(isset($_POST["content_embed"])) $content_embed = $_POST["content_embed"];
	if(isset($_POST["content_create"])) $content_create = format_date($_POST["content_create"]);
	
	$tbField[0] = "content_id";
	$tbField[1] = "content_title";
	$tbField[2] = "content_create_by";
	$tbField[3] = "id_page";
	$tbField[4] = "content_text";
	$tbField[5] = "content_sinopsis";
	$tbField[6] = "content_lat";
	$tbField[7] = "content_long";
	$tbField[8] = "content_photo";
	$tbField[9] = "content_photo2";
	$tbField[10] = "content_span";
	$tbField[11] = "active";
	$tbField[12] = "id_concat";
	$tbField[13] = "content_tag";
	$tbField[14] = "content_create";
	$tbField[15] = "content_photo3";
	$tbField[16] = "content_photo4";
	$tbField[17] = "content_type";
	$tbField[18] = "content_embed";
	
	if(isset($_POST["Save"])) $content_id = maxId("content_id",$nmTable);
	if(isset($_POST["Update"])) $content_id = $_POST["content_id"];
	$tbIsi[0] = $content_id;
	$tbIsi[1] = "'".$content_title."'";
	$tbIsi[2] = "'".$_SESSION["user-id"]."'";
	$tbIsi[3] = "'".$id_page."'";
	$tbIsi[4] = "'".addslashes($content_text)."'";
	$tbIsi[5] = "'".addslashes($content_sinopsis)."'";
	$tbIsi[6] = "'".$content_lat."'";
	$tbIsi[7] = "'".$content_long."'";
	$tbIsi[8] = "'".$content_photo."'";
	$tbIsi[9] = "'".$content_photo2."'";
	$tbIsi[10] = "'".$content_span."'";
	$tbIsi[11] = "'".$active."'";
	$tbIsi[12] = "'".$id_concat."'";
	$tbIsi[13] = "'".$content_tag."'";
	$tbIsi[14] = "'".$content_create."'";
	$tbIsi[15] = "'".$content_photo3."'";
	$tbIsi[16] = "'".$content_photo4."'";
	$tbIsi[17] = "'".$content_type."'";
	$tbIsi[18] = "'".$content_embed."'";
	
	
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

$query="select * from ".$nmTable." a left join web_content_page b on a.id_page = b.page_id order by content_create desc";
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

					<div class="section-body">

						<div class="row">
							<div class="col-md-12">
								<div class="card card-bordered style-primary">
									<div class="card-head">
										<div class="tools">
											<div class="btn-group">
												<div class="btn-group">
													<a href="#" class="btn btn-icon-toggle dropdown-toggle" data-toggle="dropdown"><i class="md md-colorize"></i></a>
													<ul class="dropdown-menu animation-dock pull-right menu-card-styling" role="menu" style="text-align: left;">
														<li><a href="<?php echo $nmForm2;?>">Cancel</li>
														<li><a href="<?php echo $nmForm;?>">Refresh</li>
													</ul>
												</div>
												<a class="btn btn-icon-toggle btn-collapse"><i class="fa fa-angle-down"></i></a>
												<a class="btn btn-icon-toggle btn-close"><i class="md md-close"></i></a>
											</div>
										</div>
										<header><i class="fa fa-fw fa-tag"></i> Add New Content</header>
									</div><!--end .card-head -->
									<div class="card-body style-default-bright">
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Type</i></label>
											<div class="col-sm-10">
												<select tabindex="1" name="content_type" id="content_type" data-placeholder="Select here.." class="form-control" onchange="this.form.submit();">
													<option value="">Select here..</option>
														<option <?php if($content_type == "Text") echo "selected";?> value="Text">Text / File</option>
														<option <?php if($content_type == "Audio") echo "selected";?> value="Audio">Audio</option>
														<option <?php if($content_type == "Video") echo "selected";?> value="Video">Video</option>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Date</label>
											<div class="col-sm-10">
												<input type="text" class="form-control" id="content_create"  name="content_create" value="<?php echo $content_create;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set date of content (dd-mm-yyyy)">
											</div>
										</div>
										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Title</label>
											<div class="col-sm-10">
												<input type="hidden" name="content_id" id="content_id" value="<?php echo $content_id;?>">
												<input type="text" class="form-control" id="content_title"  name="content_title" value="<?php echo $content_title;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
											</div>
										</div>
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Pages <i></i></label>
											<div class="col-sm-10">
												<?php
												for($a=0,$b=count($ContData);$a<$b;$a++) {
													if($ContData[$a]["page_id"] == $id_page) {
														$id_page = $ContData[$a]["page_id"];
														$page_title = $ContData[$a]["page_title"];
														break;
													}
												}
												?>
												<input type="hidden" name="id_page" id="id_page" value="<?php echo $id_page;?>">
												<input type="text" readonly class="form-control" id="page_title"  name="page_title" value="<?php echo $page_title;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Pages">
											</div>
										</div>
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Category <i></i></label>
											<div class="col-sm-10">
												<select tabindex="1" name="id_concat" id="id_concat" data-placeholder="Select here.." class="form-control">
													<option value="">Select here..</option>
													<?php
													for($a=0,$b=count($ContData2);$a<$b;$a++) {
													?>
														<option <?php if($ContData2[$a]["concat_id"] == $id_concat) echo "selected";?> value="<?php echo $ContData2[$a]["concat_id"];?>"><?php echo $ContData2[$a]["concat_title"];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-2 control-label">Sinopsis Singkat</label>
											<div class="col-sm-10">
												<textarea id="content_sinopsis" cols="100" name="content_sinopsis" rows="5"><?php echo $content_sinopsis;?></textarea>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-2 control-label">Deskripsi Konten</label>
											<div class="col-sm-10">
												<textarea id="content_text" cols="100" name="content_text" rows="10"><?php echo $content_text;?></textarea>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-2 control-label">Tag Pencarian</label>
											<div class="col-sm-10">
												<textarea id="content_tag" cols="100" name="content_tag" rows="2"><?php echo $content_tag;?></textarea>
											</div>
										</div>
										<?php if($content_type == "Audio" || $content_type == "Video") { ?>
											<div class="form-group">
												<label class="col-sm-2 control-label">Audio / Video Embeded</label>
												<div class="col-sm-10">
													<textarea id="content_embed" cols="100" name="content_embed" rows="5"><?php echo $content_embed;?></textarea>
												</div>
											</div>
										<?php } ?>
										<?php if($content_type == "Text") { ?>
											<div class="form-group">
												<label for="help13" class="col-sm-2 control-label">Media Cover</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" readonly id="content_photo"  name="content_photo" value="<?php echo $content_photo;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
													<button type="button" name="Cancel" class="btn" onclick="open('dashboard?ChooseMedia&sta=content_photo','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
												</div>
											</div>
											<div class="form-group">
												<label for="help13" class="col-sm-2 control-label">Media File (PDF, PPT, DOC)</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" readonly id="content_photo2"  name="content_photo2" value="<?php echo $content_photo2;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
													<button type="button" name="Cancel" class="btn" onclick="open('dashboard?UploadMediaX&sta=content_photo2','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
												</div>
											</div>
											<!--div class="form-group">
												<label for="help13" class="col-sm-2 control-label">Media / Photo / Picture 3</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" readonly id="content_photo3"  name="content_photo3" value="<?php echo $content_photo3;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
													<button type="button" name="Cancel" class="btn" onclick="open('dashboard?ChooseMedia&sta=content_photo3','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
												</div>
											</div>
											<div class="form-group">
												<label for="help13" class="col-sm-2 control-label">Media / Photo / Picture 4</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" readonly id="content_photo4"  name="content_photo4" value="<?php echo $content_photo4;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Upload photo or picture">
													<button type="button" name="Cancel" class="btn" onclick="open('dashboard?ChooseMedia&sta=content_photo4','Soffan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1000,height=600,left=50, top=50');">Choose</button>
												</div>
											</div-->
										<?php } ?>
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
							</div><!--end .col -->
						</div><!--end .row -->
					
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
