<?php 
session_start();
date_default_timezone_set('Asia/Jakarta');

include 'config/config.php';
include 'config/db_connect.php';

$nbm = $_GET['nbm'];
$token = $_GET['token'];


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://simuin.muallimin.sch.id/api/cektoken',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('token' => $token),
));

$response = curl_exec($curl);

curl_close($curl);
$cek = json_decode($response);


if($cek->status != "OK"){
    header('Location:https://simuin.muallimin.sch.id/notregister');
}

?>
<?php $data="Masuk";?>
<?php include "layout/head.php"; ?>
</head>
<body class="preload-active">
	<!-- BEGIN Preload -->
	<?php include "layout/loader.php"; ?>
	<!-- END Preload -->
	<!-- BEGIN Page Holder -->
	<div class="holder">
		<!-- BEGIN Page Wrapper -->
		<div class="wrapper ">
			<!-- BEGIN Page Content -->
			<div class="content">
				<div class="container-fluid g-5">
					<div class="row g-0 align-items-center justify-content-center h-100">
						<div class="col-sm-8 col-md-6 col-lg-4 col-xl-3">
							<!-- BEGIN Portlet -->
							<div class="portlet" id="log-in">
								<div class="portlet-body">
									<div class="text-center mt-4 mb-5">
										<!-- BEGIN Avatar -->
										<div class="avatar avatar-lg">
											<span class="avatar-display">
												
			  		<img src="<?=base_url();?>assets/<?=$cfg['image_login'];?>" alt="Avatar image" class="img-fluid img-responsive">
											</span>
										</div>
										<h3> Aplikasi E-Rapor <br>Madrasah Muallimin Muhammadiyah <br>Yogyakarta</h3>
										<!-- END Avatar -->
									</div>
									
                                    <div id="ckc">
									<form class="d-grid gap-3" method="POST" name="form1" action="ssoproses.php" id="login-form" autocomplete="off">
										<input type="hidden" name="nbm" value="<?=$nbm;?>">
										<div class="validation-container">
											<div class="row">
												<div class="col-6">
													<div>
														<label for="password">Tahun Ajaran</label>
														<select id="tapel" name="tapel" class="form-select" required aria-label="select example">
															<?php 
															$tapels = $connect->query("SELECT * FROM tapel");
															//$cfg=$cekconfig->fetch_assoc();
															while($t=$tapels->fetch_assoc()){
															?>
															<option value="<?=$t['nama_tapel']?>" <?php if($t['nama_tapel']==$tapel_aktif){echo "selected";} ?>><?=$t['nama_tapel'];?></option>
															<?php } ?>
														</select>
														
													</div>
												</div>
												<div class="col-6">
													<div>
														<label for="password">Semester</label>
														<select id="smt" name="smt" class="form-select" required aria-label="select example">
															<option value="1" <?php if($smt_aktif==1){echo "selected";} ?>>Semester 1</option>
															<option value="2" <?php if($smt_aktif==2){echo "selected";} ?>>Semester 2</option>
														</select>
														
													</div>
												</div>
											</div>
										</div>
										
										<!-- END Validation Container -->
										
										<!-- BEGIN Flex -->
										<div class="d-flex align-items-center justify-content-between">
											
											<button type="submit"  name="Submit" id="submit" class="btn btn-label-primary btn-lg btn-widest">Lanjutkan</button>
										</div>
										<!-- END Flex -->
									</form>
									<!-- END Form -->
                                    </div>
								</div>
							</div>
							<!-- END Portlet -->
						</div>
					</div>
				</div>
			</div>
			<!-- END Page Content -->
		</div>
		<!-- END Page Wrapper -->
	</div>
	<!-- END Page Holder -->
	<?php include "layout/script.php"; ?>
	
</body>

</html>

