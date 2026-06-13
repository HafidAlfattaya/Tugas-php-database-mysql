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
        <li><a href="halaman_admin.php">Home</a></li>
		<li><a href="manage_pasien.php">Manage Pasien</a></li>
    </ul>

</div>

<div class="kotak_login">

	<p class="tulisan_login">Tambah Pasien</p>

	<form action="save_pasien.php" method="post">

		<label>Nama Pasien</label>
		<input type="text" name="nama_poli" class="form_login" id="nama_poli" readonly>

		<label>Alamat Pasien</label>

		<input type="text" 
			   name="alamat_pasien" 
			   class="form_login" 
			   placeholder="Alamat Pasien .." 
			   required="required">

		<label>No KTP Pasien</label>

		<input type="text" 
			   name="noktp_pasien" 
			   class="form_login" 
			   placeholder="No KTP Pasien .." 
			   required="required">

		<label>No HP Pasien</label>

		<input type="text" 
			   name="nohp_pasien" 
			   class="form_login" 
			   placeholder="No HP Pasien .." 
			   required="required">

		<label>No RM Pasien</label>

		<input type="text" 
			   name="norm_pasien" 
			   class="form_login" 
			   placeholder="No RM Pasien .." 
			   required="required">

		<input type="submit" 
			   class="tombol_login" 
			   value="SAVE">

		<br/>

	</form>
		
</div>

</body>
</html>