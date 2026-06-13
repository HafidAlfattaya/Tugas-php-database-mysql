<!DOCTYPE html>
<html>
<head>
	<title>Halaman admin</title>
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="style_sheet.css">
    <link rel="icon" type="image/png" href="assets/logo-udinus.png">
</head>

<body>

<?php
session_start();

// cek login
if($_SESSION['level']==""){
	header("location:index.php?pesan=gagal");
}

include("koneksi.php");

// ambil id dokter
$id_dokter = $_GET['id'];

// query data dokter
$query = mysqli_query($connect,"SELECT * FROM dokter WHERE id_dokter='$id_dokter'");

$data = mysqli_fetch_array($query);
?>

<div class="top-left">

    <img src="./assets/logo-udinus.png" alt="logo-udinus">

    <p class="title">
        POLIKLINIK
    </p>

    <p class="define">
        Clinic Universitas Dian Nuswantoro
    </p>

</div>

<div class="top-right">

    <p class="page-title">

    <p>

		<b>Halaman Admin</b>

		<br>

		Halo :

		<b>

		<?php
			echo $_SESSION['username'];

			$username = $_SESSION["username"];

			function GetNama($username)
        	{
            	print $username;
        	}
		?>

		</b>

		<br>

		Anda telah login sebagai

		<b>

		<?php
			echo $_SESSION['level'];

			$level = $_SESSION["level"];

			function GetLevel($level)
        	{
            	print $level;
        	}
		?>

		</b>.

	  </p>

    </p>

    <div class="logout-button">

        <a href="logout.php">
            <b> Logout </b>
        </a>

    </div>

</div>

<div class="horizontal-menu">

    <img src="./assets/logo-udinus.png" alt="profile">

    <div class="nama">
        <h2><?php getNama($username) ?></h2>
        <h6><?php getLevel($level) ?></h6>
    </div>

    <ul>
        <li><a href="manage_dokter.php">Home</a></li>
		<li><a href="manage_dokter.php">Manage Dokter</a></li>
    </ul>

</div>

<div class="kotak_login">

	<p class="tulisan_login">UPDATE DOKTER</p>

	<form action="update_dokter.php" method="post" enctype="multipart/form-data">

		<input type="hidden"
			   name="id_dokter"
			   value="<?php echo $data['id_dokter']; ?>">

		<label>Nama Dokter</label>

		<input type="text"
			   name="nama_dokter"
			   class="form_login"
			   required="required"
			   value="<?php echo $data['nama_dokter']; ?>">

		<label>Alamat Dokter</label>

		<input type="text"
			   name="alamat_dokter"
			   class="form_login"
			   required="required"
			   value="<?php echo $data['alamat_dokter']; ?>">

		<label>No HP Dokter</label>

		<input type="text"
			   name="nohp_dokter"
			   class="form_login"
			   required="required"
			   value="<?php echo $data['nohp_dokter']; ?>">

        <label>Keterangan</label>

		<br>

		<select name="keterangan_dokter" id="keterangan_dokter">

			<option value="Ada"
			<?php if($data['keterangan_dokter']=="Ada") echo "selected"; ?>>
			Ada
			</option>

			<option value="Tidak"
			<?php if($data['keterangan_dokter']=="Tidak") echo "selected"; ?>>
			Tidak
			</option>

	    </select>

		<br>
		<br>

        <select name="id_poli"
				id="id_poli"
				onChange="tampilPoli()"
				required>

       			<option value="">--Pilih Poli--</option>

        		<?php

        		$sql = "SELECT * FROM poli";

        		$result = mysqli_query($connect, $sql);

        		while ($row = mysqli_fetch_assoc($result))
				{
					$selected = "";

					if($row['id_poli']==$data['id_poli']){
						$selected = "selected";
					}

            		echo "<option value='".$row['id_poli']."' $selected>"
                    .$row['id_poli']." - ".$row['nama_poli'].
                 	"</option>";
        		}
        		?>

		</select>

        <br>
        <br>

		<label>Nama Poli</label>

		<input type="text"
			   name="nama_poli"
			   class="form_login"
			   id="nama_poli"
			   readonly>

		<label>Foto Dokter</label>

		<br>

		<img src="foto/<?php echo $data['foto_dokter']; ?>"
			 width="100"
			 height="100"
			 id="preview">

		<br><br>

		<input type="file"
			   name="foto_dokter"
			   accept="image/*"
			   onChange="previewFoto(event)">

		<br/>
		<br/>

		<input type="submit"
			   class="tombol_login"
			   value="UPDATE">

		<br/>

	</form>

</div>

</body>

<script>

function tampilPoli()
{
	var select = document.getElementById("id_poli");

	var text = select.options[select.selectedIndex].text;

	var pecah = text.split(" - ");

	if (pecah.length > 1) {
		document.getElementById("nama_poli").value = pecah[1];
	} else {
		document.getElementById("nama_poli").value = "";
	}
}

function previewFoto(event)
{
	var gambar = document.getElementById("preview");

	gambar.src = URL.createObjectURL(event.target.files[0]);

	gambar.style.display = "block";
}

// otomatis tampil nama poli saat halaman dibuka
window.onload = tampilPoli;

</script>

</html>