<?php 
include "config/config.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM eskul WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Ekskul</h2>
<form method="post" action="">
	<label>Nama Ekskul</label><br>
	<input type="text" name="Nama_ekskul" value="<?= $d['Nama_ekskul']; ?>"><br><br>

	<label>Nama Siswa</label><br>
	<input type="text" name="Nama_siswa" value="<?= $d['Nama_siswa']; ?>"><br><br>

	<label>Kelas</label><br>
	<input type="text" name="Kelas" value="<?= $d['Kelas']; ?>"><br><br>

	<input type="submit" name="update" value="Update" class="btn">
</form>

<?php
if(isset($_POST['update'])){
	$ekskul = $_POST['Nama_ekskul'];
	$nama = $_POST['Nama_siswa'];
	$kelas = $_POST['Kelas'];

	mysqli_query($koneksi, "UPDATE eskul SET Nama_ekskul='$ekskul', Nama_siswa='$nama', Kelas='$kelas' WHERE id='$id'");
	echo "<script>alert('Data berhasil diperbarui');window.location='index.php?page=data_ekskul';</script>";
}
?>
