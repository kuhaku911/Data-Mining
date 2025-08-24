<?php 
    session_start();
    require '../koneksi.php';
    if(isset($_SESSION['admin'])){

}else {
  
    header("location:../login/login.php");
        echo "<script>alert('Harap Login Terlebih Dahulu...');</script>";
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
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/js/chart-js-config.js">
    

    
    <link rel="stylesheet" href="../css/font-awesome.min.css">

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
                    <h3 class="dash-title">Data Penerimaan Mahasiswa Baru Universitas Serang Raya menggunakan metode Forecasting</h3>
                    <button class="btn btn-success" onclick="showForm()"><i class="fa fa-plus"></i> Tambah Data</button>
                    <div style="clear:both"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card spur-card">
                                <div class="card-header">
                                    <div class="spur-card-icon">
                                        <i class="fas fa-table"></i>
                                    </div>
                                    <div class="spur-card-title">Tabel Data</div>
                                </div>
                                <div class="card-body ">
                                    <table class="table table-in-card">
                                        <thead>
                                            <tr>
                                                <th scope="col">No.</th>
                                                <th scope="col">Periode/Tahun</th>
                                                <th scope="col">Jumlah Mahasiswa Baru</th>
                                                <th scope="col">X</th>
                                                <th scope="col">Y</th>
                                                <th scope="col">XX</th>
                                                <th scope="col">XY</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                            <?php
                                                $no = 0;
                                                $x = -1;
                                                $total_x = 0;
                                                $total_y = 0;
                                                $total_xx = 0;
                                                $total_xy = 0;
                                                $query = mysqli_query($koneksi,"select * from mhs_baru");
                                                while($dt = mysqli_fetch_object($query)){
                                                    $no++;
                                                    $y = $dt->jumlah_pmb;
                                                    $x++;
                                                    $xx = $x * $x;
                                                    $xy = $x * $y;
                                                    $total_x = $total_x + $x;
                                                    $total_y = $total_y + $y;
                                                    $total_xx = $total_xx + $xx;
                                                    $total_xy = $total_xy + $xy;
                                            ?>
                                        </thead>
                                        <tbody>
                                           
                                            <tr>
                                                
                                               <td><?php echo $no ?></td>
                <td><?php echo $dt->periode_pmb ?></td>
                <td><?php echo $y ?> Mahasiswa/i</td>
                <td><?php echo $x ?></td>
                <td><?php echo $y ?></td>
                <td><?php echo $xx = $x * $x?></td>
                <td><?php echo $xy = $x * $y?></td>
                <td>
                    <a href="hapus.php?id=<?php echo $dt->kode_pmb ?>" class="btn btn-danger"
                    onclick="javascript:return confirm('Apakah ingin menghapus data mahasiswa ?')"><i class="fas fa-trash-alt"></i></a>
                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?php echo $dt->kode_pmb ?>"><i class="fa fa-pencil"></i></button>
                    <div id="myModal<?php echo $dt->kode_pmb?>" class="modal fade" role="dialog">
                        <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal"><!--&times;--></button>
                                <h4 class="modal-title">Edit Data Mahasiswa Baru</h4>
                            </div>
                            <div class="modal-body">
                                <form action="update.php" method="post">
                                    <div class="form-group">
                                        <label for="">Kode PMB</label>
                                        <input type="text" name="kode_pmb" class="form-control" value="<?=  $dt->kode_pmb; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Periode PMB</label>
                                        <input type="text" name="periode_pmb" class="form-control" value="<?= $dt->periode_pmb ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Jumlah PMB</label>
                                        <input type="text" name="jumlah_pmb" class="form-control" value="<?= $dt->jumlah_pmb ?>">
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                            </div>

                        </div>
                    </div>
                </td>
                                                

                                            </tr>
                                            <?php
                
                }
            ?>
            <tr id="form-insert" style="display:none">
                <td>
                    <button class="btn btn-warning" onclick="hideForm()"><i class="fa fa-close"></i></button>
                </td>
                    <!-- form tambah data -->
                    <?php 
                        $q_thn = mysqli_query($koneksi,"select max(periode_pmb) from mhs_baru");
                        
                        foreach (mysqli_fetch_assoc($q_thn) as $key ) {
                            $periode =  $key+1;
                        }
                    ?>

                    <form action="<?= 'simpan.php' ?>" method="post">
                        <td><input type="text" name="periode" class="form-control" id="periode" placeholder="Masukkan Periode" value="<?= @$periode ?>" readonly></td>
                        <td><input type="text" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan Jumlah" required></td>
                        <td>
                            <button name="simpan" type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        </td>
                    </form>
                    </tr>
                    <tr>
                <td colspan="3">Jumlah</td>
                <td><?php echo $total_x;?></td>
                <td><?php echo $total_y;?></td>
                <td><?php echo $total_xx;?></td>
                <td><?php echo $total_xy;?></td>
            </tr>
            <tr>
                <td colspan="3">Rata-rata</td>
                <td><?php echo $total_x/$no; ?></td>
                <td><?php echo $total_y/$no ?></td>
            </tr>
                                            
                                        </tbody>
                                    </table>
                                    <?php
        error_reporting(0);
        $total_xy;
        $total_x;
        
        $b1 = ($total_xy -(($total_x * $total_y)/$no))/($total_xx - (($total_x * $total_x)/$no));
        $total_y;
        $b0 = ($total_y/$no) - ($b1 * ($total_x/$no));
        echo "Rumus Regresi Linear <br> y = $b0 + $b1 x <br>";
    ?>
    <form method="post" action="?p=prediksi" class="form-inline">
        Peramalan Untuk 
        <select name="list_pilihan" id="list_pilihan" class="form-control">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
        </select>
        Tahun Berikutnya <button type="submit" name="prediksi" class="btn btn-info"><i class="fa fa-refresh"></i> Prediksi</button>
    </form>
    <?php
        extract($_POST);
        if($_GET['p']=='prediksi'){
            $x = $x + $list_pilihan;
            $y = $b0 + $b1 * $x;
            echo "<h3>Prediksi untuk $list_pilihan Tahun Berikutnya adalah $y</h3>";
        }
    ?>

    <div style="clear:both"></div>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script type="text/javascript">
    function showForm(){
        if($("#form-insert").is(':hidden')==true){
            $("#form-insert").show();
            $("#jumlah").focus();
        }
    }
    function hideForm(){
        $("#form-insert").hide();
    }
</script>

                                </div>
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