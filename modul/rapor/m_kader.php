<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../config/db_connect.php';
$ids=$_POST['rowid'];
$tapel=$_POST['tapel'];
$smt=$_POST['smt'];
$kelas=$_POST['kelas'];
$siswa=$connect->query("select * from siswa where peserta_didik_id='$ids'")->fetch_assoc();

$query_kelas = $connect->query("SELECT nama_rombel FROM rombel WHERE id_rombel = '$kelas'")->fetch_assoc();
$exkelas = explode(" ",$query_kelas['nama_rombel']);
$tingkat = $exkelas[0];

if($tingkat == "VII"){
    $tingkatan = 7;
} elseif($tingkat == "VIII"){
    $tingkatan = 8;

} elseif($tingkat == "IX"){
    $tingkatan = 9;
} elseif($tingkat == "X"){
    $tingkatan = 10;
} elseif($tingkat == "XI"){
    $tingkatan = 11;
} elseif($tingkat == "XII"){
    $tingkatan = 12;
}

$sql = "SELECT * FROM materi_kader WHERE tingkat = '$tingkatan' order by id asc";
$query = $connect->query($sql);
if(!$query){
    echo 'Terjadi Kesalahan Query : '.$connect->error;
}
?>

<!-- Connections -->
				<div class="modal-header">
					<h5 class="modal-title">Data Kegiatan Pengkaderan <?=$siswa['nama'];?></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="idpd" class="form-control"  value="<?=$siswa['peserta_didik_id'];?>">
					<input type="hidden" name="smt" class="form-control"  value="<?=$smt;?>">
					<input type="hidden" name="tapel" class="form-control"  value="<?=$tapel;?>">
					<input type="hidden" name="kelas" class="form-control"  value="<?=$kelas;?>">
					<div class="form-group form-group-default">
						<label>Kegiatan Pengkaderan</label>
						<select class="form-select" id="ide" name="ide">
						<?php 
						while ($row = $query->fetch_assoc()) {
						?>
							<option value="<?=$row['id'];?>"><?=$row['nama_materi'];?></option>
						<?php 
						}
						?>
						</select>
					</div>
					<div class="form-group form-group-default">
						<label>Deskripsi Pengkaderan</label>
						<textarea class="form-control" id="keterangan" name="keterangan" rows="4" placeholder="Masukkan Deskripsi"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary">Simpan</button>
					<button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
				</div>
				
		
          <!-- END Connections -->