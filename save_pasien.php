<?php
	// Load file koneksi.php
	include "koneksi.php";

	// Ambil Data yang Dikirim dari Form
	$nama = $_POST['nama_pasien'];
	$alamat = $_POST['alamat_pasien'];
	$noktp = $_POST['noktp_pasien'];
	$nohp = $_POST['nohp_pasien'];
	$norm = $_POST['norm_pasien'];
	// Proses simpan ke Database
	$query = "INSERT INTO pasien VALUES('', '".$nama."', '".$alamat."', '".$noktp."', '".$nohp."', '".$norm."')";
	$sql = mysqli_query($connect,$query); // Eksekusi/ Jalankan query dari variabel $query

	if($sql){ // Cek jika proses simpan ke database sukses atau tidak
	// Jika Sukses, Lakukan :
	header("location: manage_pasien.php"); // Redirect ke halaman manage_pasien.php
	}else{
	// Jika Gagal, Lakukan :
	echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
	echo "<br><a href='tambah_pasien.php'>Kembali Ke Form</a>";
	}
	?>