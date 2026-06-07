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
$ab=$_REQUEST['kelas'];
$lm='-';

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

    
    if(isset($spreadSheetAry[0][4])){
        $tp1 = strip_tags($connect->real_escape_string($spreadSheetAry[0][4]));
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp1 = 0;
            if (isset($spreadSheetAry[$i][4])) {
                $niltp1 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][4]);
            }

            

            
            // if(is_numeric($niltp1)){
                if($niltp1>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp1'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp1','$niltp1')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };


            
        }
    }
    
    // $tp2 = "0";
    if(isset($spreadSheetAry[0][5])){
        $tp2 = strip_tags($connect->real_escape_string($spreadSheetAry[0][5]));
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp2 = 0;
            if (isset($spreadSheetAry[$i][5])) {
                $niltp2 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][5]);
            }

            

            
            // if(is_numeric($niltp2)){
                if($niltp2>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp2'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp2','$niltp2')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };


            
        }
    }
    

    // $tp3 = "0";
    if(isset($spreadSheetAry[0][6])){
        $tp3 = strip_tags($connect->real_escape_string($spreadSheetAry[0][6]));
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp3 = 0;
            if (isset($spreadSheetAry[$i][6])) {
                $niltp3 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][6]);
            }            

            
            // if(is_numeric($niltp3)){
                if($niltp3>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp3'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp3','$niltp3')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };


            
        }
    }
    

    // $tp4 = "0";
    if(isset($spreadSheetAry[0][7])){
        $tp4 = $spreadSheetAry[0][7];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp4 = 0;
            if (isset($spreadSheetAry[$i][7])) {
                $niltp4 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][7]);
            }            

            
            // if(is_numeric($niltp4)){
                if($niltp4>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp4'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp4','$niltp4')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };


            
        }
    }
    

    // $tp5 = "0";
    if(isset($spreadSheetAry[0][8])){
        $tp5 = $spreadSheetAry[0][8];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp5 = 0;
            if (isset($spreadSheetAry[$i][8])) {
                $niltp5 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][8]);
            }            

            
            // if(is_numeric($niltp5)){
                if($niltp5>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp5'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp5','$niltp5')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };
            
        }
    }

    // $tp5 = "0";
    if(isset($spreadSheetAry[0][9])){
        $tp6 = $spreadSheetAry[0][9];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp6 = 0;
            if (isset($spreadSheetAry[$i][9])) {
                $niltp6 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][9]);
            }            

            
            // if(is_numeric($niltp6)){
                if($niltp6>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp6'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp6','$niltp6')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };
            
        }
    }


    // $tp5 = "0";
    if(isset($spreadSheetAry[0][10])){
        $tp7 = $spreadSheetAry[0][10];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp5 = 0;
            if (isset($spreadSheetAry[$i][10])) {
                $niltp7 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][10]);
            }            

            
            // if(is_numeric($niltp7)){
                if($niltp7>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp7'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp7','$niltp7')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };
            
        }
    }


    // $tp5 = "0";
    if(isset($spreadSheetAry[0][11])){
        $tp8 = $spreadSheetAry[0][11];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp8 = 0;
            if (isset($spreadSheetAry[$i][8])) {
                $niltp8 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][11]);
            }            

            
            // if(is_numeric($niltp8)){
                if($niltp8>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp8'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp8','$niltp8')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };
            
        }
    }

    // $tp5 = "0";
    if(isset($spreadSheetAry[0][12])){
        $tp9 = $spreadSheetAry[0][12];
        for ($i = 1; $i <= $sheetCount; $i ++) {

            $idp = "";
            if (isset($spreadSheetAry[$i][1])) {
                $idp = mysqli_real_escape_string($connect, $spreadSheetAry[$i][1]);
            }

            $niltp9 = 0;
            if (isset($spreadSheetAry[$i][12])) {
                $niltp9 = mysqli_real_escape_string($connect, $spreadSheetAry[$i][12]);
            }            

            
            // if(is_numeric($niltp9)){
                if($niltp9>100){}else{
                    $hapus_nilai = $connect->query("DELETE FROM formatif where id_pd='$idp' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mpid' and tp='$tp9'");
                
                    $sql = "INSERT INTO formatif(id_pd, kelas, smt, tapel, mapel, lm, tp, nilai) VALUES('$idp','$ab','$smt','$tapel','$mpid','$lm','$tp9','$niltp9')";
                        

                    $query1 = $connect->query($sql);
                    //echo "saved";
                };
            // };
            
        }
    }
    
 
    

    $json = ['status'=>'OK','msg'=>'Import data nilai formatif berhasil.'];


} else {

    $json = ['status'=>'FAILED','msg'=>'Tipe file tidak diijinkan'];
}

echo json_encode($json);
?>