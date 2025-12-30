<?php
$nmForm = "dashboard?AllCategory";
$nmForm2 = "dashboard?AddNewCategory";
$nmTable = "web_content_category";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$concat_title = "";
$active = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["concat_id"])) {
	$exe = _del($nmTable,"concat_id",MyIdDecode($_GET["concat_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

$query="select * from ".$nmTable." order by concat_index desc";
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
							<li class="active">All Category</li>
						</ol>
					</div>

					<div class="section-body">

						<!-- BEGIN RESPONSIVE TABLE 2 -->
						<div class="row">
							<div class="col-lg-12">
								<div class="card">
									<div class="card-body no-padding">
										<div class="table-responsive no-margin">
											<table class="table table-striped no-margin">
												<thead>
													<tr>
														<th>#</th>
														<th>Title</th>
														<th>Index</th>
														<th>Active</th>
														<th>Actions</th>
													</tr>
												</thead>
												<tbody>
													<?php for($a=0,$b=count($ViewData);$a<$b;$a++) { ?>
														<tr>
															<td width="1%"><?php echo ($a+1);?></td>
															<td width="70%"><?php echo $ViewData[$a]["concat_title"];?></td>
															<td width="10%"><?php echo $ViewData[$a]["concat_index"];?></td>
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
															<td class="center" width="10%">
																<a class="btn btn-info" href="<?php echo $nmForm2;?>&edit=active&concat_id=<?php echo MyIdEncode($ViewData[$a]["concat_id"]);?>">
																	<i class="md md-mode-edit"></i>  
																</a>
																<!--a class="btn btn-danger" href="<?php echo $nmForm2;?>&delete=active&concat_id=<?php echo MyIdEncode($ViewData[$a]["concat_id"]);?>">
																	<i class="md md-delete"></i> 
																</a-->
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
						<!-- END RESPONSIVE TABLE 1 -->

					</div>

					<!-- BEGIN SECTION ACTION -->
					<div class="section-action style-primary">
						<div class="section-floating-action-row">
							<a class="btn ink-reaction btn-floating-action btn-lg btn-accent" href="<?php echo $nmForm2;?>" data-toggle="tooltip" data-placement="top" data-original-title="Compose">
								<i class="md md-add"></i>
							</a>
						</div>
					</div><!--end .section-action -->
					<!-- END SECTION ACTION -->

				</section>
			</div><!--end #content-->
			<!-- END CONTENT -->
