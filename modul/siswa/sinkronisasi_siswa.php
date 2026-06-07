<?php

session_start();
require_once '../../config/config.php';
require_once '../../config/db_connect.php';


$sql_tapel = $connect->query("SELECT * FROM tapel ORDER BY id_tapel DESC LIMIT 1");
$data_tapel = $sql_tapel->fetch_assoc();

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://tatausaha.muallimin.my.id/api/listsiswa',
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

function random($panjang)
{
   $karakter = 'abcdefghijklmnopqrstuvwxyz1234567890';
   $string = '';
   for($i = 0; $i < $panjang; $i++) {
    $pos = rand(0, strlen($karakter)-1);
    $string .= $karakter{$pos};
   }
    return $string;
};

foreach($data_respon->data as $row){

    $id = $row->pesdik->id;
	$nis=strip_tags($connect->real_escape_string($row->pesdik->induk));
	$nisn=strip_tags($connect->real_escape_string($row->pesdik->nisn));
	$nama=strip_tags($connect->real_escape_string($row->pesdik->nama));
	$jk=$row->pesdik->jenis_kelamin == "Laki-Laki" ? 'L' : 'P';
	$tempat=strip_tags($connect->real_escape_string($row->pesdik->tempat_lahir));
	$tanggal=$row->pesdik->tanggal_lahir;
	$nik='0';
	$agama=1;
	$no_wa=$row->pesdik->nohp_ayah;
	$pend=strip_tags($connect->real_escape_string($row->pesdik->asal_sekolah));
	$alamat=strip_tags($connect->real_escape_string($row->pesdik->alamat));
	$ayah=strip_tags($connect->real_escape_string($row->pesdik->nama_ayah));
	$ibu=strip_tags($connect->real_escape_string($row->pesdik->nama_ibu));
	$pek_ayah=0;
	$pek_ibu=0;
	//$=$_POST[''];
	//$=$_POST[''];
	$jalan=strip_tags($connect->real_escape_string($row->pesdik->alamat));
	$kelurahan=0;
	$kecamatan=0;
	$kabupaten=0;
	$provinsi=0;
	$id_pd1=random(8);
	$id_pd2=random(4);
	$id_pd3=random(4);
	$id_pd4=random(4);
	$id_pd5=random(12);
	$id_pd=$id_pd1.'-'.$id_pd2.'-'.$id_pd3.'-'.$id_pd4.'-'.$id_pd5;
    $rombel_id = $row->rombel_id;
    $thajar = $row->th_ajar;
    $semester = 1;
	

    $ceksiswa = $connect->query("SELECT * FROM siswa WHERE id = '$id'");

    if($cek->num_rows  == 0){

        $sql1 = "INSERT INTO siswa(id, peserta_didik_id,nis,nisn,nama,jk,tempat,tanggal,nik,agama,pend_sebelum,alamat,nama_ayah,nama_ibu,no_wa,pek_ayah,pek_ibu,jalan,kelurahan,kecamatan,kabupaten,provinsi,avatar,status,nasabah_id) VALUES('$id','$id','$nis','$nisn','$nama','$jk','$tempat','$tanggal','$nik','$agama','$pend','$alamat','$ayah','$ibu','$no_wa','$pek_ayah','$pek_ibu','$jalan','$kelurahan','$kecamatan','$kabupaten','$provinsi','avatar.png','1','0')";
    
        $query1 = $connect->query($sql1);

   


    } else {
        $sql1 = "UPDATE siswa SET nis = '$nis', 
        nisn='$nisn', 
        nama='$nama', 
        jk='$jk', 
        tempat='$tempat', 
        tanggal='$tempat',
        nik='$nik',
        agama='$agama',
        pend_sebelum='$pend',
        alamat='$alamat',
        nama_ayah='$ayah',
        nama_ibu='$ibu',
        no_wa='$no_wa',
        pek_ayah='$pek_ayah',
        pek_ibu='$pek_ayah',
        jalan='$jalan',
        kelurahan='$kelurahan',
        kecamatan='$kecamatan',
        kabupaten='$kabupaten',
        provinsi='$provinsi' 
        WHERE id='$id'";
    
        $query1 = $connect->query($sql1);


   
    }  
	
	// // close the database connection
	// $connect->close();

    $cek_penempatan = $connect->query("SELECT * FROM penempatan WHERE peserta_didik_id = '$id' AND tapel = '$thajar'")->num_rows;

    if($cek_penempatan > 0){
         $sql_penempatan = $connect->query("UPDATE penempatan SET rombel = '$rombel_id', tapel = '$thajar' WHERE peserta_didik_id = '$id'"); 
    } else {
         $sql_penempatan = $connect->query("INSERT into penempatan(peserta_didik_id,nama,rombel,tapel,smt) values('$id','$nama','$rombel_id','$thajar','$semester')");
    }
   

}

echo json_encode(['status'=>'OK']);