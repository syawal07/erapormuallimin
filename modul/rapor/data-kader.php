<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../../config/db_connect.php';

$kelas=$_GET['kelas'];
$tapel=$_GET['tapel'];
$smt=$_GET['smt'];
$ab=substr($kelas,0,1);
$output = array('data' => array());

$sql = "SELECT DISTINCT peserta_didik_id, nama FROM penempatan WHERE rombel='$kelas' AND tapel='$tapel' ORDER BY nama ASC";
$query = $connect->query($sql);

$no = 0;
while($s=$query->fetch_assoc()) {
	$idp=$s['peserta_didik_id'];
	
	$sql1 = "select * from siswa where peserta_didik_id='$idp'";
	$query1 = $connect->query($sql1);
	$row1 = $query1->fetch_assoc();
	
	$sqlp = "SELECT * FROM data_kader WHERE peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel' order by id asc";
	$cek = $connect->query($sqlp)->num_rows;
	
	$tbl='
	<a class="btn btn-outline-info btn-sm me-1 mb-1" data-bs-toggle="modal" data-bs-target="#info" data-kelas="'.$kelas.'" data-tapel="'.$tapel.'" data-smt="'.$smt.'" data-pdid="'.$idp.'" id="getKes"><i class="fa fa-plus"></i></a>';
	
	if($cek>0){
		$queryt = $connect->query($sqlp);
		$actionButton = '<div class="rich-list rich-list-bordered rich-list-action">';
		while($pn=$queryt->fetch_assoc()) {
			$dte=$pn['id'];
			$id_materi=$pn['id_materi_kader'];
			$nme = $connect->query("SELECT * FROM materi_kader WHERE id='$id_materi'")->fetch_assoc();
		
			$halo=$nme['nama_materi'];
			$actionButton = $actionButton.'
			<div class="rich-list-item">
				<div class="rich-list-content">
					<h4 class="rich-list-title">'.$halo.'</h4>
					<span class="rich-list-subtitle">'.$pn['keterangan'].'</span>
				</div>
				<div class="rich-list-append">
					<button onclick="removeKader('.$dte.')" class="btn btn-outline-danger btn-sm me-1 mb-1">
						<i class="fa fa-trash"></i>
					</button>
				</div>
			</div>
			';
		};
		$actionButton = $actionButton.'</div>';
	} else {
		$actionButton = '';
	}
	
	$no++;
	$output['data'][] = array(
		$no,
		$row1['nisn'],
		$tbl.' '.$row1['nama'],
		$actionButton
	);
	
};

$connect->close();
echo json_encode($output);