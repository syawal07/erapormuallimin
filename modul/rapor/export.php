<?php 
ini_set('display_errors', 0);
require_once '../../config/db_connect.php';
require_once 'PhpXlsxGenerator.php'; 
 
$fileName = "members-data_" . date('Y-m-d') . ".xlsx"; 

$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$ab = substr($kelas,0,1);
$smt = isset($_GET['smt']) ? $_GET['smt'] : '';
$tapel = isset($_GET['tapel']) ? $_GET['tapel'] : '';

$excelData[] = array('NAMA', 'PAI', 'PP', 'BIN', 'MTK', 'IPAS', 'PJOK', 'SB', 'BIG', 'BID', 'JUMLAH', 'RERATA', 'RANK'); 
 
$sql = "SELECT DISTINCT peserta_didik_id, nama FROM penempatan WHERE rombel='$kelas' AND tapel='$tapel' AND smt='$smt' ORDER BY nama ASC";
$query = $connect->query($sql);

if($query->num_rows > 0){ 
    while ($row = $query->fetch_assoc()) { 
        $idp = $row['peserta_didik_id'];
		$namas_query = $connect->query("select * from siswa where peserta_didik_id='$idp'");
		$namas = $namas_query->num_rows > 0 ? $namas_query->fetch_assoc() : array('nama' => $row['nama']);
		$nama_siswa = $namas['nama'];

		$ada1 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='1'")->num_rows;
		if($ada1 > 0){
			$nh1 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='1'")->fetch_assoc();
			$nilai1 = number_format((float)$nh1['nilai'],0);
		}else{
			$nilai1 = "";
		}
		
		$ada2 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='2'")->num_rows;
		if($ada2 > 0){
			$nh2 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='2'")->fetch_assoc();
			$nilai2 = number_format((float)$nh2['nilai'],0);
		}else{
			$nilai2 = "";
		}
		
		$ada3 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='3'")->num_rows;
		if($ada3 > 0){
			$nh3 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='3'")->fetch_assoc();
			$nilai3 = number_format((float)$nh3['nilai'],0);
		}else{
			$nilai3 = "";
		}
		
		$ada4 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='4'")->num_rows;
		if($ada4 > 0){
			$nh4 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='4'")->fetch_assoc();
			$nilai4 = number_format((float)$nh4['nilai'],0);
		}else{
			$nilai4 = "";
		}
		
		$ada5 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='5'")->num_rows;
		if($ada5 > 0){
			$nh5 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='5'")->fetch_assoc();
			$nilai5 = number_format((float)$nh5['nilai'],0);
		}else{
			$nilai5 = "";
		}
		
		$ada6 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='6'")->num_rows;
		if($ada6 > 0){
			$nh6 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='6'")->fetch_assoc();
			$nilai6 = number_format((float)$nh6['nilai'],0);
		}else{
			$nilai6 = "";
		}
		
		$ada7 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='7'")->num_rows;
		if($ada7 > 0){
			$nh7 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='7'")->fetch_assoc();
			$nilai7 = number_format((float)$nh7['nilai'],0);
		}else{
			$nilai7 = "";
		}
		
		$ada8 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='8'")->num_rows;
		if($ada8 > 0){
			$nh8 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='8'")->fetch_assoc();
			$nilai8 = number_format((float)$nh8['nilai'],0);
		}else{
			$nilai8 = "";
		}
		
		$ada9 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='9'")->num_rows;
		if($ada9 > 0){
			$nh9 = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='9'")->fetch_assoc();
			$nilai9 = number_format((float)$nh9['nilai'],0);
		}else{
			$nilai9 = "";
		}
		
		$jumlah = $connect->query("select sum(nilai) as jumlah from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel'")->fetch_assoc();
		$total = isset($jumlah['jumlah']) ? (float)$jumlah['jumlah'] : 0;
		
		$cekrapor = $connect->query("SELECT * FROM ranking_ikm WHERE id_pd='$idp' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel'")->num_rows;
		if($cekrapor > 0){
			$idr = $connect->query("SELECT * FROM ranking_ikm WHERE id_pd='$idp' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel'")->fetch_assoc();
			$idrp = $idr['id_rank'];
			$sql1 = "UPDATE ranking_ikm set jumlah='$total' WHERE id_rank='$idrp'";
			$connect->query($sql1);
		}else{
			$sql1 = "INSERT INTO ranking_ikm(id_pd,kelas,tapel,smt,jumlah) VALUES('$idp','$kelas','$tapel','$smt','$total')";
			$connect->query($sql1);
		}
		
		$rerata_query = $connect->query("select AVG(nilai) as rerata from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel'");
		$rerata = $rerata_query->num_rows > 0 ? $rerata_query->fetch_assoc() : array('rerata' => 0);
		$nilai_rerata = isset($rerata['rerata']) ? (float)$rerata['rerata'] : 0;
		
		$ranking_query = $connect->query("select id_pd,jumlah,(select find_in_set(jumlah,(select group_concat(distinct jumlah order by jumlah desc separator ',' ) from ranking_ikm where kelas='$kelas' AND smt='$smt' AND tapel='$tapel'))) as ranking from ranking_ikm where id_pd='$idp' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel'");
		$ranking = $ranking_query->num_rows > 0 ? $ranking_query->fetch_assoc() : array('ranking' => '-');
		$nilai_ranking = isset($ranking['ranking']) ? $ranking['ranking'] : '-';

        $lineData = array(
			$nama_siswa, 
			$nilai1, $nilai2, $nilai3, $nilai4, $nilai5, $nilai6, $nilai7, $nilai8, $nilai9, 
			number_format($total,0), 
			number_format($nilai_rerata,2), 
			$nilai_ranking
		);  
        $excelData[] = $lineData; 
    } 
} 
 
$xlsx = CodexWorld\PhpXlsxGenerator::fromArray( $excelData ); 
$xlsx->downloadAs($fileName); 
exit; 
?>