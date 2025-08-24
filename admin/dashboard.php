<?php 
    session_start();
    require '../koneksi.php';
    if(isset($_SESSION['admin'])){

}else {
  
    header("location:../login/login.php");
        echo "<script>alert('Harap Login Terlebih Dahulu...');</script>";
}


$periode_pmb= mysqli_query($koneksi, "SELECT periode_pmb FROM mhs_baru WHERE periode_pmb order by kode_pmb asc");
$jumlah_pmb= mysqli_query($koneksi, "SELECT jumlah_pmb FROM mhs_baru WHERE periode_pmb order by kode_pmb asc");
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

    <script src="Chart.bundle.js"></script>
    <script src="../js/chart-js-config.js"></script>
    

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
                    <h1 class="dash-title">Selamat Datang Admin</h1>
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card spur-card">
                                <div class="card-header">
                                    <div class="spur-card-icon">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <div class="spur-card-title"> Jam </div>
                                </div>

                                <div class="card-body ">
                                    <div class="spur-demo-alerts">
                                        <div class="alert alert-primary" role="alert" id="clock"></div>
                                        <script>
                                            setInterval(() => {
                                                let date = new Date()
                                                let clock = document.getElementById('clock')
                                                clock.innerHTML =
                                                    date.getHours()+":"+
                                                    date.getMinutes()+":"+
                                                    date.getSeconds()
                                            }, 1000);
                                        </script>
                                    </div>
                                </div>
                            </div>
                </div>

                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card spur-card">
                                <div class="card-header">
                                    <div class="spur-card-icon">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <div class="spur-card-title"> Grafik Penerimaan Mahasiswa Baru (PMB) </div>
                                    <div class="spur-card-menu">
                                        
                                    </div>
                                </div>
                                <div class="card-body spur-card-body-chart">
                                    <canvas id="spurChartjsTwoBars"></canvas>
                                    <script>
                                        var ctx = document.getElementById("spurChartjsTwoBars").getContext('2d');
                                        var myChart = new Chart(ctx, {
                                            type: 'bar',
                                            data: {
                                                labels: [<?php while ($b = mysqli_fetch_array($periode_pmb)) { echo '"' . $b['periode_pmb'] . '",';}?>],
                                                datasets: [{
                                                    label: 'Mahasiswa Baru',
                                                    data: [<?php while ($p = mysqli_fetch_array($jumlah_pmb)) { echo '"' . $p['jumlah_pmb'] . '",';}?>],
                                                    backgroundColor: [
                                                        'rgba(255, 99, 132, 0.2)',
                                                        'rgba(54, 162, 235, 0.2)',
                                                        'rgba(255, 206, 86, 0.2)',
                                                        'rgba(75, 192, 192, 0.2)',
                                                        'rgba(153, 102, 255, 0.2)',
                                                        'rgba(255, 159, 64, 0.2)'
                                                    ],
                                                },]
                                            },
                                            options: {
                                                legend: {
                                                    display: false
                                                },
                                                scales: {
                                                    yAxes: [{
                                                        ticks: {
                                                            beginAtZero: true
                                                        }
                                                    }]
                                                }
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>

                <div class="col-lg-6">
                            <div class="card spur-card">
                                <div class="card-header">
                                    <div class="spur-card-icon">
                                        <i class="fas fa-table"></i>
                                    </div>
                                    <div class="spur-card-title">Tabel Penerimaan Mahasiswa Baru (PMB)</div>
                                </div>
                                <div class="card-body ">
                                    <table class="table table-hover table-in-card">
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Periode PMB</th>
                                                <th scope="col">Jumlah PMB</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $no = 1; 
			                            $data = mysqli_query($koneksi,"select * from mhs_baru");
			                            while($d=mysqli_fetch_array($data)){
				                            ?>
				                            <tr>
					                            <td><?php echo $no++ ?></td>
					                            <td><?php echo $d['periode_pmb']; ?></td>
					                            <td><?php echo $d['jumlah_pmb']; ?></td>
				                            </tr>
				                        <?php 
			                            }
			                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>


                    

            </main>
            <center>
		


</body>
</html>
    
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="../assets/js/spur.js"></script>
     
 
	<script>
            var ctx = document.getElementById("myChart");
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [<?php while ($b = mysqli_fetch_array($periode_pmb)) { echo '"' . $b['periode_pmb'] . '",';}?>],
                    datasets: [{
                            label: 'Mahasiswa Baru',
                            data: [<?php while ($p = mysqli_fetch_array($jumlah_pmb)) { echo '"' . $p['jumlah_pmb'] . '",';}?>],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(153, 102, 255, 0.2)',
                                'rgba(255, 159, 64, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255,99,132,1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1
                        }]
                },
                options: {
                    scales: {
                        yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                }
                            }]
                    }
                }
            });
        </script>
