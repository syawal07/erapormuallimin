<?php 

require_once '../../config/db_connect.php';

$sql_tapel = $connect->query("SELECT * FROM tapel ORDER BY id_tapel DESC LIMIT 1");
$data_tapel = $sql_tapel->fetch_assoc();

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://tatausaha.muallimin.my.id/api/listrombel',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
));

$response = curl_exec($curl);

curl_close($curl);
$data_respon = json_decode($response);

foreach($data_respon->data as $row){
    $idrombel = $row->id_rombel;
    $namarombel = $row->nama_rombel;
    $kurikulum = 'Kurikulum Merdeka';
    $tapel = $data_tapel->nama_tapel;
    $smt = 1;

    $ada=$connect->query("select * from rombel where id_rombel = '$idrombel'")->num_rows;
    if($ada == 0){
        $sql = "INSERT INTO rombel(id_rombel, nama_rombel,kurikulum,tapel,smt) VALUES('$idrombel','$namarombel','$kurikulum','$tapel','$smt')";
        $query = $connect->query($sql);
        
    }else{
        $sql = $connect->query("UPDATE rombel SET nama_rombel = '$namarombel' WHERE id_rombel = '$idrombel' ");
    };
}

echo json_encode(['status'=>'OK']);