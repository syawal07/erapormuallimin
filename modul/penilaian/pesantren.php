<?php
ini_set('display_errors', 0);
require_once '../../config/db_connect.php';
$kelas=$_GET['kelas'];
$mp=$_GET['mp'];
$tapel=$_GET['tapel'];
$smt=$_GET['smt'];
$ab=substr($kelas,0,1);
$output = array('data' => array());

$sql = "SELECT DISTINCT peserta_didik_id, nama FROM penempatan WHERE tapel='$tapel' AND smt='$smt' AND rombel='$kelas' ORDER BY nama ASC";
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
<input type="hidden" name="tapel" value="<?=$tapel;?>">
<input type="hidden" name="smt" value="<?=$smt;?>">

<div class="row">
	<div class="col-lg-4">
		<div class="form-group">
			<label>Pilih File Import</label>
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
				<th>Nilai</th>
			</tr>
		</thead>
		<tbody>
	<?php
	$no = 0;
while($s=$query->fetch_assoc()) {
	$idp=$s['peserta_didik_id'];
	$siswa_query=$connect->query("select * from siswa where peserta_didik_id='$idp'");
	$siswa = $siswa_query->num_rows > 0 ? $siswa_query->fetch_assoc() : array();
	
	$nisn_siswa = isset($siswa['nisn']) ? $siswa['nisn'] : '-';
	$nama_siswa = isset($siswa['nama']) ? $siswa['nama'] : $s['nama'];
	
	$no++;
?>
			<tr>
				<td><?=$no;?></td>
				<td><?=$idp;?></td>
				<td><?=$nisn_siswa;?></td>
				<td><?=$nama_siswa;?></td>
<?php 
		$sql1 = "select * from data_pesantren where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel' and id_mapel='$mp'";
		$nh = $connect->query($sql1);
		
		$m = $nh->num_rows > 0 ? $nh->fetch_assoc() : array();
		
		if(empty($m) || empty($m['nilai'])){
			$nHar='';
		}else{
			$nHar=number_format((float)$m['nilai'],0);
		}
		
		$actionButton = '<span class="input form-control form-control-sm" contenteditable="true" data-old_value="'.$nHar.'"  onBlur="saveFormatif(this,\'nilai\',\''.$idp.'\',\''.$kelas.'\',\''.$smt.'\',\''.$tapel.'\',\''.$mp.'\')" onClick="highlightEdit(this);">'.$nHar.'</span>
		';
?>
				<td><?=$actionButton;?></td>
			</tr>
<?php 
}
?>
	</tbody>
</table>
</div>