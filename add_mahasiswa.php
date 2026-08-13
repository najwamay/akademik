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
					<a href="index.php" class="btn btn-primary mb-3">Kembali</a>
                    <form action="add_mahasiswa.php" method="post">
                        <table width="25%" border="0">
                            <tr> 
                                <td>NIM</td>
                                <td><input type="text" name="nim"></td>
                            </tr>
                            <tr> 
                                <td>Nama</td>
                                <td><input type="text" name="nama"></td>
                            </tr>
                            <tr> 
                                <td>Alamat</td>
                                <td><input type="text" name="alamat"></td>
                            </tr>
                            <tr> 
                                <td>Tanggal Lahir</td>
                                <td><input type="date" name="tgl_lahir"></td>
                            </tr>
                            <tr> 
                                <td>Gender</td>
                                <td>
                                    <input type="radio" value="Laki-laki" name="gender" required> Laki-laki
                                    <input type="radio" value="Perempuan" name="gender" required> Perempuan
                                </td>
                            </tr>
                            <tr> 
                                <td>Usia</td>
                                <td><input type="text" name="usia"></td>
                            </tr>
                            <tr> 
                                <td></td>
                                <td><input type="submit" name="Submit" value="Tambah"></td>
                            </tr>
                        </table>
                    </form>
                    
                    <?php
                
                    // Check If form submitted, insert form data into users table.
                    if(isset($_POST['Submit'])) {
                        $nim = $_POST['nim'];
                        $nama = $_POST['nama'];
                        $alamat = $_POST['alamat'];
                        $tgl_lahir = $_POST['tgl_lahir'];
                        $gender = $_POST['gender'];
                        $usia = $_POST['usia'];
                        
                        // include database connection file
                        include_once("koneksi.php");
                                
                        // Insert user data into table
                        $result = mysqli_query($koneksi, "INSERT INTO mahasiswa(nim,nama,alamat,tgl_lahir,gender,usia) VALUES('$nim','$nama','$alamat','$tgl_lahir','$gender','$usia')");
                        
                        // Show message when user added
                        echo "Mahasiswa berhasil ditambahkan. <a href='index.php'>Lihat Daftar Mahasiswa</a>";
                    }
                    ?>			
				</div>
			</div>
		</div> 
	</main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>