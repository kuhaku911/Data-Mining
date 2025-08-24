<?php
	include '../koneksi.php';
	$id = $_GET['id'];
	$row = mysqli_query($koneksi,"delete from mhs_baru where kode_pmb=".$id);
	if($row==1){
		header('location:forecasting.php');
	}
?>