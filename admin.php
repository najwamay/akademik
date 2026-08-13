<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim DESC");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
                    <a class="btn btn-primary mb-3" href="add_mahasiswa.php">Add Mahasiswa</a>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>NIM</th> <th>Nama</th> <th>Alamat</th> <th>Tanggal Lahir</th> <th>Gender</th> <th>Usia</th> <th>Aksi</th>
                        </tr>
                        <?php  
                        while($user_data = mysqli_fetch_array($result)) {         
                            echo "<tr>";
                            echo "<td>".$user_data['nim']."</td>";
                            echo "<td>".$user_data['nama']."</td>";
                            echo "<td>".$user_data['alamat']."</td>";
                            echo "<td>".$user_data['tgl_lahir']."</td>";
                            echo "<td>".$user_data['gender']."</td>";  
                            echo "<td>".$user_data['usia']."</td>";  
                            echo "<td><a href='edit_mahasiswa.php?id_mahasiswa=$user_data[id_mahasiswa]' class='btn btn-warning'>Edit</a> <a href='delete_mahasiswa.php?id_mahasiswa=$user_data[id_mahasiswa]' class='btn btn-danger'>Delete</a></td></tr>";        
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div> 
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>