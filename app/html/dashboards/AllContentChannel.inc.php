<?php
$nmForm = "dashboard?AllContentChannel&concat_id=".$_GET["concat_id"];
$nmForm2 = "dashboard?AddContentChannel&concat_id=".$_GET["concat_id"];
$nmTable = "web_content";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["view"])) $view = $_GET["view"];
else $view = "";
$content_title = "";
$id_concat = "";
$content_text = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["content_id"])) {
//	$exe = _del($nmTable,"content_id",MyIdDecode($_GET["content_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

if(isset($_GET["concat_id"]) && $_GET["concat_id"]) {
	$query="select a.*,page_title from ".$nmTable." a left join web_content_page b on a.id_page = b.page_id where id_concat = ".MyIdDecode($_GET["concat_id"])." order by content_create desc";
}else{ 
	$query="select a.*,page_title from ".$nmTable." a join web_content_page b on a.id_page = b.page_id order by content_create desc";
}
$ViewData=sAllData($query);
//echo "<br><br><br><br><br><br>".$query;

$query="select * from web_content_page order by page_title asc";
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
										<header><i class="fa fa-fw fa-tag"></i> Display Content</header>
									</div><!--end .card-head -->
									<div class="card-body style-default-bright">
										<div class="table-responsive no-margin">
											<table class="table table-striped no-margin">
												<thead>
													<tr>
														<th>#</th>
														<th>Create</th>
														<th>Channel</th>
														<th>Title</th>
														<th>Active</th>
														<th>Actions</th>
													</tr>
												</thead>
												<tbody>
													<?php for($a=0,$b=count($ViewData);$a<$b;$a++) { ?>
														<tr>
															<td width="1%"><?php echo ($a+1);?></td>
															<td width="20%"><?php echo $ViewData[$a]["content_create"];?></td>
															<td width="20%"><?php echo $ViewData[$a]["page_title"];?></td>
															<td width="50%"><?php echo $ViewData[$a]["content_title"];?></td>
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
															<td class="center" width="20%">
																<a class="btn btn-info" href="<?php echo $nmForm2;?>&edit=active&content_id=<?php echo MyIdEncode($ViewData[$a]["content_id"]);?>">
																	<i class="md md-mode-edit"></i>  
																</a>
																<a class="btn btn-danger" href="<?php echo $nmForm;?>&delete=active&content_id=<?php echo MyIdEncode($ViewData[$a]["content_id"]);?>">
																	<i class="md md-delete"></i> 
																</a>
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
