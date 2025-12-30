<?php
$nmForm = "dashboard?ChooseMedia";
$nmForm2 = "dashboard?UploadMedia&sta=".$_GET["sta"];
$nmTable = "web_image";

if(isset($_GET["delete"])) $delete = $_GET["delete"];
else $delete = "";
if(isset($_GET["edit"])) $edit = $_GET["edit"];
else $edit = "";
$page_title = "";
$active = "";

//cara untuk hapus record
if($delete == "active" && isset($_GET["image_id"])) {
	$exe = _del($nmTable,"image_id",MyIdDecode($_GET["image_id"]),0);
	echo "<script>window.alert('".$deme."');</script>";
	echo "<script>window.parent.document.location.href='".$nmForm."';</script>";
}

$query="select * from ".$nmTable." order by image_create desc";
$ViewData=sAllData($query);

?>


		<!-- BEGIN BASE-->
		<div id="base">

			<!-- BEGIN CONTENT-->
			<div id="content">
				<section>
					<div class="section-header">
						<ol class="breadcrumb">
							<li class="active">Library</li>
						</ol>
					</div>
					<div class="section-body">
						<div class="row">
							<div class="col-lg-12">

								<!-- BEGIN BLOG MASONRY -->
								<div class="card card-type-blog-masonry style-default-bright">
									<div class="row">
										<?php for($a=0,$b=count($ViewData);$a<$b;$a++) { 
											$imgnew = $ViewData[$a]["image_path"];
										
										?>
													<a href="#" onclick="opener.document.contentAdd.<?php echo $_GET["sta"];?>.value='mediamanager/<?php echo $ViewData[$a]["image_path"];?>',window.close();"><img src="mediamanager/<?php echo $imgnew;?>" width="20%" height="20%"></a>
										<?php } ?>
									</div><!--end .row -->
								</div><!--end .card -->
								<!-- END BLOG MASONRY -->

							</div><!--end .col -->
						</div><!--end .row -->

					</div><!--end .section-body -->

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

