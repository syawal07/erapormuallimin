<?php
session_start();
$level = $_SESSION['level'];
require_once '../../config/db_connect.php';
$kelas=$_GET['kelas'];
$mpid=$_GET['mpid'];
$smt=$_GET['smt'];
$peta=$_GET['peta'];
$tema=$_GET['tema'];
$ab=substr($kelas,0,1);

	$sql4 = "select * from pemetaan where kelas='$kelas' and smt='$smt' and kd_aspek='$peta' and mapel='$mpid' and tema='$tema' order by nama_peta asc";
	$query4 = $connect->query($sql4);
	echo '<option value="0">Pilih KD</option>';
	while($s=$query4->fetch_assoc()){
		echo "<option value='".$s['nama_peta']."'>".$s['nama_peta']."</option>";
	}
?>