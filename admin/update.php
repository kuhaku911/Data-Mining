<?php
	include '../koneksi.php';
	extract($_POST);
	$row = mysqli_query($koneksi,"update mhs_baru set periode_pmb='$periode_pmb', jumlah_pmb='$jumlah_pmb' where kode_pmb='$kode_pmb' ");
	if($row==1){
		header('location:forecasting.php');
	}

?>