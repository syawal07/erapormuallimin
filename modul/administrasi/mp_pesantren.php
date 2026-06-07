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
    
    $sql4 = "SELECT * FROM mapel WHERE is_pesantren = 'Y' ORDER BY nama_mapel ASC";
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