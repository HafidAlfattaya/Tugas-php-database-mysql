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

	// cek apakah yang mengakses halaman ini sudah login
	if($_SESSION['level']==""){
		header("location:index.php?pesan=gagal");
	}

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
			Halo : <b><?php echo $_SESSION['username']; 
			 			$username = $_SESSION["username"];
						 function GetNama($username)
        					{
            					print $username;
        					}
			          ?></b>
			<br>
			</b> Anda telah login sebagai <b><?php echo $_SESSION['level']; 
						 $level = $_SESSION["level"];
						 function GetLevel($level)
        					{
            					print $level;
        					}
			          ?></b>.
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
            <li><a href="halaman_user.php">Home</a></li>
			<li><a href="manage_dokter.php">Manage Dokter</a></li>
        </ul>
    </div>
	// Display selected user data based on id
// Getting id from url
<?php
// Display selected user data based on id
// Getting id from url
include "koneksi.php";
$id = $_GET['id'];
$query = "SELECT * FROM pasien WHERE id_pasien='$id'";
$sql = mysqli_query($connect,$query);

while($data = mysqli_fetch_array($sql))
{
    $id = $data['id_pasien'];
    $nama = $data['nama_pasien'];
    $alamat = $data['alamat_pasien'];
    $noktp = $data['noktp_pasien'];
    $nohp = $data['nohp_pasien'];
    $norm = $data['norm_pasien'];
}
?>
		<div style="margin-top:100px;margin-left:250px;margin-right:250px">
	    <div class="kota_login">
        <p class="tulisan_login">Update Pasien</p>

		<form action="update_pasien.php" method="post">

			<label>Id Pasien</label>
			<input type="text" name="id_pasien" class="form_login"
			value="<?php echo $id; ?>" required>

			<label>Nama Pasien</label>
			<input type="text" name="nama_pasien" class="form_login"
			value="<?php echo $nama; ?>" required>

			<label>Alamat Pasien</label>
			<input type="text" name="alamat_pasien" class="form_login"
			value="<?php echo $alamat; ?>" required>

			<label>No KTP Pasien</label>
			<input type="text" name="noktp_pasien" class="form_login"
			value="<?php echo $noktp; ?>" required>

			<label>No HP Pasien</label>
			<input type="text" name="nohp_pasien" class="form_login"
			value="<?php echo $nohp; ?>" required>

			<label>No RM Pasien</label>
			<input type="text" name="norm_pasien" class="form_login"
			value="<?php echo $norm; ?>" required>

			<input type="submit" class="tombol_login_baru" value="UPDATE">

		</form>
	</div>
</body>
</html>