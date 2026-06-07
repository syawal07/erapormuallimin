<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

session_start();

 include 'fpdf/fpdf.php';
 include 'exfpdf.php';
 include 'easyTable.php';
 include "../modul/qrcode/phpqrcode/qrlib.php";
 include '../config/db_connect.php';
 function TanggalIndo($tanggal)
{
	$bulan = array ('Januari',
				'Februari',
				'Maret',
				'April',
				'Mei',
				'Juni',
				'Juli',
				'Agustus',
				'September',
				'Oktober',
				'November',
				'Desember'
			);
	$split = explode('-', $tanggal);
	return $split[2] . ' ' . $bulan[ (int)$split[1]-1 ] . ' ' . $split[0];
};
$idp=$_GET['idp'];
$kelas=$_GET['kelas'];
$smt=$_GET['smt'];
$tapel=$_GET['tapel'];
$tahun1=substr($tapel,0,4);
$tahun2=substr($tapel,5,4);
if($smt==1){
	$smts="Ganjil";
}else{
	$smts="Genap";
};
$sqls = "select * from siswa where peserta_didik_id='$idp'";
$querys = $connect->query($sqls);
$siswa=$querys->fetch_assoc();
$rombs=$connect->query("select rombel.nama_rombel, penempatan.* 
from penempatan
left join rombel ON rombel.id_rombel = penempatan.rombel
where penempatan.peserta_didik_id='$idp' and penempatan.tapel='$tapel' and penempatan.smt='$smt'")->fetch_assoc();
$namafilenya="Raport ".$siswa['nama']." Semester ".$smt." Tahun ".$tahun1."-".$tahun2.".pdf";
//$namafilenya=$tahun1.$tahun2.$smt."-".$siswa['nama'].".pdf";
 
 $pdf=new exFPDF('P','mm',array(210,297));

//Halaman 1
 $pdf->AddPage(); 
 $pdf->SetFont('Arial','',12);

 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:15; font-style:B;');
 $table2->easyCell('','img:muallimin.png,w35;align:C');
 $table2->printRow();
 $table2->endTable(5);
 
 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:20; font-style:B;');
 $table2->easyCell('RAPOR PESERTA DIDIK', 'align:C;');
 $table2->printRow();
//  $table2->rowStyle('font-size:20; font-style:B;');
//  $table2->easyCell('PESERTA DIDIK', 'align:C;');
//  $table2->printRow();
 $table2->rowStyle('font-size:20; font-style:B;');
 $table2->easyCell('MADRASAH MUALLIMIN MUHAMMADIYAH', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:20; font-style:B;');
 $table2->easyCell('YOGYAKARTA', 'align:C;');
 $table2->printRow(10);
 $tempdir = "../modul/qrcode/temp/";
 if (!file_exists($tempdir)){
	mkdir($tempdir);
 };
 $isi_teks = "https://erapor.muallimin.my.id/rapor/ikm/".$tahun1.$tahun2."/".$smt."/".$idp;
$namafile = $idp.".png";
$quality = 'H'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
$ukuran = 5; //batasan 1 paling kecil, 10 paling besar
$padding = 2;
QRcode::png($isi_teks,$namafile,QR_ECLEVEL_L,5,2);
//QRCode::png($isi_teks,$tempdir.$namafile,$quality,$ukuran,$padding);
$QR = imagecreatefrompng($namafile);
$logopng = imagecreatefrompng('../assets/'.$cfg['image_login']);
$QR_width = imagesx($QR);
$QR_height = imagesy($QR);
$logo_width = imagesx($logopng);
$logo_height = imagesy($logopng);
			
list($newwidth, $newheight) = getimagesize('../assets/'.$cfg['image_login']);
$out = imagecreatetruecolor($QR_width, $QR_width);
imagecopyresampled($out, $QR, 0, 0, 0, 0, $QR_width, $QR_height, $QR_width, $QR_height);
imagecopyresampled($out, $logopng, $QR_width/2.65, $QR_height/2.65, 0, 0, $QR_width/4, $QR_height/4, $newwidth, $newheight);
imagepng($out,$namafile);
imagedestroy($out);
//  $table2->rowStyle('font-size:20; font-style:B;');
//  $table2->easyCell('','img:'.$namafile.',w35;align:C');
//  $table2->printRow();
 $table2->endTable(60);
 
 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:12');
 $table2->easyCell('Nama Peserta Didik', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:16; ;border:1');
 $table2->easyCell($siswa['nama'], 'align:C;font-style:B;');
 $table2->printRow();
 $table2->rowStyle('font-size:12');
 $table2->easyCell('NIS', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:16; min-height:10;border:1');
 $table2->easyCell($siswa['nis'], 'align:C;font-style:B;');
 $table2->printRow();
 $table2->rowStyle('font-size:12');
 $table2->easyCell('NISN', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:16; min-height:10;border:1');
 $table2->easyCell($siswa['nisn'], 'align:C;font-style:B;');
 $table2->printRow();
 $table2->endTable(20);
 
 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:14; font-style:B;');
 $table2->easyCell('PIMIPINAN PUSAT MUHAMMADIYAH', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:14; font-style:B;');
 $table2->easyCell("MADRASAH MU'ALLIMIN MUHAMMADIYAH YOGYAKARTA", 'align:C;');
 $table2->printRow();
 $table2->endTable();
 
 //halaman 2
$id_prov=$siswa['provinsi'];
$id_kab=$siswa['kabupaten'];
$id_kec=$siswa['kecamatan'];
$id_des=$siswa['kelurahan'];
$prov=$connect->query("select * from provinsi where id_prov='$id_prov'")->fetch_assoc();
$kab=$connect->query("select * from kabupaten where id='$id_kab'")->fetch_assoc();
$kec=$connect->query("select * from kecamatan where id='$id_kec'")->fetch_assoc();
$nkec=$kec['nama'];
$des=$connect->query("select * from desa where id='$id_des'")->fetch_assoc();
$ndes=$des['nama'];

 $pdf->AddPage(); 
 $pdf->AddFont('lato','','Lato-Regular.php');
 $pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
 $pdf->AddFont('FontUTF8','B','Arimo-Bold.php'); 
 $pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php'); 
 $pdf->AddFont('FontUTF8','I','Arimo-Italic.php'); 
 $pdf->SetFont('times','',12);

 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:15; font-style:B;');
 $table2->easyCell('IDENTITAS PESERTA DIDIK', 'align:C;');
 $table2->printRow();
 $table2->endTable(10);
 
 $table3=new easyTable($pdf, '{60, 8, 1, 110}','align:L');
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Nama Peserta Didik');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['nama'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('NIS');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['nis'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('NISN');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['nisn'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Tempat, Tanggal Lahir');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['tempat'].', '.TanggalIndo($siswa['tanggal']),'border:B;');
 $table3->printRow();
 
 if($siswa['jk']==="L"){
	 $kelam="Laki-laki";
 }else{
	 $kelam="Perempuan";
 };
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Jenis Kelamin');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($kelam,'border:B;');
 $table3->printRow();
 
 $idag=$siswa['agama'];
 $pag=$connect->query("select * from agama where id_agama='$idag'")->fetch_assoc();
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Agama');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($pag['nama_agama'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Pendidikan Sebelumnya');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['pend_sebelum'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:10');
 $table3->easyCell('Alamat Peserta Didik');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['alamat'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('.');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Nama Orang Tua');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Ayah');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['nama_ayah'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Ibu');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['nama_ibu'],'border:B;');
 $table3->printRow();
 
 $idpa=$siswa['pek_ayah'];
 $peka=$connect->query("select * from pekerjaan where id_pekerjaan='$idpa'")->fetch_assoc();
 $idpi=$siswa['pek_ibu'];
 $peki=$connect->query("select * from pekerjaan where id_pekerjaan='$idpi'")->fetch_assoc();
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Pekerjaan Orang Tua');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Ayah');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($peka['nama_pekerjaan'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Ibu');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($peki['nama_pekerjaan'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Alamat Orang Tua');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->printRow();
 
 $table3->rowStyle('font-size:10');
 $table3->easyCell('Jalan');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($siswa['jalan'],'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Kelurahan/Desa');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($ndes,'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Kecamatan');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell($nkec,'border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Kabupaten/Kota');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Provinsi');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Wali Peserta Didik');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Nama');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Pekerjaan');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 
 $table3->rowStyle('font-size:12');
 $table3->easyCell('Alamat');
 $table3->easyCell(':');
 $table3->easyCell('');
 $table3->easyCell('','border:B;');
 $table3->printRow();
 $table3->endTable(15);
 $ks=$connect->query("select * from ptk where jenis_ptk_id='99'")->fetch_assoc();
if($ks['gelar']==' '){
	$namaks=strtoupper($ks['nama']);
}else{
	$namaks=strtoupper($ks['nama']).', '.$ks['gelar'];
};
 $table3=new easyTable($pdf, '{10, 30, 20, 8, 1, 110}','align:L');
 $table3->rowStyle('font-size:12;min-height:40');
 $table3->easyCell('');
 $table3->easyCell("Pas Foto\nUkuran\n3x4",'border:1;align:C;valign:M;font-style:B');
 $table3->easyCell('');
 $table3->easyCell('');
 $table3->easyCell('');

 
 $ttm=$connect->query("select * from titimangsa where smt='$smt' and tapel='$tapel'")->fetch_assoc();

$table3->easyCell("Yogyakarta, ".TanggalIndo(date('Y-m-d'))."\nDirektur");
$table3->printRow();
$table3->easyCell('');
$table3->easyCell("");
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell("");
$table3->printRow();
$table3->easyCell('');
$table3->easyCell("");
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell("");
$table3->printRow();
$table3->easyCell('');
$table3->easyCell("");
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell('');
$table3->easyCell("<b>Dr. Mhd. Lailan Arqam, S.Pd., M.Pd.</b>\nNBM.895833");
$table3->printRow();
 $table3->endTable(15);

//halaman 3
 $pdf->AddPage(); 
 $pdf->SetFont('helvetica','',12);

 $table2=new easyTable($pdf, 1);

 $table2->rowStyle('font-size:11; font-style:B;'); 
 $table2->easyCell('PIMPINAN PUSAT MUHAMMADIYAH', 'align:C;');

 $table2->printRow();
 $table2->rowStyle('font-size:11; font-style:B;');
 $table2->easyCell('MADRASAH MUALLIMIN MUHAMMADIYAH YOGYAKARTA', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:10; font-style:I;');
 $table2->easyCell('Jl. Letjen S. Parman No. 68 Rt. 44 Rw.9', 'align:C;');
 $table2->printRow();
 $table2->rowStyle('font-size:10; font-style:I;');
 $table2->easyCell('Kecamatan Wirobrajan, Kota Yogyakarta - D.I Yogyakarta', 'align:C; border:B;font-style:I');
 $table2->printRow();
//  $table2->rowStyle('font-size:15; font-style:B;');
//  $table2->easyCell('LAPORAN HASIL BELAJAR (RAPOR)', 'align:C;'); 
//  $table2->printRow();
 $table2->endTable();
 
 $table3=new easyTable($pdf, '{80, 8, 140, 70, 8, 60}','align:L');
 $table3->rowStyle('font-size:10');
 $table3->easyCell('NAMA');
 $table3->easyCell(':');
 $table3->easyCell($siswa['nama']);
 $table3->easyCell('Kelas');
 $table3->easyCell(':');
 $table3->easyCell($rombs['nama_rombel']);
 $table3->printRow();
 $table3->rowStyle('font-size:10');
 $table3->easyCell('NISN / NIS');
 $table3->easyCell(':');
 $table3->easyCell($siswa['nisn'].' / '.$siswa['nis']);
 $table3->easyCell('Fase');
 $table3->easyCell(':');
 $ab = explode(" ",$rombs['nama_rombel']);
 if($ab[0]=="VII" or $ab[0]=="VIII" or $ab[0] == "IX"){
	 $vase="D";
	 $kktp = "76";
 }elseif($ab[0]=="XI" or $ab[0]=="XII" or $ab[0] == "X"){
	 $vase="F";
	 $kktp = "77";
 }else{
	 $vase="E";
	 $kktp = "60";
 }
 $table3->easyCell($vase);
 $table3->printRow();
 $table3->rowStyle('font-size:10');
 $table3->easyCell('Madrasah');
 $table3->easyCell(':');
 $table3->easyCell('Madrasah Muallimin Muhammadiyah');
 $table3->easyCell('Semester');
 $table3->easyCell(':');
 $table3->easyCell($smt == 1 ? 'Ganjil' : 'Genap');
 $table3->printRow();
 $table3->rowStyle('font-size:10');
 $table3->easyCell('Alamat Sekolah');
 $table3->easyCell(':');
//  $table3->easyCell($cfg['alamat_sekolah']);
$table3->easyCell('Jl. Letjen S.Parman No. 68 RT 44/09');
 $table3->easyCell('Tahun Pelajaran');
 $table3->easyCell(':');
 $table3->easyCell($tapel);
 $table3->printRow();
 $table3->rowStyle('font-size:10');
 $table3->easyCell('');
 $table3->easyCell('');
//  $table3->easyCell($cfg['alamat_sekolah']);
$table3->easyCell('');
 $table3->easyCell('KKTP');
 $table3->easyCell(':');
 $table3->easyCell('77');
  $table3->printRow();
 
 $table3->endTable(0);

 $table2=new easyTable($pdf, 1);
 $table2->rowStyle('font-size:15; font-style:B;');
 $table2->easyCell('', 'align:C; border:B');
 $table2->printRow();
 $table2->rowStyle('font-size:11; font-style:B;');
$table2->easyCell('CAPAIAN HASIL BELAJAR', 'align:C;'); 
$table2->printRow();
 $table2->endTable(5);
 
//====================================================================
//Isi Raport

$rapo_h=new easyTable($pdf, '{85, 20, 135}', 'border:1');
$rapo_h->rowStyle('font-size:9; font-style:B; bgcolor:#BEBEBE;min-height:5');
$rapo_h->easyCell('Muatan Pelajaran','align:C; valign:M');
$rapo_h->easyCell('Nilai','align:C; valign:M');
// $rapo_h->easyCell('KKTP','align:C; valign:M');
$rapo_h->easyCell('Catatan Kompetensi','align:C; valign:M');
$rapo_h->printRow(true);
$rapo_h->endTable();


if($kelas)



//CORE SUBJECT

$sqlgrup = "SELECT kurikulum_mapel.tipe
FROM kurikulum_kelas
LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
WHERE kurikulum_kelas.id_rombel = '$kelas'
AND tipe = 'coresub'";
$querygr = $connect->query($sqlgrup);
$dtgr = $querygr->fetch_assoc();




if(!empty($dtgr)){
    $rapo_h2=new easyTable($pdf, '{240}', 'border:1');
    $rapo_h2->rowStyle('font-size:9; bgcolor:#BEBEBE;min-height:5; font-style:B;');
    $rapo_h2->easyCell('A. CORE SUBJECT','align:L; valign:M');
    $rapo_h2->printRow(true);
    $rapo_h2->endTable();

    $sql_mapel_umum = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
    FROM kurikulum_kelas
    LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    WHERE kurikulum_kelas.id_rombel = '$kelas'
    AND kurikulum_mapel.tipe = 'coresub'";

    $rapo=new easyTable($pdf, '{15, 70, 20, 135}', 'border:1');
    $query1 = $connect->query($sql_mapel_umum);
    $nilaimp='';
    $nomor=1;
    while ($row1 = $query1->fetch_assoc()) {
        $idm = $row1['id_mapel'];
        $adape = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='$idm'")->num_rows;

        if ($adape > 0) {
            $query = $connect->query("select raport_ikm.*, kurikulum_mapel.kkm 
			FROM raport_ikm
			INNER JOIN kurikulum_mapel ON kurikulum_mapel.id_mapel  = raport_ikm.mapel
			WHERE raport_ikm.id_pd='$idp' and raport_ikm.kelas='$kelas' and raport_ikm.smt='$smt' and raport_ikm.tapel='$tapel' and raport_ikm.mapel='$idm'");

			if (!$query) {
				printf("Error message: %s\n", $connect->error);
			}

			$npe = $query->fetch_assoc();
            $nilaipe = number_format($npe['nilai'], 0);
            $data = explode("|", $npe['deskripsi']);
            $kelebihan = strtolower($data[0]);
            $kelemahan = $data[1];
            $deskripsi1 = $kelebihan;
			$kkm = $npe['kkm'];
        } else {
            // Lewati seluruh baris jika Nilai Akhir dan Catatan Kompetensi tidak tersedia
            $nilaipe = '-';
            $kelebihan = '';
            $kelemahan ='';
            $deskripsi1 = '';
			$kkm = '';
        }


        $rapo->rowStyle('font-size:9; padding:5;');
        $rapo->easyCell($nomor, 'align:C; valign:T');
        $rapo->easyCell($row1['nama_mapel'], 'valign:T');
        $rapo->easyCell($nilaipe, 'align:C; valign:T');
		// $rapo->easyCell($kktp, 'align:C; valign:T');
        $rapo->easyCell(ucfirst($kelebihan), 'valign:T');

        $rapo->printRow();
        $nomor = $nomor + 1;
    }

    //akhir tabel rapor
    $rapo->endTable(5);
}
//******** */
//END CORE SUBJECT



//COMPULSORY SUBJECT

$sqlgrup_compu = "SELECT kurikulum_mapel.tipe
FROM kurikulum_kelas
LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
WHERE kurikulum_kelas.id_rombel = '$kelas'
AND tipe = 'compusub'";
$querygr_compu = $connect->query($sqlgrup_compu);
$dtgr_compu = $querygr_compu->fetch_assoc();

if(!empty($dtgr_compu)){
    $rapo_h2_compu=new easyTable($pdf, '{240}', 'border:1');
    $rapo_h2_compu->rowStyle('font-size:9; bgcolor:#BEBEBE;min-height:5; font-style:B;');
    $rapo_h2_compu->easyCell('B. COMPULSORY SUBJECT','align:L; valign:M');
    $rapo_h2_compu->printRow(true);
    $rapo_h2_compu->endTable();


    $sql_mapel_umum = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
		FROM kurikulum_kelas
		LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
		LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
		LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
		WHERE kurikulum_kelas.id_rombel = '$kelas'
		AND kurikulum_mapel.tipe = 'compusub'";

		$rapo_comple=new easyTable($pdf, '{15, 70, 20, 135}', 'border:1');
		$query1 = $connect->query($sql_mapel_umum);
		$nilaimp='';
		$nomor=1;
		while ($row1 = $query1->fetch_assoc()) {
			$idm = $row1['id_mapel'];
			$adape = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='$idm'")->num_rows;

			if ($adape > 0) {
				$query = $connect->query("select raport_ikm.*, kurikulum_mapel.kkm 
				FROM raport_ikm
				INNER JOIN kurikulum_mapel ON kurikulum_mapel.id_mapel  = raport_ikm.mapel
				WHERE raport_ikm.id_pd='$idp' and raport_ikm.kelas='$kelas' and raport_ikm.smt='$smt' and raport_ikm.tapel='$tapel' and raport_ikm.mapel='$idm'");

				if (!$query) {
					printf("Error message: %s\n", $connect->error);
				}

				$npe = $query->fetch_assoc();
				$nilaipe = number_format($npe['nilai'], 0);
				$data = explode("|", $npe['deskripsi']);
				$kelebihan = strtolower($data[0]);
				$kelemahan = $data[1];
				$deskripsi1 = $npe['deskripsi'];
			} else {
				// Lewati seluruh baris jika Nilai Akhir dan Catatan Kompetensi tidak tersedia
				$nilaipe = '-';
				$kelebihan = '';
				$kelemahan ='';
				$deskripsi1 = '';
			}


			$rapo_comple->rowStyle('font-size:9;padding:5;');
			$rapo_comple->easyCell($nomor, 'align:C; valign:T');
			$rapo_comple->easyCell($row1['nama_mapel'], 'valign:T');
			$rapo_comple->easyCell($nilaipe, 'align:C; valign:T');
			// $rapo_comple->easyCell($kktp, 'align:C; valign:T');
			$rapo_comple->easyCell(ucfirst($kelebihan), 'valign:T');

			$rapo_comple->printRow();
			$nomor = $nomor + 1;
		}

		//akhir tabel rapor
		$rapo_comple->endTable(5);
    
}

//******** */
//END COMPULSORY SUBJECT



	//COMPULSORY SUBJECT
	$sqlgrup_comple = "SELECT kurikulum_mapel.tipe
    FROM kurikulum_kelas
    LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    WHERE kurikulum_kelas.id_rombel = '$kelas'
	AND tipe = 'comple'";
	$querygr_comple = $connect->query($sqlgrup_comple);
	$dtgr_comple = $querygr_comple->fetch_assoc();

	if(!empty($dtgr_comple)){
        $rapo_h2_comple=new easyTable($pdf, '{240}', 'border:1');
		$rapo_h2_comple->rowStyle('font-size:9; bgcolor:#BEBEBE;min-height:5; font-style:B;');
		$rapo_h2_comple->easyCell('C. COMPLEMENTARY','align:L; valign:M');
		$rapo_h2_comple->printRow(true);
		$rapo_h2_comple->endTable();

		$sql_mapel_umum = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
		FROM kurikulum_kelas
		LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
		LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
		LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
		WHERE kurikulum_kelas.id_rombel = '$kelas'
		AND kurikulum_mapel.tipe = 'comple'";

		$rapo_comple=new easyTable($pdf, '{15, 70, 20, 135}', 'border:1');
		$query1 = $connect->query($sql_mapel_umum);
		$nilaimp='';
		$nomor=1;
		while ($row1 = $query1->fetch_assoc()) {
			$idm = $row1['id_mapel'];
			$adape = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='$idm'")->num_rows;

			if ($adape > 0) {
				
				$query = $connect->query("select raport_ikm.*, kurikulum_mapel.kkm 
				FROM raport_ikm
				INNER JOIN kurikulum_mapel ON kurikulum_mapel.id_mapel  = raport_ikm.mapel
				WHERE raport_ikm.id_pd='$idp' and raport_ikm.kelas='$kelas' and raport_ikm.smt='$smt' and raport_ikm.tapel='$tapel' and raport_ikm.mapel='$idm'");

				if (!$query) {
					printf("Error message: %s\n", $connect->error);
				}
				$npe = $query->fetch_assoc();
				$nilaipe = number_format($npe['nilai'], 0);
				$data = explode("|", $npe['deskripsi']);
				$kelebihan = strtolower($data[0]);
				$kelemahan = $data[1];
				$deskripsi1 = $npe['deskripsi'];
			} else {
				// Lewati seluruh baris jika Nilai Akhir dan Catatan Kompetensi tidak tersedia
				$nilaipe = '-';
				$kelebihan = '';
				$kelemahan ='';
				$deskripsi1 = '';
			}


			$rapo_comple->rowStyle('font-size:9;padding:5');
			$rapo_comple->easyCell($nomor, 'align:C; valign:T');
			$rapo_comple->easyCell($row1['nama_mapel'], 'valign:T');
			$rapo_comple->easyCell($nilaipe, 'align:C; valign:T');
			
			$rapo_comple->easyCell(ucfirst($kelebihan), 'valign:T');

			$rapo_comple->printRow();
			$nomor = $nomor + 1;
		}

		//akhir tabel rapor
		$rapo_comple->endTable(5);
	}



	//COMPULSORY SUBJECT
	$sqlgrup_elec = "SELECT kurikulum_mapel.tipe
    FROM kurikulum_kelas
    LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
    LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
    LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
    WHERE kurikulum_kelas.id_rombel = '$kelas'
	AND tipe = 'elecsub'";
	$querygr_elec = $connect->query($sqlgrup_elec);
	$dtgr_elec = $querygr_elec->fetch_assoc();

	if(!empty($dtgr_elec)){
        $rapo_h2_elec=new easyTable($pdf, '{240}', 'border:1');
		$rapo_h2_elec->rowStyle('font-size:9; bgcolor:#BEBEBE;min-height:5; font-style:B;');
		$rapo_h2_elec->easyCell('D. ELECTIVE SUBJECT','align:L; valign:M');
		$rapo_h2_elec->printRow(true);
		$rapo_h2_elec->endTable();

        $sql_mapel_umum = "SELECT kurikulum_tu.nama_kurikulum, mapel.nama_mapel, mapel.id_mapel
		FROM kurikulum_kelas
		LEFT JOIN kurikulum_tu ON kurikulum_tu.id_kurikulum = kurikulum_kelas.id_kurikulum
		LEFT JOIN kurikulum_mapel ON kurikulum_mapel.id_kurikulum = kurikulum_tu.id_kurikulum
		LEFT JOIN mapel ON mapel.id_mapel = kurikulum_mapel.id_mapel
		WHERE kurikulum_kelas.id_rombel = '$kelas'
		AND kurikulum_mapel.tipe = 'elecsub'";

		$rapo_elec=new easyTable($pdf, '{15, 70, 20, 135}', 'border:1');
		$query1 = $connect->query($sql_mapel_umum);
		$nilaimp='';
		$nomor=1;
		while ($row1 = $query1->fetch_assoc()) {
			$idm = $row1['id_mapel'];
			$adape = $connect->query("select * from raport_ikm where id_pd='$idp' and kelas='$kelas' and smt='$smt' and tapel='$tapel' and mapel='$idm'")->num_rows;

			if ($adape > 0) {
				$query = $connect->query("select raport_ikm.*, kurikulum_mapel.kkm 
				FROM raport_ikm
				INNER JOIN kurikulum_mapel ON kurikulum_mapel.id_mapel  = raport_ikm.mapel
				WHERE raport_ikm.id_pd='$idp' and raport_ikm.kelas='$kelas' and raport_ikm.smt='$smt' and raport_ikm.tapel='$tapel' and raport_ikm.mapel='$idm'");

				if (!$query) {
					printf("Error message: %s\n", $connect->error);
				}

				$npe = $query->fetch_assoc();
				$nilaipe = number_format($npe['nilai'], 0);
				$data = explode("|", $npe['deskripsi']);
				$kelebihan = strtolower($data[0]);
				$kelemahan = $data[1];
				$deskripsi1 = $npe['deskripsi'];
			} else {
				// Lewati seluruh baris jika Nilai Akhir dan Catatan Kompetensi tidak tersedia
				$nilaipe = '-';
				$kelebihan = '';
				$kelemahan ='';
				$deskripsi1 = '';
			}


			$rapo_elec->rowStyle('font-size:9;padding:5;');
			$rapo_elec->easyCell($nomor, 'align:C; valign:T');
			$rapo_elec->easyCell($row1['nama_mapel'], 'valign:T');
			$rapo_elec->easyCell($nilaipe, 'align:C; valign:T');
			// $rapo_elec->easyCell($kktp, 'align:C; valign:T');
			$rapo_elec->easyCell(ucfirst($kelebihan) , 'align:L; valign:T');

			$rapo_elec->printRow();
			$nomor = $nomor + 1;
		}

		//akhir tabel rapor
		$rapo_elec->endTable(5);
	}

//=====================================
//END OF ISI RAPOR


$pdf->AddPage(); 

//Ekstrakurikuler
$table6=new easyTable($pdf, '{8,100}', 'align:L');
$table6->rowStyle('font-size:10; font-style:B;');
$table6->easyCell('B.');
$table6->easyCell('Ekstra Kurikuler');
$table6->printRow();
$table6->endTable();

$eks=new easyTable($pdf, '{20, 100, 200}', 'border:1');
$eks->rowStyle('font-size:10; font-style:B; bgcolor:#BEBEBE; min-height:10');
$eks->easyCell('No.','align:C; valign:M');
$eks->easyCell('Kegiatan Ekstrakurikuler','align:C; valign:M');
$eks->easyCell('Keterangan','align:C; valign:M');
$eks->printRow();
$ekstra = "select * from data_ekskul where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel' order by id_ekskul asc";
$queryed = $connect->query($ekstra);
$oke = $queryed->num_rows;
if($oke>0){
	$nomor=1;
	while ($rowed = $queryed->fetch_assoc()) {
		$idekskul=$rowed['id_ekskul'];
		$neks=$connect->query("select * from ekskul where id_ekskul='$idekskul'")->fetch_assoc();
		$eks->rowStyle('font-size:9; padding:3');
		$eks->easyCell($nomor.'.');
		$eks->easyCell($neks['nama_ekskul']);
		$eks->easyCell($rowed['keterangan'],'valign:T');
		$eks->printRow();
		$nomor=$nomor+1;
	};
};
if($oke==0){
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('1.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('2.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('3.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
}elseif($oke==1){
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('2.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('3.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
}else{
$eks->rowStyle('font-size:9; padding:3');
$eks->easyCell('3.');
$eks->easyCell('');
$eks->easyCell('');
$eks->printRow();
};
$eks->endTable(5);

//Prestasi

$table6=new easyTable($pdf, '{8,100}', 'align:L');
$table6->rowStyle('font-size:10; font-style:B;');
$table6->easyCell('C.');
$table6->easyCell('Prestasi');
$table6->printRow();
$table6->endTable();

$eks=new easyTable($pdf, '{20, 100, 200}', 'border:1');
$eks->rowStyle('font-size:9; font-style:B; bgcolor:#BEBEBE; min-height:10');
$eks->easyCell('No.','align:C; valign:M');
$eks->easyCell('Bidang Prestasi','align:C; valign:M');
$eks->easyCell('Keterangan','align:C; valign:M');
$eks->printRow(true);
$ekstra = "select * from data_prestasi where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel' order by id asc";
$queryed = $connect->query($ekstra);
$oke = $queryed->num_rows;
if($oke>0){
	$nomor=1;
	$rowed = $queryed->fetch_assoc();
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('1.');
	$eks->easyCell('Kesenian');
	$eks->easyCell($rowed['kesenian'],'align:L; valign:T');
	$eks->printRow();
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('2.');
	$eks->easyCell('Olahraga');
	$eks->easyCell($rowed['olahraga'],'align:L; valign:T');
	$eks->printRow();
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('3.');
	$eks->easyCell('Akademik');
	$eks->easyCell($rowed['akademik'],'align:L; valign:T');
	$eks->printRow();
}else{
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('1.');
	$eks->easyCell('Kesenian');
	$eks->easyCell('');
	$eks->printRow();
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('2.');
	$eks->easyCell('Olahraga');
	$eks->easyCell('');
	$eks->printRow();
	$eks->rowStyle('font-size:9; padding:3');
	$eks->easyCell('3.');
	$eks->easyCell('Akademik');
	$eks->easyCell('');
	$eks->printRow();
};
$eks->endTable(5);

//Saran
$adasaran=$connect->query("select * from saran where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'")->num_rows;
if($adasaran>0){
$sarane=$connect->query("select * from saran where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'")->fetch_assoc();
$saranku=$sarane['saran'];
}else{
	$saranku="";
};
$table7=new easyTable($pdf, '{8,100}', 'align:L');
$table7->rowStyle('font-size:10; font-style:B;');
$table7->easyCell('D.');
$table7->easyCell('Catatan Walikelas');
$table7->printRow();
$table7->endTable();
$srn=new easyTable($pdf, 1, 'border:1');
$srn->rowStyle('font-size:9; min-height:40');
$srn->easyCell($saranku);
$srn->printRow();
$srn->endTable(5);

//Pengkaderan
$table6=new easyTable($pdf, '{8,100}', 'align:L');
$table6->rowStyle('font-size:10; font-style:B;');
$table6->easyCell('E.');
$table6->easyCell('Kegiatan Pengkaderan');
$table6->printRow();
$table6->endTable();

$kad=new easyTable($pdf, '{20, 100, 200}', 'border:1');
$kad->rowStyle('font-size:10; font-style:B; bgcolor:#BEBEBE; min-height:10');
$kad->easyCell('No.','align:C; valign:M');
$kad->easyCell('Nama Kegiatan','align:C; valign:M');
$kad->easyCell('Keterangan','align:C; valign:M');
$kad->printRow();
$kader = "select * from data_kader where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel' order by id asc";
$query_kad = $connect->query($kader);
$cekkad = $query_kad->num_rows;
if($cekkad>0){
	$nomor_kad=1;
	while ($row_kad = $query_kad->fetch_assoc()) {
		$id_materi=$row_kad['id_materi_kader'];
		$neks=$connect->query("select * from materi_kader where id='$id_materi'")->fetch_assoc();
		$kad->rowStyle('font-size:9; padding:3');
		$kad->easyCell($nomor_kad.'.');
		$kad->easyCell($neks['nama_materi']);
		$kad->easyCell($row_kad['keterangan'],'valign:T');
		$kad->printRow();
		$nomor_kad=$nomor_kad+1;
	};
};
if($cekkad==0){
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('1.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('2.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('3.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
}elseif($oke==1){
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('2.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('4.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
}else{
$kad->rowStyle('font-size:9; padding:3');
$kad->easyCell('5.');
$kad->easyCell('');
$kad->easyCell('');
$kad->printRow();
};
$kad->endTable(5);


$pdf->AddPage(); 

$table_kons_h=new easyTable($pdf, '{8,100}', 'align:L');
$table_kons_h->rowStyle('font-size:10; font-style:B;');
$table_kons_h->easyCell('F.');
$table_kons_h->easyCell('Catatan Bimbingan Konseling');
$table_kons_h->printRow();
$table_kons_h->endTable(5);
//------------------------------
//mulai ambil data dari aplikasi konseling

$nis = $siswa['nis'];
$konseling = "select * from catatan where nis = '$nis' AND tapel='$tapel' AND semester='$smt' order by id_catatan asc";
$query_kons = $connect_kons->query($konseling);
$oke_kons = $query_kons->num_rows;

$nomor_kons=1;
$table_kons_d=new easyTable($pdf, 1, 'border:1');
if($oke_kons>0){
	while ($rowkons = $query_kons->fetch_assoc()) {
		
		$table_kons_d->rowStyle('font-size:9; min-height:40');
		$table_kons_d->easyCell($rowkons['catatan']);
		$table_kons_d->printRow();
	}
};

$table_kons_d->endTable(5);
// //Tinggi Berat Badan
// $adatb1=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->num_rows;
// $adatb2=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->num_rows;
// if($adatb1>0){
// $tbb1=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// if($tbb1['tinggi']=='0'){
// 	$tinggi1="";
// }else{
// 	$tinggi1=$tbb1['tinggi']." cm";
// };
// if($tbb1['berat']=='0'){
// 	$berat1="";
// }else{
// 	$berat1=$tbb1['berat']." Kg";
// };
// $keslain=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $pendengaran1=$keslain['pendengaran'];
// $penglihatan1=$keslain['penglihatan'];
// $gigi1=$keslain['gigi'];
// $lainnya1=$keslain['lainnya'];
// }else{
// 	$tinggi1="";
// 	$berat1="";
// 	$pendengaran1="";
// 	$penglihatan1="";
// 	$gigi1="";
// 	$lainnya1="";
// };
// if($adatb2>0){
// $tbb2=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// if($tbb2['tinggi']=='0'){
// 	$tinggi2="";
// }else{
// 	$tinggi2=$tbb2['tinggi']." cm";
// };
// if($tbb2['berat']=='0'){
// 	$berat2="";
// }else{
// 	$berat2=$tbb2['berat']." Kg";
// };
// $keslain2=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $pendengaran2=$keslain2['pendengaran'];
// $penglihatan2=$keslain2['penglihatan'];
// $gigi2=$keslain2['gigi'];
// $lainnya2=$keslain2['lainnya'];
// }else{
// 	$tinggi2="";
// 	$berat2="";
// 	$pendengaran2="";
// 	$penglihatan2="";
// 	$gigi2="";
// 	$lainnya2="";
// };
//$tbb2=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
$prokes=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'")->fetch_assoc();
// $table8=new easyTable($pdf, '{8,100}', 'align:L');
// $table8->rowStyle('font-size:12; font-style:B;');
// $table8->easyCell('E.');
// $table8->easyCell('Tinggi dan Berat Badan');
// $table8->printRow();
// $table8->endTable();
// $tbn=new easyTable($pdf, '{20, 100, 50, 50}', 'border:1');
// $tbn->rowStyle('font-size:12; font-style:B; bgcolor:#BEBEBE; min-height:7');
// $tbn->easyCell('No.','rowspan:2;align:C; valign:M');
// $tbn->easyCell('Aspek yang Dinilai','rowspan:2;align:C; valign:M');
// $tbn->easyCell('Semester','colspan:2; align:C; valign:M');
// $tbn->printRow();

// $tbn->rowStyle('font-size:12; font-style:B; bgcolor:#BEBEBE; min-height:7');
// $tbn->easyCell('1','align:C; valign:M');
// $tbn->easyCell('2','align:C; valign:M');
// $tbn->printRow(true);

// //tinggi badan
// $tbn->rowStyle('font-size:12; min-height:15');
// $tbn->easyCell('1.','align:L; valign:M');
// $tbn->easyCell('Tinggi Badan','align:L; valign:M');
// if($smt==1){
// $tbn->easyCell($prokes['tinggi'],'align:C; valign:M');
// $tbn->easyCell('','align:C; valign:M');
// }else{
// $prokes21=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $prokes22=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $tbn->easyCell($prokes21['tinggi'],'align:C; valign:M');
// $tbn->easyCell($prokes22['tinggi'],'align:C; valign:M');
// };
// $tbn->printRow();

// //berat badan
// $tbn->rowStyle('font-size:12; min-height:15');
// $tbn->easyCell('2.','align:L; valign:M');
// $tbn->easyCell('Berat Badan','align:L; valign:M');
// if($smt==1){
// $tbn->easyCell($prokes['berat'],'align:C; valign:M');
// $tbn->easyCell('','align:C; valign:M');
// }else{
// $prokes21=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $prokes22=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $tbn->easyCell($prokes21['berat'],'align:C; valign:M');
// $tbn->easyCell($prokes22['berat'],'align:C; valign:M');
// };
// $tbn->printRow();

// //pendengaran 
// $tbn->rowStyle('font-size:12; min-height:15');
// $tbn->easyCell('3.','align:L; valign:M');
// $tbn->easyCell('Pendengaran','align:L; valign:M');
// if($smt==1){
// $tbn->easyCell($prokes['pendengaran'],'align:C; valign:M');
// $tbn->easyCell('','align:C; valign:M');
// }else{
// $prokes21=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $prokes22=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $tbn->easyCell($prokes21['pendengaran'],'align:C; valign:M');
// $tbn->easyCell($prokes22['pendengaran'],'align:C; valign:M');
// };
// $tbn->printRow();

// //penglihatan 
// $tbn->rowStyle('font-size:12; min-height:15');
// $tbn->easyCell('4.','align:L; valign:M');
// $tbn->easyCell('Penglihatan','align:L; valign:M');
// if($smt==1){
// $tbn->easyCell($prokes['penglihatan'],'align:C; valign:M');
// $tbn->easyCell('','align:C; valign:M');
// }else{
// $prokes21=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $prokes22=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $tbn->easyCell($prokes21['penglihatan'],'align:C; valign:M');
// $tbn->easyCell($prokes22['penglihatan'],'align:C; valign:M');
// };
// $tbn->printRow();

// //Gigi
// $tbn->rowStyle('font-size:12; min-height:15');
// $tbn->easyCell('5.','align:L; valign:M');
// $tbn->easyCell('Gigi','align:L; valign:M');
// if($smt==1){
// $tbn->easyCell($prokes['gigi'],'align:C; valign:M');
// $tbn->easyCell('','align:C; valign:M');
// }else{
// $prokes21=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='1' and tapel='$tapel'")->fetch_assoc();
// $prokes22=$connect->query("select * from data_kesehatan where peserta_didik_id='$idp' and smt='2' and tapel='$tapel'")->fetch_assoc();
// $tbn->easyCell($prokes21['gigi'],'align:C; valign:M');
// $tbn->easyCell($prokes22['gigi'],'align:C; valign:M');
// };
// $tbn->printRow();
// $tbn->endTable(5);

//absensi
// $pdf->AddPage();
$adaabsen=$connect->query("select * from data_absensi where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'")->num_rows;
if($adaabsen>0){
	$absensi=$connect->query("select * from data_absensi where peserta_didik_id='$idp' and smt='$smt' and tapel='$tapel'")->fetch_assoc();
	$sakit=$absensi['sakit'];
	$ijin=$absensi['ijin'];
	$alfa=$absensi['alfa'];
}else{
	$sakit=' ';
	$ijin=' ';
	$alfa=' ';
};
if($smt==1){
	//Absensi
	$table11=new easyTable($pdf, '{8,100}', 'align:L');
	$table11->rowStyle('font-size:10; font-style:B;');
	$table11->easyCell('F.');
	$table11->easyCell('Ketidakhadiran');
	$table11->printRow();
	$table11->endTable();
	$hadir=new easyTable($pdf, '{50, 10, 20}', 'align:L');
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('Sakit','align:L');
	$hadir->easyCell(':','align:L');
	$hadir->easyCell($sakit.' Hari','align:L');
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('Ijin','align:L');
	$hadir->easyCell(':','align:L');
	$hadir->easyCell($ijin.' Hari','align:L');
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('Tanpa Keterangan','align:L');
	$hadir->easyCell(':','align:L');
	$hadir->easyCell($alfa.' Hari','align:L');
	$hadir->printRow();
	$hadir->endTable(5);
}else{
	//Absensi
	$table11=new easyTable($pdf, '{8,100}', 'align:L');
	$table11->rowStyle('font-size:10; font-style:B;');
	$table11->easyCell('E.');
	$table11->easyCell('Ketidakhadiran');
	$table11->printRow();
	$table11->endTable();
	$hadir=new easyTable($pdf, '{50, 10, 20, 100}', 'split-row:true; align:L; border:1');
	$hadir->easyCell('Sakit','align:L; border:0;');
	$hadir->easyCell(':','align:L; border:0;');
	$hadir->easyCell($sakit.' Hari','align:L; border:0;');
	if($ab==6){
		$hadir->easyCell("Keputusan:\nBerdasarkan Pencapaian seluruh Kompetensi,\npeserta didik dinyatakan:\n\nLulus/Tidak Lulus dari SD ......................................\n\n*) Coret yang tidak perlu.",'rowspan:5; align:L; valign:T');
	}
	else{
		$hadir->easyCell("Keputusan:\nBerdasarkan Pencapaian seluruh Kompetensi,\npeserta didik dinyatakan:\n\nNaik/Tinggal*) Kelas ....... (............)\n\n*) Coret yang tidak perlu.",'rowspan:5; align:L; valign:T');
	};
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('Ijin','align:L; border:0;');
	$hadir->easyCell(':','align:L; border:0;');
	$hadir->easyCell($ijin.' Hari','align:L; border:0;');
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('Tanpa Keterangan','align:L; border:0;');
	$hadir->easyCell(':','align:L; border:0;');
	$hadir->easyCell($alfa.' Hari','align:L; border:0;');
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->printRow();
	$hadir->rowStyle('font-size:9; min-height:7');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->easyCell('','align:L; border:0;');
	$hadir->printRow();
	$hadir->endTable(5);	
};
//TTD
$ttd=new easyTable($pdf, '{10,60,30,80,10}');
$ttd->rowStyle('font-size:9');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('Mengetahui:','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$cektmr=$connect->query("select * from titimangsa where smt='$smt' and tapel='$tapel'")->num_rows;
if($cektmr>0){
	$tmr=$connect->query("select * from titimangsa where smt='$smt' and tapel='$tapel'")->fetch_assoc();
    if($ab===6){
      $ttd->easyCell($tmr['tempat'].', '.TanggalIndo($tmr['tanggal2']),'align:C; border:0;');
    }else{
	  $ttd->easyCell($tmr['tempat'].', '.TanggalIndo($tmr['tanggal']),'align:C; border:0;');
    }
}else{
	$ttd->easyCell("Yogyakarta, ".TanggalIndo(date('Y-m-d')),'align:C; border:0;');
};

$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->rowStyle('font-size:9');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('Orang Tua / Wali,','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('Walikelas,','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$nromb=$connect->query("select * from rombel where id_rombel='$kelas'")->fetch_assoc();
$idwks=$nromb['wali_kelas'];
$wks=$connect->query("select * from ptk where ptk_id='$idwks'")->fetch_assoc();
if($wks['gelar']==''){
	$namawali=strtoupper($wks['nama']);
}else{
	$namawali=strtoupper($wks['nama']).', '.$wks['gelar'];
};
$ttd->rowStyle('font-size:9');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:B;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('<b>'.$namawali.'</b>','align:C; border:B;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->rowStyle('font-size:9');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('','align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->easyCell('NBM. '.$wks['nik'],'align:C; border:0;');
$ttd->easyCell('','align:L; border:0;');
$ttd->printRow();
$ttd->endTable();

if($smt == 2){
	
$ttd1=new easyTable($pdf, '{50,70,50}');
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('Mengetahui:','align:C; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('Direktur,','align:C; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:12');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:12');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:12');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
//Kepala Sekolah
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ks=$connect->query("select * from ptk where jenis_ptk_id='99'")->fetch_assoc();
if($ks['gelar']==' '){
	$namaks=strtoupper($ks['nama']);
}else{
	$namaks=strtoupper($ks['nama']).', '.$ks['gelar'];
};
$ttd1->easyCell("Dr. Mhd. Lailan Arqam, S.Pd., M.Pd.",'align:C; border:B; font-style:B;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->rowStyle('font-size:9');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->easyCell('NBM. 895833','align:C; border:0;');
$ttd1->easyCell('','align:L; border:0;');
$ttd1->printRow();
$ttd1->endTable();
}

// $table3->easyCell("Yogyakarta, ".TanggalIndo(date('Y-m-d'))."\nDirektur");
// $table3->printRow();
// $table3->easyCell('');
// $table3->easyCell("");
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell("");
// $table3->printRow();
// $table3->easyCell('');
// $table3->easyCell("");
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell("");
// $table3->printRow();
// $table3->easyCell('');
// $table3->easyCell("");
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell('');
// $table3->easyCell("<b>Dr. Mhd. Lailan Arqam, S.Pd., M.Pd.</b>\nNBM.895833");
// $table3->printRow();



 //$pdf->Output('D',$namafilenya);
 $pdf->Output();
 //$pdf->Output('F',$namafilenya);
