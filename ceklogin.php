<?php
	session_start();
	require "db.php";
	$nama_user = $_POST['username'];
	$kata_kunci = $_POST['passwrod'];
	$qcekdata = mysqli_query($conn,"select * from admins where username = '$nama_user' and password = '$kata_kunci'");
	$ada = mysqli_num_rows($qcekdata);
	if ($ada > 0)
	{
		$tdata = mysqli_fetch_array($qcekdata);
		$_SESSION['nama_user123'] = $tdata['username'];
		$_SESSION['kata_kunci123'] = $tdata['password'];
		header("location:admin_dashboard.php");
	} else
	{
		header("location:login.php");
	}
?>
