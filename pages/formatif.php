<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$data="Penilaian Formatif";?>
<?php include "layout/head.php"; ?>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
</head>

<body class="preload-active aside-active aside-mobile-minimized aside-desktop-maximized">
	<!-- BEGIN Preload -->
	<?php include "layout/loader.php"; ?>
	<!-- END Preload -->
	<!-- BEGIN Page Holder -->
	<div class="holder">
		<!-- BEGIN Aside -->
		<?php include "layout/aside.php";?>
		<!-- END Aside -->
		<!-- BEGIN Page Wrapper -->
		<div class="wrapper ">
			<!-- BEGIN Header -->
			<?php include "layout/header.php";?>
			<!-- END Header -->
			<!-- BEGIN Page Content -->
			<div class="content">
				<div class="container-fluid g-5">
					<div class="row">
						<div class="col-12">
							<!-- BEGIN Portlet -->
							<?php if($kurikulum=='Kurikulum 2013'){ ?>
							<div class="alert alert-outline-secondary">
								<div class="alert-icon">
									<i class="fa fa-wrench"></i>
								</div>
								<div class="alert-content">Khusus Kurikulum Merdeka!!</div>
							</div>
							<?php }else{ ?>
							<div class="portlet">
								<div class="portlet-header portlet-header-bordered">
									<h3 class="portlet-title">Penilaian Formatif</h3>
									<div class="portlet-addon">
									<select id="kelas" name="kelas" class="form-select">
                                        <option value="0">Pilih Rombel</option>
                                        <?php 
                                        // $sql4 = "select * from rombel where tapel='$tapel' and smt='$smt' and pai='$idku' and kurikulum='Kurikulum Merdeka' order by nama_rombel asc";
                                        // if($level != 11){
										// 	$sql4 = "SELECT kurikulum_guru.*, ptk.nama, rombel.nama_rombel FROM `kurikulum_guru` 
										// 	LEFT JOIN ptk ON ptk.id = kurikulum_guru.id_guru
										// 	LEFT JOIN rombel ON rombel.id_rombel = kurikulum_guru.id_rombel
										// 	WHERE kurikulum_guru.id_guru = '$idku'
										// 	GROUP BY rombel.id_rombel
										// 	ORDER BY rombel.id_rombel ASC";
										// } else {
										// 	$sql4 = "SELECT * FROM rombel ORDER BY nama_rombel ASC";
										// }
										$sql4 = "SELECT * FROM rombel ORDER BY id_rombel ASC";
                                        $query4 = $connect->query($sql4);
                                        $ak=0;
                                        while($nk=$query4->fetch_assoc()){
                                            // $ac=substr($nk['nama_rombel'],0,1);
                                            // if($ac==$ak){
                                                
                                            // }else{
                                            // 	$ak=$ac;
                                            // 	echo '<option value="'.$ac.'">Kelas '.$ac.'</option>';
                                            // }

                                            echo '<option value="'.$nk['id_rombel'].'">'.$nk['nama_rombel'].'</option>';
                                        }	
                                        ?>
                                    </select>
                                    </div>
									<input type="hidden" name="tapel" id="tapel" class="form-control" value="<?=$tapel;?>" placeholder="Username">
									<input type="hidden" name="smt" id="smt" class="form-control" value="<?=$smt;?>" placeholder="Username">
								</div>
								<div class="portlet-body">
									<form class="row g-3">
										<div class="col-md-6 mb-2">
											<label for="inputEmail4" class="form-label">Mata Pelajaran</label>
											<select id="mp" name="mp" class="form-select">
												<option value="0">Pilih Mapel</option>
											</select>
										</div>
										<!-- <div class="col-md-6 mb-2">
											<label for="inputEmail4" class="form-label">Materi</label>
											<select id="materi" name="materi" class="form-select">
												<option value="0">Pilih Materi</option>
											</select>
										</div> -->
										
									</form>
									
									<hr>
									<!-- BEGIN Datatable -->
									<div id="nilaiHarian">
											<div class="alert alert-primary">
												<div class="alert-icon">
													<i class="fa fa-archive"></i>
												</div>
												<div class="alert-content">Silahkan Pilih Rombel</div>
											</div>
										</div>
									<!-- END Datatable -->
								</div>
							</div>
							<?php } ?>
							<!-- END Portlet -->
						</div>
					</div>
				</div>
			</div>
			<!-- END Page Content -->
			<!-- BEGIN Footer -->
			<?php include "layout/footer.php";?>
			<!-- END Footer -->
		</div>
		<!-- END Page Wrapper -->
	</div>
	<!-- END Page Holder -->
	<!-- BEGIN Modal -->
	<div class="modal fade" id="info">
		<div class="modal-dialog">
			<div class="modal-content">
				<form class="form-horizontal" action="modul/administrasi/tambah-tujuan.php" autocomplete="off" method="POST" id="buatproyek">
				<div class="fetched-data"></div>
				</form>
			</div>
		</div>
	</div>
	<div class="modal fade" id="edit-info">
		<div class="modal-dialog">
			<div class="modal-content">
				<form class="form-horizontal" action="modul/administrasi/update-tujuan.php" autocomplete="off" method="POST" id="ubahproyek">
				<div class="fetched-data1"></div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modalSuccess">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Info Sistem</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					
				<center>
					<div class="alert alert-success">Import data nilai formatif berhasil</div>
				</center>
				</div>
				<div class="modal-footer">
					<a href="<?=base_url();?>formatif" class="btn btn-success">OK</a>
				</div>
			</div>
			
		</div>
	</div>
	<!-- END Modal -->
	<?php include "layout/offcanvas-todo.php"; ?>
	<?php include "layout/script.php"; ?>
	
	<script>
		function download_template(type, fn, dl){
			// var kelas=$('#kelas').val();
			// var mp=$('#mp').val();
			// var tapel=$('#tapel').val();
			// var smt=$('#smt').val();
			// var materi=$('#materi').val();
			// var tpem=$('#tpem').val();
			// var idguru = '<?=$idku?>';
			// window.location.href="<?=base_url();?>modul/penilaian/import_nilai_template.php?kelas="+kelas+"&mp="+mp+"&smt="+smt+"&lm="+materi+"&tapel="+tapel;

			var elt = document.getElementById('datatable-1');
			var kelas=$('#kelas').val();
			var mp=$('#mp').val();
			var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
			return dl ?
				XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
				XLSX.writeFile(wb, fn || ('TemplateFormatif-'+ kelas+'-'+mp+'.'+ (type || 'xlsx')));
		}


		function proses_import(){
			
			var kelas=$('#kelas').val();
			var mp=$('#mp').val();
			var tapel=$('#tapel').val();
			var smt=$('#smt').val();
			var materi=$('#materi').val();
			var tpem=$('#tpem').val();
			var idguru = '<?=$idku?>';

			if($('#file').val() == ""){
				alert('File tidak boleh kosong');
			} else {
				// e.preventDefault();    
				var formData = new FormData($('#formImport')[0]);
				$.ajax({
					url: '<?=base_url();?>pages/import_formatif.php', 
					type: 'POST',
					dataType : 'JSON',
					data: formData, // The form with the file inputs.
					processData: false,
					contentType: false,
					success : function(res){
						if(res.status == "OK"){
							$('#modalSuccess').modal('show');
							
						} else {
							alert(res.msg);
						}
					}                    // Using FormData, no need to process data.
				});
			}


			// console.log(new FormData($('#formImport')[0]));
		}
	var TabelRombel;
	$(document).ready(function(){
		var kelas=$('#kelas').val();
		var mp=$('#mp').val();
		var tapel=$('#tapel').val();
		var smt=$('#smt').val();
		var materi=$('#materi').val();
		var tpem=$('#tpem').val();
		var idguru = '<?=$idku?>';
		

		
		
		$('#kelas').change(function(){
				//Mengambil value dari option select provinsi kemudian parameternya dikirim menggunakan ajax
			var kelas = $('#kelas').val();
			var tapel = $('#tapel').val();
			var smt = $('#smt').val();
			var mp = $('#mp').val();
			//$("#nilaiHarian").hide();
			$.ajax({
				type : 'GET',
				url : 'modul/administrasi/mp_pengajar.php',
				data :  'kelas='+kelas+'&idguru='+idguru,
				beforeSend: function()
				{	
					$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-spinner fa-pulse fa-fw"></i></div><div class="alert-content">Loading ...</div></div>');
				},
				success: function (data) {
					//jika data berhasil didapatkan, tampilkan ke dalam option select mp
					$("#mp").html(data);
					$("#materi").html('<select class="form-select" id="materi" name="materi"><option value="0">Pilih Materi</option></select>');
					$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-archive"></i></div><div class="alert-content">Silahkan Pilih Mapel</div></div>');
				}
			});
			
		});
		$('#mp').change(function(){
			var kelas=$('#kelas').val();
			var mp=$('#mp').val();
			var tapel=$('#tapel').val();
			var smt=$('#smt').val();
			var materi=$('#materi').val();
			var tpem=$('#tpem').val();
			// $.ajax({
			// 	type : 'GET',
			// 	url : 'modul/materi/materi.php',
			// 	data :  'kelas='+kelas+'&mp='+mp+'&smt='+smt,
			// 	beforeSend: function()
			// 	{	
			// 		$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-spinner fa-pulse fa-fw"></i></div><div class="alert-content">Loading ...</div></div>');
			// 	},
			// 	success: function (data) {
			// 		//jika data berhasil didapatkan, tampilkan ke dalam option select mp
			// 		$("#materi").html(data);
			// 		$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-archive"></i></div><div class="alert-content">Silahkan Pilih Materi</div></div>');
			// 	}
			// });
			// var materi = $('#materi').val();

			$.ajax({
				type : 'GET',
				url : 'modul/penilaian/formatif.php',
				data :  'kelas='+kelas+'&mp='+mp+'&lm='+materi+'&smt='+smt+'&tapel='+tapel,
				beforeSend: function()
				{	
					$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-spinner fa-pulse fa-fw"></i></div><div class="alert-content">Loading ...</div></div>');
				},
				success: function (data) {
					//jika data berhasil didapatkan, tampilkan ke dalam option select mp
					$("#nilaiHarian").html(data);
				}
			});	
			
			
		});
		$('#materi').change(function(){
			var kelas=$('#kelas').val();
			var mp=$('#mp').val();
			var tapel=$('#tapel').val();
			var smt=$('#smt').val();
			var materi=$('#materi').val();
			var tpem=$('#tpem').val();
			$.ajax({
				type : 'GET',
				url : 'modul/penilaian/formatif.php',
				data :  'kelas='+kelas+'&mp='+mp+'&lm='+materi+'&smt='+smt+'&tapel='+tapel,
				beforeSend: function()
				{	
					$("#nilaiHarian").html('<div class="alert alert-primary"><div class="alert-icon"><i class="fa fa-spinner fa-pulse fa-fw"></i></div><div class="alert-content">Loading ...</div></div>');
				},
				success: function (data) {
					//jika data berhasil didapatkan, tampilkan ke dalam option select mp
					$("#nilaiHarian").html(data);
				}
			});			
		});


		
		
		
	});	
		
	
	function highlightEdit(editableObj) {
		$(editableObj).css("background","#FFF0000");
	} 
	function saveFormatif(editableObj,column,id,kelas,smt,tapel,mpid,kd,tema) {
		// no change change made then return false
		if($(editableObj).attr('data-old_value') === editableObj.innerHTML)
		return false;
		// send ajax to update value
		$(editableObj).css("background","#FFF url(loader.gif) no-repeat right");
		$.ajax({
			url: "modul/penilaian/saveFormatif.php",
			cache: false,
			data:'column='+column+'&value='+editableObj.innerHTML+'&id='+id+'&kelas='+kelas+'&smt='+smt+'&tapel='+tapel+'&mp='+mpid+'&tp='+kd+'&lm='+tema,
			success: function(response)  {
				console.log(response);
				// set updated value as old value
				$(editableObj).attr('data-old_value',editableObj.innerHTML);
				$(editableObj).css("background","#FFF url(checkup.png) no-repeat right");	
				
			}          
	   });
	}
		
	</script>
</body>
</html>
