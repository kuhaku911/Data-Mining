<?php
	include '../koneksi.php';
	extract($_POST);
	if(isset($_POST['simpan'])){
		mysqli_query($koneksi,"insert into mhs_baru values('','$periode','$jumlah')");
		header('location:forecasting.php');
	}
?>