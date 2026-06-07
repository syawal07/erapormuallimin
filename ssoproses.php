<?php 
session_start();
date_default_timezone_set('Asia/Jakarta');

include 'config/config.php';
include 'config/db_connect.php';

if(isset($_POST['Submit'])){
	$nbm = $_POST['nbm'];
    $tapel = $_POST['tapel'];
    $smt = $_POST['smt'];
    $sqlp = "SELECT * FROM pengguna WHERE username = '$nbm'";
    $queryp = $connect->query($sqlp);
    $rs = $queryp->num_rows;
    if($rs>0){
        $result = $queryp->fetch_assoc();
        $_SESSION['username'] = $nbm;
        $_SESSION['tapel'] = $tapel;
		$_SESSION['smt'] = $smt;
		$_SESSION['unique_id']= $result['ptk_id'];
		$_SESSION['userid'] = $result['ptk_id'];
		$_SESSION['level'] = $result['level'];
		$datetimeNow = date("Y-m-d H:i:s");
		$idptk=$result['ptk_id'];
		$aktivitas = 'Login ke Sistem';
		$sql = "INSERT INTO log(ptk_id,logDate,activity) VALUES('$idptk','$datetimeNow','$aktivitas')";
		$query = $connect->query($sql);

        header('Location:https://erapor.muallimin.sch.id/');
    } else {
        header('Location:https://simuin.muallimin.sch.id/notregister');
    }
    

}   
?>