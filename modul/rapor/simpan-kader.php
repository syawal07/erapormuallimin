<?php 

require_once '../../config/db_connect.php';
//if form is submitted
if($_POST) {	

	$validator = array('success' => false, 'messages' => array());
	$id=$_POST['idpd'];
	$ide=$_POST['ide'];
	$smt=$_POST['smt'];
	$tapel=$_POST['tapel'];
	$ket=$connect->real_escape_string($_POST['keterangan']);
	$now = date('Y-m-d H:i:s');

	if(empty($ket) || empty($id)){
		$validator['success'] = false;
		$validator['messages'] = "Keterangan tidak boleh kosong";
	}else{
		$cek=$connect->query("SELECT * FROM data_kader WHERE peserta_didik_id='$id' and smt='$smt' and tapel='$tapel' and id_materi_kader='$ide' order by id_materi_kader asc")->num_rows;
		if($cek>0){
			$validator['success'] = false;
			$validator['messages'] = "Data sudah dimasukkan, Hapus dulu datanya baru tambahkan lagi";
		}else{
			$sql1 = "INSERT INTO data_kader(peserta_didik_id, smt, tapel,id_materi_kader, keterangan,created_at) VALUES('$id','$smt','$tapel','$ide','$ket','$now')";
			$query1 = $connect->query($sql1);
			// var_dump($query1);
			if($query1 === TRUE) {			
				$validator['success'] = true;
				$validator['messages'] = "Kegiatan Pengkaderan berhasil ditambahkan!";		
			} else {		
				$validator['success'] = false;
				$validator['messages'] = "Oops! Terjadi Kesalahan.???";
			};

			
		};
	};
	
	// close the database connection
	$connect->close();

	echo json_encode($validator);

}