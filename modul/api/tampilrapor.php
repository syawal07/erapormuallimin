<?php
ini_set('display_errors', 1); // Enable error display
ini_set('display_startup_errors', 1); // Show startup errors
error_reporting(E_ALL); // Report all types of errors
require_once '../../config/db_connect.php';

$idsiswa = $_POST['id'];
$tapel = $_POST['tapel'];
$semester = $_POST['semester'];
$kelas = $_POST['kelas'];

// echo $idsiswa.'<br>';
// echo $tapel.'<br>';
// echo $semester.'<br>';
// echo $kelas.'<br>';


$sql4 = "select raport_ikm.*, mapel.nama_mapel 
from raport_ikm 
left join mapel on mapel.id_mapel = raport_ikm.mapel
where id_pd='$idsiswa' and kelas='$kelas' and smt='$semester' and tapel='$tapel' order by nama_mapel ASC";

$query4 = $connect->query($sql4);

if (!$query4) {
    printf("Error message: %s\n", mysqli_error($connect));
}

// var_dump($query4);
$nilai = [];
while($dtapel = $query4->fetch_assoc()){
    $nilai[] = $dtapel;
}

if(!empty($nilai)){
    $json = ['status'=>'OK','data'=>$nilai];
} else {
    $json = ['status'=>'FAIL', 'msg'=>'Data rapor tidak tersedia'];
}

echo json_encode($json);

