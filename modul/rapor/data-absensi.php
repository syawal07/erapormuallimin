<?php
require_once '../../config/db_connect.php';
$kelas=$_GET['kelas'];
$tapel=$_GET['tapel'];
$smt=$_GET['smt'];
$ab=$kelas;
$output = array('data' => array());

// FIX: Tambahkan DISTINCT agar nama siswa ditarik unik (tidak dobel)
$sql = "SELECT DISTINCT peserta_didik_id, nama FROM penempatan WHERE rombel='$kelas' AND tapel='$tapel' AND smt='$smt' ORDER BY nama ASC";
$query = $connect->query($sql);

$no = 0;
while($s=$query->fetch_assoc()) {
	$idp=$s['peserta_didik_id'];
	
	$sql1 = "select * from siswa where peserta_didik_id='$idp'";
	$query1 = $connect->query($sql1);
	$row1 = $query1->fetch_assoc();
	
	$sqlp = "SELECT * FROM data_absensi WHERE peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'";
	$cek = $connect->query($sqlp)->num_rows;
	
	// FIX: Penanganan jika data absensi kosong agar tidak error
	if($cek > 0){
		$pn = $connect->query($sqlp)->fetch_assoc();
		$sakit = $pn['sakit'];
		$ijin = $pn['ijin'];
		$alfa = $pn['alfa'];
		$idabsen = $pn['id'];
		
		$tbl='
		<a class="btn btn-outline-danger btn-sm me-1 mb-1" onclick="removeDataAbsensi('.$idabsen.')"><i class="fa fa-trash"></i></a>
		';
	} else {
		$sakit = 0;
		$ijin = 0;
		$alfa = 0;
		
		$tbl='
		<a class="btn btn-outline-info btn-sm me-1 mb-1" data-bs-toggle="modal" data-bs-target="#info" data-kelas="'.$kelas.'" data-tapel="'.$tapel.'" data-smt="'.$smt.'" data-pdid="'.$idp.'" id="getKes"><i class="fa fa-sync"></i></a>
		';
	}
	
	$no++;
	
	$output['data'][] = array(
		$no,
		$row1['nisn'],
		$tbl.' '.$row1['nama'],
		$sakit,
		$ijin,
		$alfa
	);
	
};
// database connection close
$connect->close();
echo json_encode($output);