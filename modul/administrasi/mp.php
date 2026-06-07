<?php
session_start();
$level = $_SESSION['level'];
require_once '../../config/db_connect.php';
$kelas=$_GET['kelas'];

?>
<select class="form-select" id="mp" name="mp">
    <option value="0">Pilih Mapel</option>
    <?php 
    // $sql4 = "select * from mata_pelajaran order by id_mapel asc";
    $sql4 = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
    FROM kurikulum_kelas
    LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    WHERE kurikulum_kelas.id_rombel = '$kelas'";
    $query4 = $connect->query($sql4);
    while($mp=$query4->fetch_assoc()){
        // if($mp['id_mapel']==1){
        //     //kosongkan
        // }elseif($mp['id_mapel']==6){
        //     //kosongkan
        // }elseif($mp['id_mapel']==8){
        //     //kosongkan 
        // }else{
    ?>
    <option value="<?=$mp['id_mapel'];?>"><?=$mp['nama_mapel'];?></option>
    <?php //}

} ?>
</select>