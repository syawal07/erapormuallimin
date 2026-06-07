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

    
    if(isset($spreadSheetAry[0][0])){
        
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][0])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][0]);
            }

            $sakit = 0;
            if (isset($spreadSheetAry[$i][4])) {
                $sakit = mysqli_real_escape_string($connect, $spreadSheetAry[$i][4]);
            }

            $ijin = 0;
            if (isset($spreadSheetAry[$i][5])) {
                $ijin = mysqli_real_escape_string($connect, $spreadSheetAry[$i][5]);
            }

            $alfa = 0;
            if (isset($spreadSheetAry[$i][6])) {
                $alf = mysqli_real_escape_string($connect, $spreadSheetAry[$i][6]);
            }

            

            
            $hapus_nilai = $connect->query("DELETE FROM data_absensi where peserta_didik_id='$idp'
            AND smt='$smt' 
            AND tapel='$tapel'");
        
            $sql = "INSERT INTO data_absensi(peserta_didik_id, tapel, smt, sakit, ijin, alfa) VALUES('$idp','$smt','$tapel','$sakit', '$ijin','$alfa')";
                

            $query1 = $connect->query($sql);
                    //echo "saved";
                


            
        }
        $json = ['status'=>'OK','msg'=>'Import data absensi berhasil.'];
    } else {
        $json = ['status'=>'OK','msg'=>'Import data absensi gagal'];

    }
    
    


} else {

    $json = ['status'=>'FAILED','msg'=>'Tipe file tidak diijinkan'];
}

echo json_encode($json);
?>