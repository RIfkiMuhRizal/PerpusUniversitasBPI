<?php
$nmForm = "dashboard?RekapAbsensi";
$nmForm2 = "dashboard?InputAbsensi";
$nmTable = "lab_absensi";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["view"])) $view = $_GET["view"];
else $view = "";
$content_title = "";
$id_page = "";
$content_text = "";
if(isset($_POST["tgl"])) $tgl = $_POST["tgl"];
else $tgl = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["content_id"])) {
	$exe = _del($nmTable,"content_id",MyIdDecode($_GET["content_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

//cara untuk edit record
if($view == "active" && isset($_GET["content_id"])) {
	$query = "select * from ".$nmTable." where content_id = ".MyIdDecode($_GET["content_id"]);
	$iData=sAllData($query);

	for($a=0,$b=count($iData);$a<$b;$a++) {
		$content_id = $iData[$a]["content_id"];
		$content_title = $iData[$a]["content_title"];
		$id_page = $iData[$a]["id_page"];
		$content_text = $iData[$a]["content_text"];
	}
}

if(isset($_POST["id_page"]) && $_POST["id_page"]) {
    $id_page = $_POST["id_page"];
    if(strlen($tgl) > 0) {
        $query="select * from lab_absensi a left join stikesbh_alumni.m_siswa b on a.id_siswa = b.siswa_id left join stikesbh_alumni.m_kelas c on b.siswa_kelas_skr = c.kelas_id left join lab_page d on a.id_page = d.page_id where tgl = '".$tgl."' and id_page = ".($_POST["id_page"])." order by id desc";        
    }else{
	    $query="select * from lab_absensi a left join stikesbh_alumni.m_siswa b on a.id_siswa = b.siswa_id left join stikesbh_alumni.m_kelas c on b.siswa_kelas_skr = c.kelas_id left join lab_page d on a.id_page = d.page_id where id_page = ".($_POST["id_page"])." order by id desc";
    }
}else{ 
    $query="select * from lab_absensi a left join stikesbh_alumni.m_siswa b on a.id_siswa = b.siswa_id left join stikesbh_alumni.m_kelas c on b.siswa_kelas_skr = c.kelas_id left join lab_page d on a.id_page = d.page_id order by id desc";
}
$ViewData=sAllData($query);
//echo $query;

$query="select * from lab_page order by page_title asc";
$ContData=sAllData($query);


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
					
					<div class="section-body">

						<div class="row">
						    <form class="form-horizontal" role="form" name="contentAdd" method="POST" action="<?php echo $nmForm;?>">
							<div class="col-md-12">
								<div class="card card-bordered style-primary">
									<div class="card-body style-default-bright">

										<div class="form-group">
											<label for="regular13" class="col-sm-2 control-label">Date</label>
											<div class="col-sm-4">
												<input type="date" class="form-control" id="tgl"  name="tgl" value="<?php echo $tgl;?>" placeholder="" data-toggle="tooltip" data-placement="bottom" data-trigger="hover" data-original-title="Set date of content (dd-mm-yyyy)">
											</div>
											<label for="placeholder13" class="col-sm-2 control-label">Laboratorium <i></i></label>
											<div class="col-sm-4">
												<select tabindex="1" onchange="this.form.submit();" name="id_page" id="id_page" data-placeholder="Select here.." class="form-control">
													<option value="">Select here..</option>
													<?php
													for($a=0,$b=count($ContData);$a<$b;$a++) {
													?>
														<option <?php if($ContData[$a]["page_id"] == $id_page) echo "selected";?> value="<?php echo $ContData[$a]["page_id"];?>"><?php echo $ContData[$a]["page_title"];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
									</div><!--end .card-body -->
								</div><!--end .card -->
							</div><!--end .col -->
							</form>
						</div><!--end .row -->

						<div class="row">
							<div class="col-md-12">
								<div class="card card-bordered style-primary">
									<div class="card-head">
										<div class="tools">
											<div class="btn-group">
												<div class="btn-group">
													<a href="#" class="btn btn-icon-toggle dropdown-toggle" data-toggle="dropdown"><i class="md md-colorize"></i></a>
													<ul class="dropdown-menu animation-dock pull-right menu-card-styling" role="menu" style="text-align: left;">
														<li><a href="<?php echo $nmForm2;?>">Add New Content</li>
														<li><a href="<?php echo $nmForm;?>">Refresh</li>
													</ul>
												</div>
												<a class="btn btn-icon-toggle btn-collapse"><i class="fa fa-angle-down"></i></a>
												<a class="btn btn-icon-toggle btn-close"><i class="md md-close"></i></a>
											</div>
										</div>
										<header><i class="fa fa-fw fa-tag"></i> Rekap Absensi Perpustakaan</header>
									</div><!--end .card-head -->
									<div class="card-body style-default-bright">
										<div class="table-responsive no-margin">
											<table class="table table-striped no-margin">
												<thead>
													<tr>
														<th>#</th>
														<th>Tanggal</th>
														<th>Mahasiswa</th>
														<th>Prodi</th>
														<th>Lab</th>
														<th>Absen</th>
													</tr>
												</thead>
												<tbody>
													<?php for($a=0,$b=count($ViewData);$a<$b;$a++) { ?>
														<tr>
															<td width="1%"><?php echo ($a+1);?></td>
															<td width="20%"><?php echo $ViewData[$a]["tgl"];?></td>
															<td width="20%"><?php echo $ViewData[$a]["siswa_nama"];?></td>
															<td width="20%"><?php echo $ViewData[$a]["kelas_nama"];?></td>
															<td width="20%"><?php echo $ViewData[$a]["page_title"];?></td>
															<td class="center" width="10%">
																<?php if($ViewData[$a]["active"] == "1") { ?>
																	<a class="btn btn-info" href="#">
																		<i class="md md-beenhere"></i>  
																	</a>
																<?php }else{ ?>
																	<a class="btn btn-info" href="#">
																		<i class="md md-close"></i>  
																	</a>
																<?php } ?>
															</td>
														</tr>
													<?php } ?>
												</tbody>
											</table>
										</div><!--end .table-responsive -->
									</div><!--end .card-body -->
								</div><!--end .card -->
							</div><!--end .col -->
						</div><!--end .row -->
					
					</div>

					<!-- BEGIN SECTION ACTION -->
					<div class="section-action style-primary">
						<div class="section-floating-action-row">
							<a class="btn ink-reaction btn-floating-action btn-lg btn-accent" href="<?php echo $nmForm2;?>" data-toggle="tooltip" data-placement="top" data-original-title="Add New Content">
								<i class="md md-add"></i>
							</a>
						</div>
					</div><!--end .section-action -->
					<!-- END SECTION ACTION -->
				</section>
			</div><!--end #content-->
			<!-- END CONTENT -->
