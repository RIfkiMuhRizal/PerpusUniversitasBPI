<?php
/*
	$myconnection = mysql_connect('localhost','stikesbh_fitri','soffan5758');
	$selectdb = mysql_select_db('stikesbh_perpus_app',$myconnection);
*/
	$myconnection = mysql_connect('localhost','root','');
	$selectdb = mysql_select_db('perpus_app',$myconnection);
	session_start();
	
	$header["login"] = "PERPUSTAKAAN STIKES BPI";
	$header["dashboard"] = "PERPUSTAKAAN STIKES BPI";
	$background["login"] = "../../assets/img/bgperpus.jpeg";
	$background["dashboard"] = "../../assets/img/bgperpus.jpeg";
	$logo["admin"] = "../../assets/img/logo.jpg";
	$project["name"] = "PERPUSTAKAAN STIKES BPI";
?>
