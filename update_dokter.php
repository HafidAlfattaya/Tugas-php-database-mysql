<?php
// include database connection file
include("koneksi.php");

// ambil data dari form
$id_dokter = $_POST['id_dokter'];
$nama_dokter = $_POST['nama_dokter'];
$alamat_dokter = $_POST['alamat_dokter'];
$nohp_dokter = $_POST['nohp_dokter'];
$id_poli = $_POST['id_poli'];
$keterangan_dokter = $_POST['keterangan_dokter'];

// cek apakah upload foto baru
if($_FILES['foto_dokter']['name'] != "")
{
	$foto_dokter = $_FILES['foto_dokter']['name'];
	$tmp = $_FILES['foto_dokter']['tmp_name'];
	move_uploaded_file($tmp, "foto/".$foto_dokter);

	// query update dengan foto
	$query = "UPDATE dokter SET 
		nama_dokter='$nama_dokter',
		alamat_dokter='$alamat_dokter',
		nohp_dokter='$nohp_dokter',
		id_poli='$id_poli',
		keterangan_dokter='$keterangan_dokter',
		foto_dokter='$foto_dokter'
		WHERE id_dokter='$id_dokter'";

}
else
{

	// query update tanpa foto
	$query = "UPDATE dokter SET 
		nama_dokter='$nama_dokter',
		alamat_dokter='$alamat_dokter',
		nohp_dokter='$nohp_dokter',
		id_poli='$id_poli',
		keterangan_dokter='$keterangan_dokter'
		WHERE id_dokter='$id_dokter'";

}

// jalankan query
$result = mysqli_query($connect,$query);

// redirect
header("Location:manage_dokter.php");

?>