<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load the database configuration file 
require_once '../../config/db_connect.php';
 
// Include XLSX generator library 
require_once 'PhpXlsxGenerator.php'; 
 
$kelas=$_GET['kelas'];
$smt=$_GET['smt'];
$tapel=$_GET['tapel'];

// Excel file name for download 
$fileName = "template_data_absensi_". date('His') . ".xlsx"; 

// FIX: Tambahkan GROUP BY untuk mencegah data dobel
$siswa = "SELECT penempatan.*, siswa.nis, rombel.nama_rombel FROM penempatan
INNER JOIN siswa ON penempatan.peserta_didik_id = siswa.id
INNER JOIN rombel ON rombel.id_rombel = penempatan.rombel
WHERE penempatan.tapel='$tapel' AND penempatan.rombel='$kelas' 
GROUP BY penempatan.peserta_didik_id
ORDER BY penempatan.nama ASC";

$excelData[] = array('ID.', 'NIS', 'NAMA SISWA','KELAS', 'SAKIT', 'IJIN', 'ALPHA'); 

$query = $connect->query($siswa);

if($query->num_rows > 0){ 
    while ($row = $query->fetch_assoc()) { 
        $linedata = array($row['peserta_didik_id'],$row['nis'],$row['nama'],$row['nama_rombel'],0,0,0);
        $excelData[] = $linedata;
    }
}

// Export data to excel and download as xlsx file 
$xlsx = CodexWorld\PhpXlsxGenerator::fromArray( $excelData ); 
$xlsx->downloadAs($fileName); 
 
exit;