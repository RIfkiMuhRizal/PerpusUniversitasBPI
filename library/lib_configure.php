<?php
	ini_set("memory_limit","64M");
	ini_set("max_execution_time","600");
	ini_set("max_input_time","600");

date_default_timezone_set("Asia/Jakarta"); 
	$datetime = date("Y-m-d H:i:s");	
	$skr = date("Y-m-d");
	$wkt = date("H:i:s");
	$perpage = "50";
	// $id_sem = 1;
	// $id_ta = 1;

	$erme = "Anda tidak mempunyai hak akses untuk membuka halaman ini."; //error message
	$esm1 = "Data tidak boleh kosong."; //error save message
	$ssm = "Data telah tersimpan."; //success save message
	$sum = "Data telah terupdate."; //success update message
	$deme = "Data sudah sukses terhapus."; //delete message
	$weme = "Selamat datang."; //welcome message
	$qem = "Ada kesalahan query"; //query eror message
	// $nmsd = "Sabilillah Islamic Primary School Sidoarjo";
	$lsm = "Session Expired"; //lost session message
	$btt = "Berita telah terkirim";

?>
