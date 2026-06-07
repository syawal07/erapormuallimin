<?php 
$host = "localhost"; // Host name
$username = "admin_erapor_U5e12"; // Mysql username
$password = "yFqZVdM3zQ9VxKDQwrdG"; // Mysql password
$db_name = "admin_erapor"; // Database name

// create connection
$connect = new mysqli($host, $username, $password, $db_name);

// check connection 
if($connect->connect_error) {
	die("Connection Failed : " . $connect->connect_error);
} else {
	// echo "Successfully Connected";
};
$sql = "select * from konfigurasi";
$cekconfig = $connect->query($sql);
$cfg=$cekconfig->fetch_assoc();
$tapel_aktif=$cfg['tapel'];
$smt_aktif=$cfg['semester'];
$maintenis=$cfg['maintenis'];
$versi=$cfg['versi'];


//akses db konseling create connection
$connect_kons = new mysqli('localhost', 'admin_konseling_muin', 'HjRJeV4XJMBGJZLT4MHq', 'admin_konselingdb');

// check connection 
if($connect_kons->connect_error) {
	die("Connection Failed : " . $connect_kons->connect_error);
} else {
	// echo "Successfully Connected";
};
