<?php
// include database connection file
include_once("koneksi.php");
 
// Check if form is submitted for user update, then redirect to homepage after update
if(isset($_POST['update']))
{	
	$id_mahasiswa = $_POST['id_mahasiswa'];
    $nama=$_POST['nama'];
	$alamat=$_POST['alamat'];
	$tgl_lahir=$_POST['tgl_lahir'];
    $gender=$_POST['gender'];
    $usia=$_POST['usia'];
		
	// update user data
	$result = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama',alamat='$alamat',tgl_lahir='$tgl_lahir',gender='$gender',usia='$usia' WHERE id_mahasiswa=$id_mahasiswa");
	
	// Redirect to homepage to display updated user in list
	header("Location: index.php");
}
?>
<?php
// Display selected user data based on id
// Getting id from url
$id_mahasiswa = $_GET['id_mahasiswa'];
 
// Fetech user data based on id
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mahasiswa=$id_mahasiswa");
 
while($user_data = mysqli_fetch_array($result))
{
	$nama = $user_data['nama'];
    $alamat = $user_data['alamat'];
	$tgl_lahir = $user_data['tgl_lahir'];
	$gender = $user_data['gender'];
	$usia = $user_data['usia'];
}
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
					Edit Mahasiswa
				</div>
				<div class="card-body">
					<a href="index.php" class="btn btn-primary mb-3">Kembali</a>
                    <form action="edit_mahasiswa.php" method="post" name="form1">
                        <table border="0">
                            <tr> 
                                <td>Name</td>
                                <td><input type="text" name="nama" value=<?php echo $nama;?>></td>
                            </tr>
                            <tr> 
                                <td>Alamat</td>
                                <td><input type="text" name="alamat" value=<?php echo $alamat;?>></td>
                            </tr>
                            <tr> 
                                <td>Tanggal Lahir</td>
                                <td><input type="date" name="tgl_lahir" value=<?php echo $tgl_lahir;?>></td>
                            </tr>
                            <tr> 
                                <td>Gender</td>
                                <td><input type="text" name="gender" value=<?php echo $gender;?>></td>
                            </tr>
                            <tr> 
                                <td>Usia</td>
                                <td><input type="text" name="usia" value=<?php echo $usia;?>></td>
                            </tr>
                            <tr>
                                <td><input type="hidden" name="id_mahasiswa" value=<?php echo $_GET['id_mahasiswa'];?>></td>
                                <td><input type="submit" name="update" value="Update"></td>
                            </tr>
                        </table>
                    </form>
				</div>
			</div>
		</div> 
	</main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>