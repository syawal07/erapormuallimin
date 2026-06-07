<?php
require_once '../../config/db_connect.php';

$sql4 = "select * from tapel";
$query4 = $connect->query($sql4);

$tapel = [];
while($dtapel = $query4->fetch_assoc()){
    $tapel[] = $dtapel;
}

if(!empty($tapel)){
    $json = ['status'=>'OK','data'=>$tapel];
} else {
    $json = ['status'=>'FAIL', 'msg'=>'Data tapel tidak tersedia'];
}

echo json_encode($json);