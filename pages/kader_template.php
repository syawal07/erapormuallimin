<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
$ptkid=$_SESSION['userid'];
date_default_timezone_set('Asia/Jakarta');
$waktu=date('Y-m-d H:i:s');

require_once ('../vendor/autoload.php');
require_once '../config/db_connect.php';
require_once 'PhpXlsxGenerator.php'; 
 
$fileName = "tpl_kader" . date('YmdHis') . ".xlsx";

$list_eks = array();
$tapel = $_POST['tapel'];
$smt = $_POST['smt'];
$kelas = $_POST['kelas'];

$excelData = array();


$query_kelas = $connect->query("SELECT nama_rombel FROM rombel WHERE id_rombel = '$kelas'")->fetch_assoc();
$exkelas = explode(" ",$query_kelas['nama_rombel']);
$tingkat = $exkelas[0];

if($tingkat == "VII"){
    $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 1")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 2")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    $sql_matkad3 = $connect->query("SELECT * FROM materi_kader WHERE id = 3")->fetch_assoc();
    if(!empty($sql_matkad3)){
        $matkad3 = $sql_matkad3['nama_materi']; 
    } else {
        $matkad3 = '';
    }
    $sql_matkad4 = $connect->query("SELECT * FROM materi_kader WHERE id = 4")->fetch_assoc();
    if(!empty($sql_matkad4)){
        $matkad4 = $sql_matkad4['nama_materi']; 
    } else {
        $matkad4 = '';
    }
    
    

} elseif($tingkat == "VIII"){
    $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 5")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 6")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    $sql_matkad3 = $connect->query("SELECT * FROM materi_kader WHERE id = 7")->fetch_assoc();
    if(!empty($sql_matkad3)){
        $matkad3 = $sql_matkad3['nama_materi']; 
    } else {
        $matkad3 = '';
    }

    $matkad4 = '';

} elseif($tingkat == "IX"){
     $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 8")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 9")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    $sql_matkad3 = $connect->query("SELECT * FROM materi_kader WHERE id = 10")->fetch_assoc();
    if(!empty($sql_matkad3)){
        $matkad3 = $sql_matkad3['nama_materi']; 
    } else {
        $matkad3 = '';
    }
    $sql_matkad4 = $connect->query("SELECT * FROM materi_kader WHERE id = 11")->fetch_assoc();
    if(!empty($sql_matkad4)){
        $matkad4 = $sql_matkad4['nama_materi']; 
    } else {
        $matkad4 = '';
    }
} elseif($tingkat == "X"){

    $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 12")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 13")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    $sql_matkad3 = $connect->query("SELECT * FROM materi_kader WHERE id = 14")->fetch_assoc();
    if(!empty($sql_matkad3)){
        $matkad3 = $sql_matkad3['nama_materi']; 
    } else {
        $matkad3 = '';
    }
    $sql_matkad4 = $connect->query("SELECT * FROM materi_kader WHERE id = 15")->fetch_assoc();
    if(!empty($sql_matkad4)){
        $matkad4 = $sql_matkad4['nama_materi']; 
    } else {
        $matkad4 = '';
    }

} elseif($tingkat == "XI"){
    $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 16")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 17")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    
    $matkad3 = '';
   
    $matkad4 = '';

} elseif($tingkat == "XII"){

    $sql_matkad1 = $connect->query("SELECT * FROM materi_kader WHERE id = 18")->fetch_assoc();
    if(!empty($sql_matkad1)){
        $matkad1 = $sql_matkad1['nama_materi']; 
    } else {
        $matkad1 = '';
    }

    $sql_matkad2 = $connect->query("SELECT * FROM materi_kader WHERE id = 19")->fetch_assoc();
    if(!empty($sql_matkad2)){
        $matkad2 = $sql_matkad2['nama_materi']; 
    } else {
        $matkad2 = '';
    }
    $sql_matkad3 = $connect->query("SELECT * FROM materi_kader WHERE id = 20")->fetch_assoc();
    if(!empty($sql_matkad3)){
        $matkad3 = $sql_matkad3['nama_materi']; 
    } else {
        $matkad3 = '';
    }

    $matkad4 = '';
}



$excelData[] = array('NIS', 'NAMA', 'KELAS',$matkad1, $matkad2, $matkad3, $matkad4);



$sql_tempat = $connect->query("SELECT siswa.peserta_didik_id, siswa.nis, penempatan.nama , rombel.nama_rombel
FROM penempatan 
LEFT JOIN rombel ON rombel.id_rombel = penempatan.rombel
LEFT JOIN siswa ON siswa.peserta_didik_id = penempatan.peserta_didik_id
WHERE penempatan.tapel = '$tapel' AND penempatan.rombel ='$kelas' 
GROUP BY penempatan.peserta_didik_id
ORDER BY penempatan.nama ASC");

if ($connect -> connect_errno) {
    echo "Failed to connect to MySQL: " . $connect -> connect_error;
    exit();
} 

while($data_tempat = $sql_tempat->fetch_assoc()){
    
    $excelData[] = [$data_tempat['nis'],$data_tempat['nama'],$data_tempat['nama_rombel']]; 
}


$xlsx = CodexWorld\PhpXlsxGenerator::fromArray( $excelData ); 
$xlsx->downloadAs($fileName); 

exit;

?>