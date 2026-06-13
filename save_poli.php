<?php
	// Load file koneksi.php
	include "koneksi.php";

	// Ambil Data yang Dikirim dari Form
	$nama = $_POST['nama_poli'];
	$keterangan = $_POST['keterangan_poli'];

	// Proses simpan ke Database
	$query = "INSERT INTO poli VALUES('', '".$nama."', '".$keterangan."')";
	$sql = mysqli_query($connect,$query); // Eksekusi/ Jalankan query dari variabel $query

	if($sql){ // Cek jika proses simpan ke database sukses atau tidak
	// Jika Sukses, Lakukan :
	header("location: manage_poli.php"); // Redirect ke halaman manage_pasien.php
	}else{
	// Jika Gagal, Lakukan :
	echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
	echo "<br><a href='tambah_poli.php'>Kembali Ke Form</a>";
	}
	?>