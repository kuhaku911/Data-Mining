<?php 
    session_start();
    require '../koneksi.php';
    if(isset($_SESSION['admin'])){

}else {
  
    header("location:../login/login.php");
        echo "<script>alert('Harap Login Terlebih Dahulu...');</script>";
}

if(isset($_POST['update']))
{
	$id=$_POST['id'];
	$namalengkap=$_POST['nama_user'];
	$username=$_POST['username'];
	$password=$_POST['passlogin'];
$edit= mysqli_query($koneksi, "UPDATE login_regis SET nama_user='$namalengkap', username='$username', passlogin='$password' WHERE usertype='admin' order by id_user=$id ASC");
header("Location: edit_user.php?id=$id");
}
?>
<?php 
    $id= $_GET['id'];

    $edit = mysqli_query($koneksi, "SELECT * FROM login_regis WHERE usertype='admin' order by id_user=$id ASC");
    while($userdata = mysqli_fetch_array($edit)){
        $namalengkap = $userdata['nama_user'];
        $username = $userdata['username'];
        $password = $userdata['passlogin'];
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css" integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600|Open+Sans:400,600,700" rel="stylesheet">

    <!-- Favicons -->
    <link href="../assets/img/unsera.ico" rel="icon">
    
    <link rel="stylesheet" href="../assets/css/spur.css">
    <link rel="stylesheet" href="../assets/js/chart-js-config.js">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.3/Chart.bundle.min.js"></script>
    <title>Data Mining - Metode Forecasting</title>

</head>

<body>
    <div class="dash">
        <div class="dash-nav dash-nav-dark">
            <header>
                <a href="#!" class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </a>
                <a href="#" class="spur-logo"><i class="fas fa-address-card"></i> <span>Dashboard</span></a>
            </header>

            <nav class="dash-nav-list">
                <a href="dashboard.php" class="dash-nav-item">
                    <i class="fas fa-home"></i> Dashboard </a>
                <div class="dash-nav-dropdown">
                    <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                    <i class="fas fa-user"></i> Account </a>
                    <div class="dash-nav-dropdown-menu">
                        <a href="user_admin.php" class="dash-nav-dropdown-item">Admin</a>
                    </div>
                </div>

                <div class="dash-nav-dropdown">
                    <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                        <i class="fas fa-chart-bar"></i> Metode </a>
                    <div class="dash-nav-dropdown-menu">
                        <a href="forecasting.php" class="dash-nav-dropdown-item">Forecasting</a>
                    </div>
                </div>

            </nav>
        </div>

        <div class="dash-app">
            <header class="dash-toolbar">
                <a href="#!" class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </a>
                <a href="#!" class="searchbox-toggle">
                    <i class="fas fa-search"></i>
                </a>

                <script type='text/javascript'>
                    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    var date = new Date();
                    var day = date.getDate();
                    var month = date.getMonth();
                    var thisDay = date.getDay(),
                        thisDay = myDays[thisDay];
                    var yy = date.getYear();
                    var year = (yy < 1000) ? yy + 1900 : yy;
                        document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);            
                </script>

               <div class="tools">
                    
                    
                    <div class="dropdown tools-item">
                        <a href="#" class="" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class='fas fa-power-off' style='font-size:24px'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
                            <a class="dropdown-item" href="logout.php" onclick="return confirm('Apakah anda ingin keluar?');">Logout</a>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="dash-content">
                <div class="container-fluid">
                    <h1 class="dash-title">Edit User</h1>
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card spur-card">
                                <div class="card-header">
                                    <div class="spur-card-icon">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <div class="spur-card-title"> Tabel Edit </div>
                                </div>
                                <div class="card-body ">
                                    <form method="POST" action="edit_user.php" >
                                    <input type="hidden" name="id" value="<?php echo $_GET['id'];?>">
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Nama Lengkap</label>
                                            <input type="text" name="nama_user" class="form-control" id="exampleFormControlInput1" value="<?php echo $namalengkap;?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Username</label>
                                            <input type="text" name="username" class="form-control" id="exampleFormControlInput1" value="<?php echo $username;?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Password</label>
                                            <input type="password" name="passlogin" class="form-control" id="exampleFormControlInput1" value="<?php echo $password;?>">
                                        </div>
                                        <button type="submit" name="update" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    

                </div>
            </main>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="../assets/js/spur.js"></script>
</body>

</html>