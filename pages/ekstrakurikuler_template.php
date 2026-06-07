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
// Include XLSX generator library 
require_once 'PhpXlsxGenerator.php'; 
 
// Excel file name for download 
$fileName = "tpl_ekskul" . date('YmdHis') . ".xlsx"; 


// Define column names 

if(empty($_POST['ekskul'])){
   ?>
   <script>
    alert('Silahkan pilih Ekstrakurikuler terlebih dahulu.');
    window.location.href = 'ekstrakurikuler';
   </script>
   <?php
} else {
    

        $list_eks = array();
        $ekskul=$_POST['ekskul'];
        $tapel = $_POST['tapel'];
        $smt = $_POST['smt'];
        $kelas = $_POST['kelas'];

        if(!empty($ekskul[0])){
            $query1 = $connect->query("SELECT * FROM ekskul WHERE id_ekskul = '$ekskul[0]'");
            $dataeks1 = $query1->fetch_assoc();
            $dataeks1_tks = $dataeks1['nama_ekskul'];
        } else {
            $dataeks1_tks = '';
        }

        if(!empty($ekskul[1])){
            $query2 = $connect->query("SELECT * FROM ekskul WHERE id_ekskul = '$ekskul[1]'");
            $dataeks2 = $query2->fetch_assoc();
            $dataeks2_tks = $dataeks2['nama_ekskul'];
        }else {
            $dataeks2_tks = '';
        }

        if(!empty($ekskul[2])){
            $query3 = $connect->query("SELECT * FROM ekskul WHERE id_ekskul = '$ekskul[2]'");
            $dataeks3 = $query3->fetch_assoc();
            $dataeks3_tks = $dataeks3['nama_ekskul'];
        }else {
            $dataeks3_tks = '';
        }

        $excelData[] = array('NIS', 'NAMA', 'KELAS',$dataeks1_tks,$dataeks2_tks,$dataeks3_tks); 

        
        $sql_tempat = $connect->query("SELECT siswa.peserta_didik_id, siswa.nis, penempatan.nama , rombel.nama_rombel
        FROM penempatan 
        LEFT JOIN rombel ON rombel.id_rombel = penempatan.rombel
        LEFT JOIN siswa ON siswa.peserta_didik_id = penempatan.peserta_didik_id
        WHERE penempatan.tapel = '$tapel' and penempatan.smt = '$smt' AND penempatan.rombel ='$kelas' 
        ORDER BY penempatan.nama ASC");

        if ($connect -> connect_errno) {
            echo "Failed to connect to MySQL: " . $connect -> connect_error;
            exit();
        } 

        while($data_tempat = $sql_tempat->fetch_assoc()){
            
            $excelData[] = [$data_tempat['nis'],$data_tempat['nama'],$data_tempat['nama_rombel'],'','','']; 
        }

        // var_dump($excelData);
        
        
        // Export data to excel and download as xlsx file 
        $xlsx = CodexWorld\PhpXlsxGenerator::fromArray( $excelData ); 
        $xlsx->downloadAs($fileName); 
        
        exit;
        
        
    
     
}

?>