<?php include "config/config.php"; ?>
<h2>Tambah Ekskul</h2>

<form method="post" action="">
	<label>Nama Ekskul</label><br>
	<input type="text" name="Nama_ekskul" required><br><br>

	<label>Nama Siswa</label><br>
	<input type="text" name="Nama_siswa" required><br><br>

	<label>Kelas</label><br>
	<input type="text" name="Kelas" required><br><br>

	<input type="submit" name="simpan" value="Simpan" class="btn">
</form>

<?php
if(isset($_POST['simpan'])){
	$ekskul = $_POST['Nama_ekskul'];
	$nama = $_POST['Nama_siswa'];
	$kelas = $_POST['Kelas'];

	mysqli_query($koneksi, "INSERT INTO eskul (Nama_ekskul, Nama_siswa, Kelas) VALUES ('$ekskul','$nama','$kelas')");
	echo "<script>alert('Data berhasil disimpan');window.location='index.php?page=data_ekskul';</script>";
}
?>
