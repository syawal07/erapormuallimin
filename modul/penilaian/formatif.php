<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../../config/db_connect.php';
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
	?>

<form id="formImport" name="formImport" enctype="multipart/form-data">
<input type="hidden" name="kelas" value="<?=$kelas;?>">
<input type="hidden" name="mp" value="<?=$mp;?>">
<input type="hidden" name="lm" value="<?=$materi;?>">
<input type="hidden" name="tapel" value="<?=$tapel;?>">
<input type="hidden" name="smt" value="<?=$smt;?>">

<div class="row">
	<div class="col-lg-4">
		<div class="form-group">
			<label>Pilih File Import</lable>
			<input type="file" name="file" id="file" class="form-control">
		</div>
	</div>
	<div class="col-lg-6">
		<div class="form-group">
			<br>
			<a href="#" class="btn btn-success" onclick="download_template('xlsx')" >
				<i class="fa fa-file"></i> Template
			</a>
			<button type="button" class="btn btn-info" onclick="proses_import()">
				<i class="fa fa-download"></i> Proses Impor
			</button>
		</div>
	</div>
</div>	
</form>
<div class="table-responsive">
	<table class="table table-striped table-hover mb-0" id="datatable-1">
		<thead>
			<tr>
				<th>No.</th>
				<th>ID Siswa</th>
				<th>NISN</th>
				<th>Nama</th>
				<?php 
				$sql3 = "select * from tp where kelas='$kelas' and smt='$smt' and mapel='$mp' order by tp asc";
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
	$sql2 = "select * from tp where kelas='$kelas' and smt='$smt' and mapel='$mp' order by tp asc";
	$query2 = $connect->query($sql2);
	$no++;
?>
			<tr>
				<td><?=$no;?></td>
				<td><?=$idp;?></td>
				<td><?=$siswa['nisn'];?></td>
				<td><?=$siswa['nama'];?></td>
<?php 
	while($sl=$query2->fetch_assoc()) {
		$tpem=mysqli_real_escape_string($connect,stripslashes($sl['tp']));
		
		$sql1 = "select * from formatif where id_pd='$idp' and smt='$smt' and tapel='$tapel' and kelas ='$kelas' and mapel='$mp' and tp='$tpem'";
		$nh = $connect->query($sql1);
		
		if(!$nh){
			printf("Error message: %s\n", $connect->error);
		} 

		$m=$nh->fetch_assoc();
			if(empty($m['nilai'])){
				$nHar='';
			}else{
				$nHar=number_format($m['nilai'],0);
			}
		
		//$ids=$s['id_lm'];
		$actionButton = '<span class="input form-control form-control-sm" contenteditable="true" data-old_value="'.$nHar.'"  onBlur="saveFormatif(this,\'nilai\',\''.$idp.'\',\''.$kelas.'\',\''.$smt.'\',\''.$tapel.'\',\''.$mp.'\',\''.$tpem.'\',\''.$materi.'\')" onClick="highlightEdit(this);">'.$nHar.'</span>
		';
?>
				<td><?=$actionButton;?></td>
<?php 
	}
?>
			</tr>
<?php 
}
?>
	</tbody>
</table>
</div>
