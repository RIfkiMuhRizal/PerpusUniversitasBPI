<?php
require_once("configure_first.php");
$nmTable = "web_content";

if(isset($_GET["j"]) && $_GET["j"]) {
	$query="select a.*,concat_title,page_title from ".$nmTable." a left join web_content_category b on a.id_concat = b.concat_id left join web_content_page c on a.id_page = c.page_id where id_page = ".MyIdDecode($_GET["j"])." order by content_create desc";
}else{ 
	$query="select a.*,concat_title from ".$nmTable." a left join web_content_category b on a.id_concat = b.concat_id order by content_create desc";
}
$ViewData=sAllData($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Metas -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="keywords" content="Perpustakaan STIKES Bhakti Pertiwi Indonesia" />
    <meta name="description" content="Perpustakaan STIKES Bhakti Pertiwi Indonesia" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title>Perpustakaan STIKES Bhakti Pertiwi Indonesia</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/logobpi.png" title="Favicon" sizes="16x16" />

    <!-- ====== bootstrap icons cdn ====== -->
    <link rel="stylesheet" href="../cdn.jsdelivr.net/npm/bootstrap-icons%401.7.2/font/bootstrap-icons.css">

    <!-- bootstrap 5 -->
    <link rel="stylesheet" href="assets/css/lib/bootstrap.min.css">

    <!-- ====== font family ====== -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/lib/all.min.css" />
    <link rel="stylesheet" href="assets/css/lib/animate.css" />
    <link rel="stylesheet" href="assets/css/lib/jquery.fancybox.css" />
    <link rel="stylesheet" href="assets/css/lib/lity.css" />
    <link rel="stylesheet" href="assets/css/lib/swiper.min.css" />
    
    <!-- ====== global style ====== -->
    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

    <!-- ====== start loading page ====== -->
    <div id="preloader">
    </div>
    <!-- ====== end loading page ====== -->

    <!-- ====== start navbar ====== -->
    <nav class="navbar navbar-expand-lg navbar-light style-5">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="assets/img/logobpi.png" width="48" alt="">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Koleksi
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                            <li><a class="dropdown-item" href="http://perpustakaan.stikes-bhaktipertiwi.ac.id/">Slims</a></li>
                            <li><a class="dropdown-item" href="https://kubuku.id/download/perpustakaan-stikes-bpi/">E-book</a></li>
                            <li><a class="dropdown-item" href="jurnal.php?j=MTEtNC0wNg==">Repositori</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Jurnal Nasional
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                            <li><a class="dropdown-item" href="https://journal.fkm.ui.ac.id/kesmas/issue/archive">Jurnal Kesehatan Masyarakat Nasional</a></li>
                            <li><a class="dropdown-item" href="https://e-journal.ibi.or.id">Jurnal llmiah Bidan</a></li>
                            <li><a class="dropdown-item" href="https://journal.ibrahimy.ac.id">Jurnal llmiah Bidan Oksitosin</a></li>
                            <li><a class="dropdown-item" href="https://jkp.fkep.unpad.ac.id/index.php/jkp/issue/archive">Jurnal Keperawatan </a></li>
                            <li><a class="dropdown-item" href="https://ejournal.unisayogya.ac.id/index.php/jkk">Jurnal Kebidanan & Keperawatan </a></li>
                            <li><a class="dropdown-item" href="https://jurnal.ugm.ac.id/jkr/issue/archive">Jurnal Kesehatan Reproduksi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Jurnal Internasional
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                            <li><a class="dropdown-item" href="www.jmwh.org">Journal of Midwifery & Women's Health </a></li>
                            <li><a class="dropdown-item" href="http://onlinetog.org">The Obstetrician & Gynaecologist </a></li>
                            <li><a class="dropdown-item" href="http://www.europeanjournalofmidwifery.eu/Archive">European Journal Of Midwifery </a></li>
                            <li><a class="dropdown-item" href="https://kubuku.id/download/perpustakaan-stikes-bpi/">E-book</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Kerjasama
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                            <li><a class="dropdown-item" href="https://journal.fkm.ui.ac.id/kesmas/issue/archive">Universitas Indonesia</a></li>
                            <li><a class="dropdown-item" href="https://slims.polbap.ac.id/slims/">Politeknik Bhakti Asih</a></li>
                            <li><a class="dropdown-item" href="https://e-library.akbidkerishusada.ac.id/">Akbid Keris Husada </a></li>
                            <li><a class="dropdown-item" href="https://perpustakaan.urindo.ac.id/">Universitas Respati Indonesia </a></li>
                            <li><a class="dropdown-item" href="https://www.perpusnas.go.id/">Perpustakaan Nasional </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://www.instagram.com/perpustakaanstikesbpi/">
                            Kontak Kami
                        </a>
                    </li>
                    
                    
                </ul>
                <div class="nav-side">
                    <div class="d-flex align-items-center">
                        <span class="nav-item">
                            <a class="nav-link" href="app/html/login/">
                                <i class="bi bi-person fs-5 me-2"></i>
                                sign in
                            </a>
                        </span>
                        <a href="http://stikesbpi.ac.id/" class="btn rounded-pill blue5-3Dbutn hover-blue2 sm-butn fw-bold">
                            <span>Website BPI<i class="bi bi-arrow-right ms-1"></i> </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- ====== end navbar ====== -->

    <!--Contents-->
    <main class="blog-page style-5">


        <!-- ====== start blog-slider ====== -->
        <section class="blog-slider pt-50 pb-50 style-1">
            <div class="container">
                <div class="section-head text-center mb-60 style-5">
                    <h2 class="mb-20"> Journal <span> Kami </span> </h2>
                    <div class="text color-666">Dapatkan jurnal terbaru baik dari lokal maupun jurnal internasional</div>
                </div>
                <div class="blog-details-slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="content-card">
                                    <div class="img overlay">
                                        <img src="http://stikesbpi.ac.id/asset/kcfinder/upload/files/kampusbpi.jpg" alt="">
                                    </div>
                                    <div class="info">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="cont">
                                                    <small class="date small mb-20"> <a href="#" class="text-uppercase border-end brd-gray pe-3 me-3"> News </a> <i class="far fa-clock me-1"></i> Posted on <a href="#">3 Days ago</a> </small>
                                                    <h2 class="title">
                                                        <a href="#">Solutions For Big Data Issue, Expert Perspective</a>
                                                    </h2>
                                                    <p class="fs-13px mt-10 text-light text-info">If there’s one way that wireless technology has changed the way we work, it’s that will everyone is now connected [...]</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="content-card">
                                    <div class="img overlay">
                                        <img src="1.png" alt="">
                                    </div>
                                    <div class="info">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="cont">
                                                    <small class="date small mb-20"> <a href="#" class="text-uppercase border-end brd-gray pe-3 me-3"> News </a> <i class="far fa-clock me-1"></i> Posted on <a href="#">3 Days ago</a> </small>
                                                    <h2 class="title">
                                                        <a href="#">Solutions For Big Data Issue, Expert Perspective</a>
                                                    </h2>
                                                    <p class="fs-13px mt-10 text-light text-info">If there’s one way that wireless technology has changed the way we work, it’s that will everyone is now connected [...]</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="content-card">
                                    <div class="img overlay">
                                        <img src="2.png" alt="">
                                    </div>
                                    <div class="info">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="cont">
                                                    <small class="date small mb-20"> <a href="#" class="text-uppercase border-end brd-gray pe-3 me-3"> News </a> <i class="far fa-clock me-1"></i> Posted on <a href="#">3 Days ago</a> </small>
                                                    <h2 class="title">
                                                        <a href="#">Solutions For Big Data Issue, Expert Perspective</a>
                                                    </h2>
                                                    <p class="fs-13px mt-10 text-light text-info">If there’s one way that wireless technology has changed the way we work, it’s that will everyone is now connected [...]</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ====== pagination ====== -->
                    <div class="swiper-pagination"></div>
                    <!-- ====== arrows ====== -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </section>
        <!-- ====== end blog-slider ====== -->


        <!-- ====== start all-news ====== -->
        <section class="all-news section-padding blog bg-transparent style-3">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <?php for($a=0,$b=count($ViewData);$a<$b;$a++) { ?>
                        <div class="card border-0 bg-transparent rounded-0 border-bottom brd-gray pb-30 mb-30">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="img img-cover">
                                        <img src="app/html/dashboards/<?php echo $ViewData[$a]["content_photo"];?>" class="radius-7" alt="...">
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="card-body p-0">
                                        <small class="d-block date text">
                                            <a href="#" class="text-uppercase border-end brd-gray pe-3 me-3 color-blue5 fw-bold"> <?php echo $ViewData[$a]["concat_title"]." - ".$ViewData[$a]["page_title"];?> </a>
                                            <i class="bi bi-clock me-1"></i>
                                        </small>
                                        <a href="detail.php?content_id=<?php echo $ViewData[$a]["content_id"];?>" class="card-title mb-10"><?php echo $ViewData[$a]["content_title"];?></a>
                                        <p class="fs-13px color-666"><?php echo $ViewData[$a]["content_sinopsis"];?></p>
                                        <div class="auther-comments d-flex small align-items-center justify-content-between op-9">
                                            <div class="l_side d-flex align-items-center">
                                                <span
                                                    class="icon-10 rounded-circle d-inline-flex justify-content-center align-items-center text-uppercase bg-blue5 p-2 me-2 text-white">
                                                    a
                                                </span>
                                                <a href="#">
                                                </a>
                                            </div>
                                            <div class="r-side mt-1">
                                                <i class="bi bi-chat-left-text me-1"></i>
                                                <a target="_blank" href="login.php?files=<?php echo $ViewData[$a]["content_photo2"];?>">download</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        
                    </div>                    
                </div>
            </div>
        </section>
        <!-- ====== end all-news ====== -->

    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <footer class="style-4">
        <div class="container">
            
            <div class="foot">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                    </div>
                    <div class="col-lg-6">
                        <small class="small">
                            © 2022 Copyrights by <a href="#" class="fw-bold text-decoration-underline">Perpustakaan STIKES Bhakti Pertiwi Indonesia</a> All
                            Rights Reserved. Designed by <a href="https://www.youtube.com/channel/UCGBUQjwEwLatg71oV1WniyQ"
                                class="fw-bold text-decoration-underline">IT</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- ====== end footer ====== -->

    <!-- ====== start to top button ====== -->
    <a href="#" class="to_top bg-gray rounded-circle icon-40 d-inline-flex align-items-center justify-content-center">
        <i class="bi bi-chevron-up fs-6 text-dark"></i>
    </a>
    <!-- ====== end to top button ====== -->

    <!-- ====== request ====== -->
    <script src="assets/js/lib/jquery-3.0.0.min.js"></script>
    <script src="assets/js/lib/jquery-migrate-3.0.0.min.js"></script>
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <script src="assets/js/lib/wow.min.js"></script>
    <script src="assets/js/lib/jquery.fancybox.js"></script>
    <script src="assets/js/lib/lity.js"></script>
    <script src="assets/js/lib/swiper.min.js"></script>
    <script src="assets/js/lib/jquery.waypoints.min.js"></script>
    <script src="assets/js/lib/jquery.counterup.js"></script>
    <script src="assets/js/lib/pace.js"></script>
    <script src="assets/js/lib/scrollIt.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>