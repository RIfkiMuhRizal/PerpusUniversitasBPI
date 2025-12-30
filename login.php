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
                            <li><a class="dropdown-item" href="jurnal.php?j=MTEtMS0wNg==">Jurnal Nasional</a></li>
                            <li><a class="dropdown-item" href="https://journal.fkm.ui.ac.id/kesmas/issue/archive">Jurnal Kesehatan Masyarakat Nasional</a></li>
                            <li><a class="dropdown-item" href="https://e-journal.ibi.or.id">Jurnal llmiah Bidan</a></li>
                            <li><a class="dropdown-item" href="https://journal.ibrahimy.ac.id">Jurnal llmiah Bidan Oksitosin</a></li>
                            <li><a class="dropdown-item" href="https://jkp.fkep.unpad.ac.id/index.php/jkp/issue/archive">Jurnal Keperawatan </a></li>
                            <li><a class="dropdown-item" href="https://ejournal.unisayogya.ac.id/index.php/jkk">Jurnal Kebidanan & Keperawatan </a></li>
                            <li><a class="dropdown-item" href="https://jurnal.ugm.ac.id/jkr/issue/archive">Jurnal Kesehatan Reproduksi</a></li>
                            <li><a class="dropdown-item" href="jurnal.php?j=MTEtMi0wNg==">Jurnal Internasional</a></li>
                            <li><a class="dropdown-item" href="www.jmwh.org">Journal of Midwifery & Women's Health </a></li>
                            <li><a class="dropdown-item" href="http://onlinetog.org">The Obstetrician & Gynaecologist </a></li>
                            <li><a class="dropdown-item" href="http://www.europeanjournalofmidwifery.eu/Archive">European Journal Of Midwifery </a></li>
                            <li><a class="dropdown-item" href="https://kubuku.id/download/perpustakaan-stikes-bpi/">E-book</a></li>
                            <li><a class="dropdown-item" href="jurnal.php?j=MTEtNC0wNg==">Repositori</a></li>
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
                            <a class="nav-link" href="http://localhost/perpus/app/html/login/">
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
            
            </div>
        </section>
        <!-- ====== end blog-slider ====== -->


        <!-- ====== start all-news ====== -->
        <section class="all-news section-padding blog bg-transparent style-3">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <form action="login.php" method="POST">
<?php
if(isset($_POST["username"]) && $_POST["password"]) {
	$query="select * from login_user where user_name = '".$_POST["username"]."' AND user_pass = '".$_POST["password"]."' order by user_pass desc";
    $ViewData=sAllData($query);
    for($a=0,$b=count($ViewData);$a<$b;$a++) {
        $nama = $ViewData[$a]["user_nama"];
    }
    echo "<script>window.alert('Selamat, login anda sukses ".$nama."!');location.href='app/html/dashboards/".$_POST["files"]."';</script>";
}


?>
                        <table border="0" width="100%">
                            <tr>
                                <td align="center" width="30%"> Username</td>
                                <td width="2%">:</td>
                                <td width="68%"><input type="text" name="username"></td>
                            </tr>
                            <tr>
                                <td align="center"> Password </td>
                                <td>:</td>
                                <td>
                                    <input type="password" name="password">
                                    <input type="hidden" name="files" value="<?php echo $_GET["files"];?>">
                                </td>
                            </tr>
                            <tr>
                                <td align="center"> &nbsp; </td>
                                <td> &nbsp;</td>
                                <td>
                                    <input type="submit" name="Login">
                                </td>
                            </tr>
                        </table>
                        </form>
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