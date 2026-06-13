<!DOCTYPE html>
<html>
<head>
	<title>Halaman Admin</title>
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
        <li><a href="manage_daftar.php">Daftar Periksa</a></li>
        <li><a href="manage_antrian_daftar_pasien.php">Daftar Antrian</a></li>
    </ul>

</div>

<div class="content">

    <div style="margin-top:100px;margin-left:250px">

        <h4>
			<a href="tambah_pasien.php">
				Tambah Data Pasien
			</a>
		</h4>

        <table width="1100" style="padding: 15px;">

            <tr style="background-color: #04AA6D; color: white;">

                <th width="5%">
                    ID Pasien
                </th>

                <th width="20%">
                    Nama Pasien
                </th>

                <th width="20%">
                    Alamat Pasien
                </th>

				<th width="20%">
                    No KTP Pasien
                </th>

				<th width="20%">
                    No HP Pasien
                </th>

                <th width="20%">
                    Norm Pasien
                </th>

                <th width="25%">
                    Action
                </th>

            </tr>

<?php

include "koneksi.php";

$query = mysqli_query($connect ,"SELECT * FROM pasien");

while($data = mysqli_fetch_array($query))
{
?>

<tr>

    <td>
        <?php echo $data['id_pasien']; ?>
    </td>

    <td>
        <?php echo $data['nama_pasien']; ?>
    </td>

    <td>
        <?php echo $data['alamat_pasien']; ?>
    </td>

	<td>
        <?php echo $data['noktp_pasien']; ?>
    </td>

    <td>
        <?php echo $data['nohp_pasien']; ?>
    </td>

    <td>
        <?php echo $data['norm_pasien']; ?>
    </td>

    <td>

        <?php
		echo "<a href='edit_pasien.php?id=".$data['id_pasien']."'>Edit || </a>";

		echo "<a href='hapus_pasien.php?id=".$data['id_pasien']."'>Hapus</a>";
		?>

    </td>
</tr>
<?php
}
?>
      </table>
    </div>
</div>
</body>
</html>