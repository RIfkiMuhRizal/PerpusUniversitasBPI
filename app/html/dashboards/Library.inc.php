<?php
$nmForm = "dashboard?Library";
$nmForm2 = "dashboard?Upload";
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

if(isset($_POST["Delete"])) {
	$exe = _del($nmTable,"image_id",$_POST["image_id"],0);
	echo "<script>window.alert('".$deme."');</script>";
}

$query="select * from ".$nmTable." order by image_create desc";
$ViewData=sAllData($query);

?>

<script>
function show_pict(a,b) {
	document.getElementById('imagesview').innerHTML="<img width='40%' height='40%' src='mediamanager/"+a+"'>";
	document.getElementById('image_id').value=b;
}
</script>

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

					<!-- BEGIN SECTION ACTION -->
					<div class="section-action">
						<div class="section-floating-action-row">
							<a class="btn ink-reaction btn-floating-action btn-lg btn-accent" href="<?php echo $nmForm2;?>" data-toggle="tooltip" data-placement="top" data-original-title="Add Media">
								<i class="md md-add"></i>
							</a>
						</div>
					</div><!--end .section-action -->
					<!-- END SECTION ACTION -->

					<div class="section-body">
						<div class="row">
							<div class="col-lg-12">

								<!-- BEGIN BLOG MASONRY -->
								<div class="card card-type-blog-masonry style-default-bright">
									<div class="row">
										<?php for($a=0,$b=count($ViewData);$a<$b;$a++) { ?>
											<div class="col-md-2">
												<article>
													<div class="blog-image">
														<a title="Image" href="#" onclick="show_pict('<?php echo $ViewData[$a]["image_path"];?>',<?php echo $ViewData[$a]["image_id"];?>);" data-toggle="modal" data-target="#myModal"><img class="grayscale" src="mediamanager/<?php echo $ViewData[$a]["image_path"];?>" alt="Image"></a>
													</div>
												</article><!-- end /article -->
											</div><!--end .col -->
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
							<a class="btn ink-reaction btn-floating-action btn-lg btn-accent" href="<?php echo $nmForm2;?>" data-toggle="tooltip" data-placement="top" data-original-title="Add Media">
								<i class="md md-add"></i>
							</a>
						</div>
					</div><!--end .section-action -->
					<!-- END SECTION ACTION -->

				</section>
			</div><!--end #content-->
			<!-- END CONTENT -->


<!-- Modal -->
<form class="form-horizontal row-fluid" method="POST" action="<?php echo $nmForm;?>">
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Information</h4>
      </div>
      <div class="modal-body">

			<div class="control-group">
					<div id="imagesview"></div>
					<input type="hidden" name="image_id" id="image_id" value="">
			</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" name="Delete"" id="Delete"" value="Delete">Delete Image</button>
      </div>
    </div>
  </div>
</div>
</form>