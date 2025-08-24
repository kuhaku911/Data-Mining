<?php
require '../koneksi.php';
if($_SERVER["REQUEST_METHOD"]=="POST")
{
	$username=$_POST["username"];
	$password=$_POST["password"];

    session_start();

	$sql="SELECT * FROM login_regis WHERE username='$username' AND passlogin='$password'";
    $result=mysqli_query($koneksi,$sql);
	$row=mysqli_fetch_assoc($result);

	if($row["usertype"]=="user")
	{
		
		$_SESSION["user"] = $row;
		echo "<script>alert('Anda Berhasil Login')</script>";
		echo "<script>location='homepage.php'</script>";
	}

	elseif($row["usertype"]=="admin")
	{	
		$_SESSION["admin"] = $row;
		echo "<script>alert('Anda Berhasil Login')</script>";
		echo "<script>location='../admin/dashboard.php'</script>";
	}

	else{
		header('location:login.php?pesan=gagal');
	}
}