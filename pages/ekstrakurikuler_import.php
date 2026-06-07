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

$smt=$_POST['smt'];
$tapel=$_POST['tapel'];
$ab=$_POST['kelas'];
$now = date('Y-m-d H:i:s');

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

  
    if(isset($spreadSheetAry[0][3])){
        $eks1 = strip_tags($connect->real_escape_string($spreadSheetAry[0][3]));

        $data_ekskul = $connect->query("SELECT * FROM ekskul WHERE nama_ekskul='$eks1'")->fetch_assoc();
        $id_ekskul = $data_ekskul['id_ekskul'];

        for ($i = 0; $i < $sheetCount; $i ++) {

            $idsiswa = 0;
            if (isset($spreadSheetAry[$i][0])) {
                $nis = mysqli_real_escape_string($connect, $spreadSheetAry[$i][0]);
                $cek_siswa = $connect->query("SELECT * FROM siswa WHERE nis = '$nis'")->fetch_assoc();
                if(!empty($cek_siswa)){
                    $idsiswa = $cek_siswa['peserta_didik_id'];
                }
            }

            $catatan = 0;
            if (isset($spreadSheetAry[$i][3])) {
                $catatan = mysqli_real_escape_string($connect, $spreadSheetAry[$i][3]);
            }   

            
            
            $hapus_ekskul_siswa = $connect->query("DELETE FROM data_ekskul where peserta_didik_id='$idsiswa' AND id_ekskul='$id_ekskul' AND smt='$smt' AND tapel='$tapel'");
            $sql = "INSERT INTO data_ekskul(peserta_didik_id, smt, tapel, id_ekskul, keterangan, created_at) VALUES('$idsiswa','$smt','$tapel','$id_ekskul','$catatan','$now')";
            $query1 = $connect->query($sql);

            // var_dump($query1);
            
        }
    }


    if(isset($spreadSheetAry[0][4])){
        $eks1 = strip_tags($connect->real_escape_string($spreadSheetAry[0][4]));

        $data_ekskul = $connect->query("SELECT * FROM ekskul WHERE nama_ekskul='$eks1'")->fetch_assoc();;
        $id_ekskul = $data_ekskul['id_ekskul'];

        for ($i = 0; $i < $sheetCount; $i ++) {

            $idsiswa = 0;
            if (isset($spreadSheetAry[$i][0])) {
                $nis = mysqli_real_escape_string($connect, $spreadSheetAry[$i][0]);
                $cek_siswa = $connect->query("SELECT * FROM siswa WHERE nis = '$nis'")->fetch_assoc();
                if(!empty($cek_siswa)){
                    $idsiswa = $cek_siswa['peserta_didik_id'];
                }
            }

            $catatan = 0;
            if (isset($spreadSheetAry[$i][4])) {
                $catatan = mysqli_real_escape_string($connect, $spreadSheetAry[$i][4]);
            }   
            
            $hapus_ekskul_siswa = $connect->query("DELETE FROM data_ekskul where peserta_didik_id='$idsiswa' AND id_ekskul='$id_ekskul' AND smt='$smt' AND tapel='$tapel'");
            $sql = "INSERT INTO data_ekskul(peserta_didik_id, smt, tapel, id_ekskul, keterangan, created_at) VALUES('$idsiswa','$smt','$tapel','$id_ekskul','$catatan','$now')";
            $query1 = $connect->query($sql);
            
        }
    }



    if(isset($spreadSheetAry[0][5])){
        $eks1 = strip_tags($connect->real_escape_string($spreadSheetAry[0][5]));

        $data_ekskul = $connect->query("SELECT * FROM ekskul WHERE nama_ekskul='$eks1'")->fetch_assoc();;
        $id_ekskul = $data_ekskul['id_ekskul'];

        for ($i = 0; $i < $sheetCount; $i ++) {

            $idsiswa = 0;
            if (isset($spreadSheetAry[$i][0])) {
                $nis = mysqli_real_escape_string($connect, $spreadSheetAry[$i][0]);
                $cek_siswa = $connect->query("SELECT * FROM siswa WHERE nis = '$nis'")->fetch_assoc();
                if(!empty($cek_siswa)){
                    $idsiswa = $cek_siswa['peserta_didik_id'];
                }
            }

            $catatan = 0;
            if (isset($spreadSheetAry[$i][5])) {
                $catatan = mysqli_real_escape_string($connect, $spreadSheetAry[$i][3]);
            }   
            
            $hapus_ekskul_siswa = $connect->query("DELETE FROM data_ekskul where peserta_didik_id='$idsiswa' AND id_ekskul='$id_ekskul' AND smt='$smt' AND tapel='$tapel'");
            $sql = "INSERT INTO data_ekskul(peserta_didik_id, smt, tapel, id_ekskul, keterangan, created_at) VALUES('$idsiswa','$smt','$tapel','$id_ekskul','$catatan','$now')";
            $query1 = $connect->query($sql);
            
        }
    }
$json = ['status'=>'OK','msg'=>'Import data ekskul berhasil.'];


} else {

    $json = ['status'=>'FAILED','msg'=>'Tipe file tidak diijinkan'];
}

echo json_encode($json);