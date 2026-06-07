<?php 
 
// Load the database configuration file 
require_once '../../config/db_connect.php';
 
header("Content-Type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: attachment; filename=template_nilai_formatif".date('dmY').".xls");
 
$kelas=$_GET['kelas'];
$mp=$_GET['mp'];
$materi=$_GET['lm'];
$tapel=$_GET['tapel'];
$smt=$_GET['smt'];
$ab=substr($kelas,0,1);
//$tpem=$_GET['tp'];
$output = array('data' => array());

$sql = "select * from penempatan where tapel='$tapel' and smt='$smt' and rombel='$kelas' order by nama asc";
$query = $connect->query($sql);
$mapel=$connect->query("SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
    FROM kurikulum_kelas
    LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    WHERE kurikulum_kelas.id_rombel = '$kelas' AND kurikulum_mapel.id_mapel = '$mp'")->fetch_assoc();
    

$sqlrombel = $connect->query("SELECT * FROM rombel WHERE id_rombel = '$kelas'")->fetch_assoc();
$namakelas = $sqlrombel['nama_rombel'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table class="table table-striped table-hover mb-0" border="1" style="border-collapse:collapse;" width="100%">
		<thead>
			<tr>
				<th>No.</th>
                <th>ID Siswa</th>
                <th>Kelas</th>
				<th>NISN</th>
				<th>Nama</th>
				<?php 
				$sql3 = "select * from tp where kelas='$kelas' and lm='$materi' and smt='$smt' and mapel='$mp' order by tp asc";
				$query3 = $connect->query($sql3);
				while($sm=$query3->fetch_assoc()) {
				?>
				<th><?=$sm['tp'];?></th>
				<?php } ?>
			</tr>
		</thead>
		<tbody>
	<?php
	$no = 0;
while($s=$query->fetch_assoc()) {
	$idp=$s['peserta_didik_id'];
	$siswa=$connect->query("select * from siswa where peserta_didik_id='$idp'")->fetch_assoc();
	$sql2 = "select * from tp where kelas='$kelas' and lm='$materi' and smt='$smt' and mapel='$mp' order by tp asc";
	$query2 = $connect->query($sql2);
	$no++;
?>
			<tr>
				<td><?=$no;?></td>
                <td><?=$idp;?></td>
                <td><?=$namakelas;?></td>
				<td><?=$siswa['nisn'];?></td>
				<td><?=$siswa['nama'];?></td>
<?php 
	while($sl=$query2->fetch_assoc()) {
		$tpem=$sl['tp'];
		$sql1 = "select * from formatif where id_pd='$idp' and smt='$smt' and tapel='$tapel' and mapel='$mp' and lm='$materi' and tp='$tpem'";
		$nh = $connect->query($sql1);
		$m=$nh->fetch_assoc();
?>
				<td></td>
<?php 
	}
?>
			</tr>
<?php 
}
?>
	</tbody>
</table>
</body>
</html>