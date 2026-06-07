<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$ptkid = isset($_SESSION['userid']) ? $_SESSION['userid'] : '';
$waktu = date('Y-m-d H:i:s');
include_once("../../config/db_connect.php");

$idp = $_REQUEST['id'];
$smt = $_REQUEST['smt'];
$tapel = $_REQUEST['tapel'];
$mpid = $_REQUEST['mp'];
$ab = $_REQUEST['kelas'];
$nilai = $_REQUEST['value'];
$lm = '-';

$tp_raw = isset($_REQUEST['tp']) ? $_REQUEST['tp'] : '';
$tp = strip_tags($connect->real_escape_string($tp_raw));

$nama_query = $connect->query("select * from siswa where peserta_didik_id='$idp'");
$nama = $nama_query->num_rows > 0 ? $nama_query->fetch_assoc() : array('nama' => 'Unknown');

$pelajaran_query = $connect->query("select * from mapel where id_mapel='$mpid'");
$pelajaran = $pelajaran_query->num_rows > 0 ? $pelajaran_query->fetch_assoc() : array('nama_mapel' => 'Unknown');

if(is_numeric($nilai)){
    if($nilai > 100){
        
    } else {
        $ada = $connect->query("select * from data_pesantren where peserta_didik_id='$idp' AND smt='$smt' AND tapel='$tapel' AND id_mapel='$mpid'")->num_rows;
        
        if ($ada > 0){
            $utt = $connect->query("SELECT * FROM data_pesantren WHERE peserta_didik_id='$idp' AND smt='$smt' AND tapel='$tapel' AND id_mapel='$mpid'")->fetch_assoc();
            $idn = $utt['id'];
            
            if($nilai == 0){
                $aktiv = 'Hapus Nilai Kepesantrenan : '.$pelajaran['nama_mapel'].' atas nama '.$nama['nama'];
                $sql = "DELETE FROM data_pesantren WHERE id='$idn'";
                $sql1 = "INSERT INTO log(ptk_id, logDate, activity) VALUES('$ptkid','$waktu','$aktiv')";
            } else { 
                $aktiv = 'Update Nilai Kepesantrenan '.$pelajaran['nama_mapel'].' atas nama '.$nama['nama'];
                $sql = "UPDATE data_pesantren SET nilai='$nilai' WHERE id='$idn'";
                $sql1 = "INSERT INTO log(ptk_id, logDate, activity) VALUES('$ptkid','$waktu','$aktiv')";
            }
        } else {
            $sql = "INSERT INTO data_pesantren(peserta_didik_id, smt, tapel, id_mapel, nilai) VALUES('$idp','$smt','$tapel','$mpid','$nilai')";
            $aktiv = 'Input Nilai Kepesantrenan : '.$pelajaran['nama_mapel'].' atas nama '.$nama['nama'];
            $sql1 = "INSERT INTO log(ptk_id, logDate, activity) VALUES('$ptkid','$waktu','$aktiv')";
        }
        
        $connect->query($sql);
        $connect->query($sql1);
        echo "saved";
    }
} else if ($nilai === "" || empty($nilai)) {
    $ada = $connect->query("select * from data_pesantren where peserta_didik_id='$idp' AND smt='$smt' AND tapel='$tapel' AND id_mapel='$mpid'")->num_rows;
    
    if ($ada > 0){
        $utt = $connect->query("SELECT * FROM data_pesantren WHERE peserta_didik_id='$idp' AND smt='$smt' AND tapel='$tapel' AND id_mapel='$mpid'")->fetch_assoc();
        $idn = $utt['id'];
        
        $aktiv = 'Hapus Nilai Kepesantrenan : '.$pelajaran['nama_mapel'].' atas nama '.$nama['nama'];
        $sql = "DELETE FROM data_pesantren WHERE id='$idn'";
        $sql1 = "INSERT INTO log(ptk_id, logDate, activity) VALUES('$ptkid','$waktu','$aktiv')";
        
        $connect->query($sql);
        $connect->query($sql1);
        echo "saved";
    }
}
?>