<?php
require_once '../../config/db_connect.php';

$rowid = isset($_POST['rowid']) ? $_POST['rowid'] : '';
$query_raport = $connect->query("select * from raport_ikm where id_raport='$rowid'");
$tujuan = $query_raport->num_rows > 0 ? $query_raport->fetch_assoc() : array();

$kelas = isset($tujuan['kelas']) ? $tujuan['kelas'] : '';
$smt = isset($tujuan['smt']) ? $tujuan['smt'] : '';
$mp = isset($tujuan['mapel']) ? $tujuan['mapel'] : '';
$tapel = isset($tujuan['tapel']) ? $tujuan['tapel'] : '';
$idp = isset($tujuan['id_pd']) ? $tujuan['id_pd'] : '';

$nilai_raw = isset($tujuan['nilai']) ? (float)$tujuan['nilai'] : 0;
$nilai = number_format($nilai_raw, 0);

$deskripsi = isset($tujuan['deskripsi']) ? $tujuan['deskripsi'] : '';
$data = explode("|" , $deskripsi);
$kelebihan = isset($data[0]) ? $data[0] : '';
$kelemahan = isset($data[1]) ? $data[1] : '';

$query_siswa = $connect->query("select * from siswa where peserta_didik_id='$idp'");
$nama = $query_siswa->num_rows > 0 ? $query_siswa->fetch_assoc() : array('nama' => '');
?>
<div class="modal-header">
    <h5 class="modal-title">Rapor <?=$nama['nama'];?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <input type="hidden" class="form-control" id="kelas" name="kelas" value="<?=$kelas;?>">
    <input type="hidden" class="form-control" id="smt" name="smt" value="<?=$smt;?>">
    <input type="hidden" class="form-control" id="mp" name="mp" value="<?=$mp;?>">
    <input type="hidden" class="form-control" id="idr" name="idr" value="<?=$rowid;?>">
    <input type="hidden" class="form-control" id="idpd" name="idpd" value="<?=$idp;?>">
    <input type="hidden" name="kelemahan" value="<?=$kelemahan;?>">
    <div class="mb-4">
        <label class="form-label" for="example-text-input">Nilai</label>
        <input type="text" class="form-control" value="<?=$nilai;?>" name="nilai">
    </div>
    <div class="mb-4">
        <label class="form-label" for="example-text-input">Kelebihan</label>
        <textarea class="form-control" id="kelebihan" name="kelebihan" rows="4"><?=$kelebihan;?></textarea>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
</div>