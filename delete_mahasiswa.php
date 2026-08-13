<?php
// include database connection file
include_once("koneksi.php");
 
// Get id from URL to delete that user
$id_mahasiswa = $_GET['id_mahasiswa'];
 
// Delete user row from table based on given id
$result = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id_mahasiswa=$id_mahasiswa");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:index.php");
?>