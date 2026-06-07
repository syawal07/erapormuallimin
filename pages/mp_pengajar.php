<?php
session_start();
$level = $_SESSION['level'];
require_once '../../config/db_connect.php';
$kelas=$_GET['kelas'];
$idku = $_GET['idguru'];

?>
<select class="form-select" id="mp" name="mp">
    <option value="0">Pilih Mapel</option>
    <?php 
    // if($level == 11):
    //     $sql4 = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
    //     FROM kurikulum_kelas
    //     LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    //     LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    //     LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    //     WHERE kurikulum_kelas.id_rombel = '$kelas' ORDER BY mapel.nama_mapel ASC";
    // else:
    //     $sql4 = "SELECT kurikulum_guru.*, ptk.nama, rombel.nama_rombel, mapel.nama_mapel FROM `kurikulum_guru` 
    //             LEFT JOIN ptk ON ptk.id = kurikulum_guru.id_guru
    //             LEFT JOIN rombel ON rombel.id_rombel = kurikulum_guru.id_rombel
    //             LEFT JOIN mapel ON mapel.id_mapel =kurikulum_guru.id_mapel
    //             WHERE kurikulum_guru.id_guru = '$idku' AND kurikulum_guru.id_rombel = '$kelas'  ORDER BY mapel.nama_mapel ASC;";
    // endif;       
    $sql4 = "SELECT * FROM mapel ORDER BY nama_mapel ASC"; 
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