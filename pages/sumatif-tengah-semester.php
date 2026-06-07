<?php $data="Sumatif Tengah Semester";?>
<?php include "layout/head.php"; ?>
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
				<form id="formImport" name="formImport" enctype="multipart/form-data">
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
							<div class="portlet" id="status">
								<div class="portlet-header portlet-header-bordered">
									<h3 class="portlet-title">Sumatif Tengah Semester</h3>
									<div class="portlet-addon">
									<select id="kelas" name="kelas" class="form-select">
                                        <option value="0">Pilih Rombel</option>
                                        <?php 
                                        // $sql4 = "select * from rombel where tapel='$tapel' and smt='$smt' and pai='$idku' and kurikulum='Kurikulum Merdeka' order by nama_rombel asc";
                                        if($level != 11){
											$sql4 = "SELECT kurikulum_guru.*, ptk.nama, rombel.nama_rombel FROM `kurikulum_guru` 
											LEFT JOIN ptk ON ptk.id = kurikulum_guru.id_guru
											LEFT JOIN rombel ON rombel.id_rombel = kurikulum_guru.id_rombel
											WHERE kurikulum_guru.id_guru = '$idku'											
											GROUP BY rombel.id_rombel
											ORDER BY rombel.id_rombel ASC";
										} else {
											$sql4 = "SELECT * FROM rombel ORDER BY nama_rombel ASC";
										}

										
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
									<div class="row">
										<div class="col-lg-4 col-sm-6">
											<select id="mp" name="mp" class="form-select">
												<option value="0">Pilih Mapel</option>
											</select>
										</div>
										<div class="col-lg-8 col-sm-6">
											
										</div>
									</div>

									

									<div class="row mt-4">
										<div class="col-lg-4">
											<div class="form-group">
												<label>Pilih File Import</lable>
												<input type="file" name="file" id="file" class="form-control">
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<br>
												<a href="#" class="btn btn-success" onclick="download_template('xlsx')" >
													<i class="fa fa-file"></i> Template
												</a>
												<button type="button" class="btn btn-info" onclick="proses_import()">
													<i class="fa fa-download"></i> Proses Impor
												</button>
											</div>
										</div>
									</div>	
									</form>
									<hr>
									<!-- BEGIN Datatable -->
									<table id="datatable-1" class="table table-bordered table-striped table-hover">
										<thead>
											<tr>
												<th>No.</th>
												<th>ID.Siswa</th>
												<th>NISN</th>
												<th>Nama</th>
												<th>Nilai</th>
											</tr>
										</thead>
									</table>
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
					<div class="alert alert-success">Import data nilai sumatis tengah semester berhasil</div>
				</center>
				</div>
				<div class="modal-footer">
					<a href="<?=base_url();?>sumatif-tengah-semester" class="btn btn-success">OK</a>
				</div>
			</div>
			
		</div>
	</div>

	<!-- END Modal -->
	<?php include "layout/offcanvas-todo.php"; ?>
	<?php include "layout/script.php"; ?>
	<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	<script>
	var TabelRombel;

	function download_template(type, fn, dl){			

		var elt = document.getElementById('datatable-1');
		var kelas=$('#kelas').val();
		var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
		return dl ?
			XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
			XLSX.writeFile(wb, fn || ('TemplateSumatifTengahSemester.'+ (type || 'xlsx')));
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
					url: '<?=base_url();?>pages/import_sumatif_tengah_smt.php', 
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
	
	$(document).ready(function(){
		var kelas=$('#kelas').val();
		var mp=$('#mp').val();
		var tapel=$('#tapel').val();
		var smt=$('#smt').val();
		TabelRombel = $("#datatable-1").DataTable({ 
			"destroy":true,
			"searching": true,
			"paging":true,
			"responsive":true,
			"ajax": "modul/penilaian/nilai-sts.php?kelas=0&smt="+smt+"&mp="+mp+"&tapel="+tapel
		});
		$('#caridata').on( 'keyup', function () {
			TabelRombel.search( this.value ).draw();
		} );
		$('#kelas').change(function(){
				//Mengambil value dari option select provinsi kemudian parameternya dikirim menggunakan ajax
			var kelas = $('#kelas').val();
			var tapel = $('#tapel').val();
			var smt = $('#smt').val();
			var mp = $('#mp').val();
			var idku = '<?=$idku;?>';
			//$("#nilaiHarian").hide();
			$.ajax({
				type : 'GET',
				url : 'modul/administrasi/mp_pengajar.php',
				data :  'kelas='+kelas+'&idguru='+idku,
				beforeSend: function()
				{	
					$('#status').block({ message: '\n<div class="spinner-grow text-success"></div>\n<h1 class="blockui blockui-title">Tunggu sebentar...</h1>\n'});
				},
				success: function (data) {
					//jika data berhasil didapatkan, tampilkan ke dalam option select mp
					$("#mp").html(data);
					$('#status').unblock();
				}
			});
			TabelRombel = $("#datatable-1").DataTable({ 
				"destroy":true,
				"searching": true,
				"paging":true,
				"responsive":true,
				"ajax": "modul/penilaian/nilai-sts.php?kelas=0&smt="+smt+"&mp="+mp+"&tapel="+tapel
			});
		});
		$('#mp').change(function(){
			var kelas=$('#kelas').val();
			var mp=$('#mp').val();
			var tapel=$('#tapel').val();
			var smt=$('#smt').val();
			$.ajax({
				type : 'GET',
				url : 'modul/materi/materi.php',
				data :  'kelas='+kelas+'&mp='+mp+'&smt='+smt,
				beforeSend: function()
				{	
					$('#status').block({ message: '\n<div class="spinner-grow text-success"></div>\n<h1 class="blockui blockui-title">Tunggu sebentar...</h1>\n'});
				},
				success: function (data) {
					//jika data berhasil didapatkan, tampilkan ke dalam option select mp
					$("#materi").html(data);
					$('#status').unblock();
				}
			});
			TabelRombel = $("#datatable-1").DataTable({ 
				"destroy":true,
				"searching": true,
				"paging":true,
				"responsive":true,
				"ajax": "modul/penilaian/nilai-sts.php?kelas="+kelas+"&smt="+smt+"&mp="+mp+"&tapel="+tapel
			});
			
		});
	});	
		
	
	function highlightEdit(editableObj) {
		$(editableObj).css("background","#FFF0000");
	} 
	function saveTengahSumatif(editableObj,column,id,kelas,smt,tapel,mpid) {
		// no change change made then return false
		if($(editableObj).attr('data-old_value') === editableObj.innerHTML)
		return false;
		// send ajax to update value
		$(editableObj).css("background","#FFF url(loader.gif) no-repeat right");
		$.ajax({
			url: "modul/penilaian/saveTengahSumatif.php",
			cache: false,
			data:'column='+column+'&value='+editableObj.innerHTML+'&id='+id+'&kelas='+kelas+'&smt='+smt+'&tapel='+tapel+'&mp='+mpid,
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
