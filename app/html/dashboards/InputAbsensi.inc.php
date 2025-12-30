<?php
$nmForm = "dashboard?InputAbsensi";
$nmForm2 = "dashboard?InputAbsensi";
$nmTable = "lab_absensi";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$nama_mhs = "";
$id_siswa = "";
$id_pgw = "";
$prodi = "";
$content_sinopsis = "";
$content_lat = "";
$content_long = "";
$content_photo = "";
$content_photo3 = "";
$content_photo4 = "";
$content_photo2 = "";
$content_span = "";
$active = "1";
$id_kelas = "";
$content_tag = "";
$content_type = "";
$content_embed = "";
$tgl = format_date($skr);
if(isset($_POST["content_type"])) $content_type = $_POST["content_type"];


if(isset($_POST["Save"]) || isset($_POST["Update"])) {

	if(isset($_POST["nama_mhs"])) $nama_mhs = $_POST["nama_mhs"];
	if(isset($_POST["id_siswa"])) $id_siswa = $_POST["id_siswa"];
	if(isset($_POST["id_page"])) $id_page = $_POST["id_page"];
	if(isset($_POST["prodi"])) $prodi = $_POST["prodi"];
	if(isset($_POST["active"])) $active = $_POST["active"];
	if(isset($_POST["tgl"])) $tgl = format_date($_POST["tgl"]);
	if(isset($_POST["durasi"])) $durasi = $_POST["durasi"];
	if(isset($_POST["id_pgw"])) $id_pgw = $_POST["id_pgw"];

	$tbField[0] = "id";
	$tbField[1] = "nama_mhs";
	$tbField[2] = "createby";
	$tbField[3] = "id_siswa";
	$tbField[4] = "prodi";
	$tbField[5] = "active";
	$tbField[6] = "id_page";
	$tbField[7] = "tgl";
	$tbField[8] = "durasi";
	$tbField[9] = "id_pgw";
	
	if(isset($_POST["Save"])) $id = maxId("id",$nmTable);
	if(isset($_POST["Update"])) $id = $_POST["id"];
	$tbIsi[0] = $id;
	$tbIsi[1] = "'".$nama_mhs."'";
	$tbIsi[2] = "'".$_SESSION["user-id"]."'";
	$tbIsi[3] = "'".$id_siswa."'";
	$tbIsi[4] = "'".addslashes($prodi)."'";
	$tbIsi[5] = "'".$active."'";
	$tbIsi[6] = "'".$id_page."'";
	$tbIsi[7] = "'".$tgl."'";
	$tbIsi[8] = "'".$durasi."'";
	$tbIsi[9] = "'".$id_pgw."'";
	
	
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


$query="select * from ".$nmTable." a left join web_content_page b on a.id_siswa = b.page_id order by tgl desc";
$ViewData=sAllData($query);

$query="select * from lab_page order by page_title asc";
$ContData=sAllData($query);

$query="select * from stikes_siakad.m_siswa a left join stikes_siakad.m_kelas b on a.siswa_kelas_skr = b.kelas_id order by kelas_nama asc, siswa_nama asc";
$ContData2=sAllData($query);

$query="select * from stikes_siakad.m_pegawai order by pgw_nama asc";
$ContData3=sAllData($query);

?>
    <script type="text/javascript" src="../../assets/tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: "#prodi"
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
										<header><i class="fa fa-fw fa-tag"></i> Absensi Mahasiswa</header>
									</div><!--end .card-head -->
									<div class="card-body style-default-bright">

										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Date</label>
											<div class="col-sm-10">
												<input type="text" class="form-control" id="tgl"  name="tgl" value="<?php echo $tgl;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set date of content (dd-mm-yyyy)">
											</div>
										</div>
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Laboratorium <i></i></label>
											<div class="col-sm-10">
												<select tabindex="1" name="id_page" id="id_page" data-placeholder="Select here.." class="form-control">
													<option value="">Select here..</option>
													<?php
													for($a=0,$b=count($ContData);$a<$b;$a++) {
													?>
														<option <?php if($ContData[$a]["page_id"] == $id_kelas) echo "selected";?> value="<?php echo $ContData[$a]["page_id"];?>"><?php echo $ContData[$a]["page_title"];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Nama Mahasiswa <i></i></label>
											<div class="col-sm-10">
												<select tabindex="1" name="id_siswa" id="id_siswa" data-placeholder="Select here.." class="form-control">
													<option value="">Select here..</option>
													<?php
													for($a=0,$b=count($ContData2);$a<$b;$a++) {
													?>
														<option <?php if($ContData2[$a]["siswa_id"] == $id_siswa) echo "selected";?> value="<?php echo $ContData2[$a]["siswa_id"];?>"><?php echo "[ ".$ContData2[$a]["kelas_nama"]." ] ".$ContData2[$a]["siswa_nama"];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="placeholder13" class="col-sm-2 control-label">Nama Dosen <i></i></label>
											<div class="col-sm-10">
												<select tabindex="1" name="id_pgw" id="id_pgw" data-placeholder="Select here.." class="form-control">
													<option value="">Select here..</option>
													<?php
													for($a=0,$b=count($ContData3);$a<$b;$a++) {
													?>
														<option <?php if($ContData3[$a]["pgw_id"] == $id_pgw) echo "selected";?> value="<?php echo $ContData3[$a]["pgw_id"];?>"><?php echo $ContData3[$a]["pgw_nama"];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Input Nama Mahasiswa (manual)</label>
											<div class="col-sm-10">
												<input type="hidden" name="id" id="id" value="<?php echo $id;?>">
												<input type="text" class="form-control" id="nama_mhs"  name="nama_mhs" value="<?php echo $nama_mhs;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
											</div>
										</div>
										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Input Prodi Mahasiswa (manual)</label>
											<div class="col-sm-10">
												<input type="text" class="form-control" name="prodi" value="<?php echo $prodi;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
											</div>
										</div>

										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Durasi (Jam)</label>
											<div class="col-sm-10">
												<input type="text" class="form-control" id="durasi"  name="durasi" value="<?php echo $durasi;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set title of content">
											</div>
										</div>

										<div class="form-group">
											<label for="help13" class="col-sm-2 control-label">Status</label>
											<div class="col-sm-10">
												<label class="radio-inline radio-styled">
													<input type="radio" id="active" <?php if($active == "1") echo "checked";?> name="active" value="1"><span>Masuk</span>
												</label>
												<label class="radio-inline radio-styled">
													<input type="radio" id="active" <?php if($active == "0") echo "checked";?> name="active" value="0"><span>Tidak Masuk</span>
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
