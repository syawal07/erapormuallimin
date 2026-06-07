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

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;


$smt=$_REQUEST['smt'];
$tapel=$_REQUEST['tapel'];
$mpid=$_REQUEST['mp'];
$kelas=$_REQUEST['kelas'];

$allowedFileType = [
    'application/vnd.ms-excel',
    'text/xls',
    'text/xlsx',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
];

if (in_array($_FILES["file"]["type"], $allowedFileType)) {

    $targetPath = 'uploads/' . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

    $Reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();

    $spreadSheet = $Reader->load($targetPath);
    $excelSheet = $spreadSheet->getActiveSheet();
    $spreadSheetAry = $excelSheet->toArray();
    $sheetCount = count($spreadSheetAry);

  
    for ($i = 1; $i <= $sheetCount; $i ++) {

        $idp = "";
        if (isset($spreadSheetAry[$i][1])) {
            $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
        }

        $niltp1 = 0;
        if (isset($spreadSheetAry[$i][4])) {
            $niltp1 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][4]);
        }
       

        
        if(is_numeric($niltp1)){
            if($niltp1>100){}else{
                $hapus_nilai = $connect->query("DELETE FROM sas where id_pd='$idp' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid'");
            
                $sql = "INSERT INTO sas(id_pd, kelas, smt, tapel, mapel, nilai) VALUES('$idp','$kelas','$smt','$tapel','$mpid','$niltp1')";
                    

                $query1 = $connect->query($sql);
                // var_dump($query1);
            };
        };


        
    }
    
   
    
 
    

    $json = ['status'=>'OK','msg'=>'Import data nilai formatif berhasil.'];


} else {

    $json = ['status'=>'FAILED','msg'=>'Tipe file tidak diijinkan'];
}

echo json_encode($json);
?>