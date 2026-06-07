<?php

session_start();
require_once '../../config/config.php';
require_once '../../config/db_connect.php';


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://tatausaha.muallimin.my.id/api/listguru',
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
$dataguru = json_decode($response);

function random($panjang){
   $karakter = 'abcdefghijklmnopqrstuvwxyz1234567890';
   $string = '';
   for($i = 0; $i < $panjang; $i++) {
	$pos = rand(0, strlen($karakter)-1);
	$string .= $karakter{$pos};
   }
   return $string;
};

foreach($dataguru->data as $row){
    $idpeg = $row->id;
    $nama=strip_tags($row->nama);
	$gelar='';
	$jk=$row->jenis_kelamin == "Laki-Laki" ? 'L' : 'P';
	$tempat=$row->tempat_lahir;
	$tanggal=$row->tanggal_lahir;
	$nik=$row->nbm;
	$niy=$row->nbm;
	$nuptk=$row->nbm;
	$alamat=strip_tags($row->alamat);
	$email=strip_tags($row->email);
	$hp=strip_tags($row->no_hp);
    
    if($row->status_guru == "GTT"){
        $statuspeg = 1;
    } elseif($row->status_guru == "GTY"){
        $statuspeg = 2;
    } elseif($row->status_guru == "PTT"){
        $statuspeg = 3;
    } elseif($row->status_guru == "PTY"){
        $statuspeg = 4;
    } elseif($row->status_guru == "PNS"){
        $statuspeg = 5;
    } elseif($row->status_guru == "GTM"){
        $statuspeg = 6;
    } else {
        $statuspeg = 7;
    }

    if($row->jabatan == "guru"){
        $jenispeg = 6;
    } elseif($row->jabatan == "tendik"){
        $jenispeg = 5;
    } elseif($row->jabatan == "direktur"){
        $jenispeg = 99;
    } elseif($row->wadir == "wadir"){
        $jenispeg = 101;
    } else{
        $jenispeg = 100;
    }

	$sql = "select * from jenis_ptk where jenis_ptk_id='$jenispeg'";
	$query = $connect->query($sql);
	$cks = $query->fetch_assoc();
	$jnsptk=$cks['jenis_ptk'];
	$id_pd1=random(8);
	$id_pd2=random(4);
	$id_pd3=random(4);
	$id_pd4=random(4);
	$id_pd5=random(12);
	$id_pd=$id_pd1.'-'.$id_pd2.'-'.$id_pd3.'-'.$id_pd4.'-'.$id_pd5;

    $sqlcek = "select * from ptk where id ='$idpeg'";
	$querycek = $connect->query($sqlcek);
    $newpw = password_hash("Muin1918", PASSWORD_DEFAULT);

    $rs = $queryp->num_rows;
    if($rs == 0){
        $sql1 = "INSERT INTO ptk(id,ptk_id,nama,gelar,jenis_kelamin,tempat_lahir,tanggal_lahir,nik,niy_nigk,nuptk,status_kepegawaian_id,jenis_ptk_id,alamat_jalan,no_hp,email,status_keaktifan_id,gambar,nasabah_id) VALUES('$idpeg','$id_pd','$nama','$gelar','$jk','$tempat','$tanggal','$nik','$niy','$nuptk','$statuspeg','$jenispeg','$alamat','$hp','$email','1','user-default.png','0')";
        $query1 = $connect->query($sql1);

        //generate user
        $query_user = $connect->query("INSERT INTO pengguna(ptk_id,username,password,nama_lengkap,level,verified,gambar) VALUES('$idpeg','$nik','$newpw','$nama','$jenispeg','1','user-default.png')");        
    } else {
        $sql1 = "UPDATE ptk SET nama = '$nama', tempat_lahir = '$tempat',jenis_kelamin = '$jk', tanggal_lahir ='$tanggal', nik='$nik', niy_nigk='$niy',nuptk='$nuptk', status_kepegawaian='$statuspeg', jenis_ptk_id='$jenispeg', alamat_jalan='$alamat', no_hp='$hp', email='$email' WHERE id = '$idpeg'";
        $query1 = $connect->query($sql1);

        // $select_ptk = $connect->query("SELECT ptk_id FROM ptk WHERE id = '$idpeg'");
        // $userptk = $select_ptk->fetch_assoc();
        $query_update_user = $connect->query("UPDATE pengguna SET username = '$nik', nama_lengkap='$nama' WHERE ptk_id = '$idpeg' ");
    }
    

    
}
$validator['success'] = true;
$validator['messages'] = "Penambahan PTK berhasil dilakukan!";	
echo json_encode($validator);