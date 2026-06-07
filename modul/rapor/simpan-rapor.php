<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../config/db_connect.php';
//if form is submitted
if($_POST) {	

	$validator = [];
	$kelas=$_POST['kelas'];
	$mp=$_POST['mp'];
	$tapel=$_POST['tapel'];
	$smt=$_POST['smt'];
	$ab=$kelas;
    $cekformatif=$connect->query("SELECT * FROM formatif WHERE kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->num_rows;

    if($cekformatif==0){
        $validator['success'] = false;
        $validator['messages'] = "Nilai Formatif belum lengkap. Silahkan periksa pada Input Formatif.";
    };

 
    $sql = "select * from penempatan where rombel='$kelas' and tapel='$tapel' and smt='$smt' order by nama asc";
    $query = $connect->query($sql);
    while ($row = $query->fetch_assoc()) {
        $pdid =$row['peserta_didik_id'];
        if(empty($smt) || empty($pdid)){
            $validator['success'] = false;
            $validator['messages'] = "Error Input";
        }else{
            $ceksts=$connect->query("SELECT * FROM sts WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->num_rows;
            $ceksas=$connect->query("SELECT * FROM sas WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->num_rows;
            if($ceksts==0 or $ceksas==0){
                $validator['success'] = false;
                $validator['messages'] = "Nilai STS atau SAS masih kosong!";
            };

            

            $kelebihan=$connect->query("SELECT * FROM formatif WHERE id_pd='$pdid' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp' order by nilai desc")->fetch_assoc();
            // $kelemahan=$connect->query("SELECT * FROM formatif WHERE id_pd='$pdid' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp' order by nilai asc")->fetch_assoc();

            // var_dump($kelebihan);
            
            // echo "<br>Kelamahan".var_dump($kelemahan);

            // if(!empty($kelebihan)){
            //     $lm1=$kelebihan['lm'];
            //     $tp1=$kelebihan['tp'];
            // } else {
            //     $lm1='Kelebihan : Nilai Formatif Belum Lengkap';
            //     $tp1='-';
            // }

            // if(!empty($kelemahan)){
            //     $lm2=$kelemahan['lm'];
            //     $tp2=$kelemahan['tp'];
            // } else {
            //     $lm1='Kelemahan : Nilai Formatif Belum Lengkap';
            //     $tp1='-';
            // }

            // $lm1=$kelebihan['lm'];
            $tp1=$connect->real_escape_string(stripslashes($kelebihan['tp']));
            // $lm2=$kelemahan['lm'];
            // $tp2= $connect->real_escape_string(stripslashes($kelemahan['tp']));

            // var_dump($tp1);
            // var_dump($tp2);
            

            
            $tujuan1=$connect->query("SELECT * FROM tp WHERE kelas='$ab' AND tp = '$tp1' AND mapel='$mp'")->fetch_assoc();
            // $tujuan2=$connect->query("SELECT * FROM tp WHERE kelas='$ab' AND tp = '$tp2' AND mapel='$mp'")->fetch_assoc();

          

            $totaltp = $connect->query("SELECT * FROM tp WHERE kelas='$ab' AND mapel='$mp'")->num_rows;
            if($totaltp > 1){
                $rataFor=$connect->query("SELECT AVG(nilai) as rataformatif FROM formatif WHERE id_pd='$pdid' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
            } else {
                $rataFor=$connect->query("SELECT id_pd, kelas, mapel, nilai as rataformatif FROM formatif WHERE id_pd='$pdid' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
            }
            
            // var_dump($rataFor);
            
            $rataSum=$connect->query("SELECT AVG(nilai) as ratasumatif FROM sumatif WHERE id_pd='$pdid' AND kelas='$ab' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
            $nilaiSTS=$connect->query("SELECT * FROM sts WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
            $nilaiSAS=$connect->query("SELECT * FROM sas WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
            
            // $nilaiRapor=round(($rataFor['rataformatif']+$rataSum['ratasumatif']+$nilaiSTS['nilai']+$nilaiSAS['nilai'])/4,0);

            $bobot_formatif = round($rataFor['rataformatif'] * 0.65);
            $bobot_sumatif_tengah = round($nilaiSTS['nilai'] * 0.15);
            $bobot_sumatif_akhir = round($nilaiSAS['nilai'] * 0.2);

            // $bobot_formatif = $rataFor['rataformatif'];
            $nilaiRapor = $bobot_formatif + $bobot_sumatif_tengah + $bobot_sumatif_akhir;

            if($nilaiRapor >=90 && $nilaiRapor <= 100){
                $predikat_teks = 'sangat baik';
                $predikat_huruf = 'A';
            } elseif($nilaiRapor >= 80 && $nilaiRapor <= 89){
                $predikat_teks = 'baik';
                $predikat_huruf = 'B';
            } elseif($nilaiRapor >= 70 && $nilaiRapor <= 79){
                $predikat_teks = 'cukup';
                $predikat_huruf = 'C';
            } elseif($nilaiRapor < 70){
                $predikat_teks = 'kurang';
                $predikat_huruf = 'D';
            } else {
                $predikat_teks = 'sangat kurang';
                $predikat_huruf = 'E';
            }


            // if(!empty($tujuan1)){
            //     $tp1_nama = $tujuan1['nama_tp'];
            //     $deskripsi1="Menunjukkan pemahaman yang ".$predikat_teks." dalam ".$tp1_nama;
            
            // } else {
            //     $deskripsi1 = 'Deskripsi 1 : Nilai Formatif belum lengkap';
            // }
            


            // if(!empty($tujuan2)){
            //     $tp2_nama = $tujuan2['nama_tp'];
            //     $deskripsi2="Cukup dalam ".$tp2_nama;
            // } else {
            //     $deskripsi2="Deskripsi 2 : Nilai Formatif Belum Lengkap";
            // }

            $tp1_nama = ucfirst($tujuan1['nama_tp']);
            

            $deskripsi1="Menunjukkan pemahaman yang ".$predikat_teks." dalam ".$tp1_nama;
            $deskripsi2 = '';
            // if(!empty($tujuan2['nama_tp'])){
            //     $tp2_nama =  ucfirst($tujuan2['nama_tp']);
            //     $deskripsi2="Cukup dalam ".$tp2_nama;
            // } else {
            //     $deskripsi2 = '';
            // }
            

            
            $nDesL=$deskripsi1."|".$deskripsi2;
            $nDes=strip_tags($connect->real_escape_string($nDesL));



            if($nilaiRapor == 0){
                $validator['success'] = false;
                $validator['messages'] = "Nilai Masih Kosong. Silahkan input nilai terlebih dahulu";
            } else {
                $cekrapor=$connect->query("SELECT * FROM raport_ikm WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->num_rows;
                if($cekrapor>0){
                    $idr=$connect->query("SELECT * FROM raport_ikm WHERE id_pd='$pdid' AND kelas='$kelas' AND smt='$smt' AND tapel='$tapel' AND mapel='$mp'")->fetch_assoc();
                    $nilaiRaporlama=$idr['nilai'];
                    $deslama=$idr['deskripsi'];
                    // if($nilaiRapor==$nilaiRaporlama) {
                    //     $validator['success'] = false;
                    //     $validator['messages'] = "Tidak ada perubahan nilai Rapor!!";
                    // }else{
                        $idrp=$idr['id_raport'];
                        $sql1 = "UPDATE raport_ikm set nilai='$nilaiRapor', deskripsi='$nDes' WHERE id_raport='$idrp'";
                        $query1 = $connect->query($sql1);
                        if($query1 === TRUE) {			
                            $validator['success'] = true;
                            $validator['messages'] = "Rapor berhasil diupdate!";		
                        } else {		
                            $validator['success'] = false;
                            $validator['messages'] = "Error update raport???";
                        };
                    // };
                }else{
                    $sql1 = "INSERT INTO raport_ikm(id_pd,kelas,smt,tapel,mapel,nilai,deskripsi) VALUES('$pdid','$kelas','$smt','$tapel','$mp','$nilaiRapor','$nDes')";
                    $query1 = $connect->query($sql1);
                    if($query1 === TRUE) {			
                        $validator['success'] = true;
                        $validator['messages'] = "Rapor berhasil digenerate!";		
                    } else {		
                        $validator['success'] = false;
                        $validator['messages'] = "Error Generate Raport???";
                    };
                };
            }

            
        };
    }    
	// close the database connection
	$connect->close();
	echo json_encode($validator);
}