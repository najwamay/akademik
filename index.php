<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim DESC");

$total_query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM mahasiswa");
$total_data = mysqli_fetch_assoc($total_query)['total'];

$gender_query = mysqli_query($koneksi, "
    SELECT gender, COUNT(*) AS jumlah
    FROM mahasiswa
    GROUP BY gender
");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.8/datatables.min.css" rel="stylesheet" integrity="sha384-nD9P196GmYuiIASpxI7+7/0LqD6BBA74CfgIOSQUo7brmKKeph8lSEMm2sGgSAvK" crossorigin="anonymous">
  </head>
  <body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php">ADMIN</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="container mt-3">
            <div class="card">
                <div class="card-header">
                    Daftar Mahasiswa
                </div>
                <div class="card-body">
                    <h5>Total Data Mahasiswa: <?php echo $total_data; ?></h5>
                    <ul class="list-group">
                    <?php while ($g = mysqli_fetch_assoc($gender_query)) { ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo $g['gender']; ?>
                        <span class="badge bg-primary rounded-pill"><?php echo $g['jumlah']; ?></span>
                        </li>
                    <?php } ?>
                    </ul>
                </div>
                <div class="card-body">
                    <table id="tabel-data" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>NIM</th> <th>Nama</th> <th>Alamat</th> <th>Tanggal Lahir</th> <th>Gender</th> <th>Usia</th>
                            </tr>
                        </thead>
                        
                        <?php  
                        while($user_data = mysqli_fetch_array($result)) {         
                            echo "<tr>";
                            echo "<td>".$user_data['nim']."</td>";
                            echo "<td>".$user_data['nama']."</td>";
                            echo "<td>".$user_data['alamat']."</td>";
                            echo "<td>".$user_data['tgl_lahir']."</td>";
                            echo "<td>".$user_data['gender']."</td>";  
                            echo "<td>".$user_data['usia']."</td>";  
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div> 
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.8/datatables.min.js" integrity="sha384-pszF7QvU8ChuuhQBJGIvzVEcojfpYqQOVG2PaXES4M4Mcn+1CqfQ4r1b/mpdtn/6" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $(document).ready( function () {
            $('#tabel-data').DataTable();
        } );
    </script>
  </body>
</html>