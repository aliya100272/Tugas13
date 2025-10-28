<!DOCTYPE html>
<html>
<head>
	<title>CRUD Ekskul Dinamis</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<script type="text/javascript" src="jquery.js"></script>
</head>
<body>
<div class="content">
	<header>
		<h1 class="judul">📚 CRUD Ekskul Dinamis</h1>
		<h3 class="deskripsi">Contoh Halaman Web Dinamis Dengan PHP</h3>
	</header>
 
	<div class="menu">
		<ul>
			<li><a href="index.php?page=home">Home</a></li>
			<li><a href="index.php?page=data_ekskul">Data Ekskul</a></li>
			<li><a href="index.php?page=tambah">Tambah Ekskul</a></li>
			<li><a href="index.php?page=tentang">Tentang</a></li>
		</ul>
	</div>

	<div class="badan">
		<?php 
			if(isset($_GET['page'])){
				switch ($_GET['page']) {
					case 'home': include "halaman/home.php"; break;
					case 'data_ekskul': include "halaman/data_ekskul.php"; break;
					case 'tambah': include "halaman/tambah.php"; break;
					case 'edit': include "halaman/edit.php"; break;
					case 'hapus': include "halaman/hapus.php"; break;
					case 'tentang': include "halaman/tentang.php"; break;
					default: echo "<center><h3>Halaman tidak ditemukan!</h3></center>"; break;
				}
			}else{
				include "halaman/home.php";
			}
		?>
	</div>

	<footer>
		<p>&copy; <?= date('Y'); ?> CRUD Ekskul Dinamis | by <b>Mudri^-^</b></p>
	</footer>
</div>
</body>
</html>
