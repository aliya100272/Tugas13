<?php include "config/config.php"; ?>
<h2>Data Ekskul</h2>
<a href="index.php?page=tambah" class="btn">+ Tambah Ekskul</a>
<br><br>
<table>
	<tr>
		<th>ID</th>
		<th>Nama Ekskul</th>
		<th>Nama Siswa</th>
		<th>Kelas</th>
		<th>Aksi</th>
	</tr>
	<?php
	$data = mysqli_query($koneksi, "SELECT * FROM eskul");
	while($d = mysqli_fetch_array($data)){
	?>
	<tr>
		<td><?= $d['id']; ?></td>
		<td><?= $d['Nama_ekskul']; ?></td>
		<td><?= $d['Nama_siswa']; ?></td>
		<td><?= $d['Kelas']; ?></td>
		<td>
			<a class="btn" href="index.php?page=edit&id=<?= $d['id']; ?>">Edit</a>
			<a class="btn" style="background:#d62828" href="index.php?page=hapus&id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
		</td>
	</tr>
	<?php } ?>
</table>
