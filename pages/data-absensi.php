<?php $data="Data Absensi";?>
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
				<div class="container-fluid g-5">
					<div class="row">
						<div class="col-12">
							<!-- BEGIN Portlet -->
							<form id="formImport" name="formImport" enctype="multipart/form-data">
							<div class="portlet">
								<div class="portlet-header portlet-header-bordered">
									<h3 class="portlet-title">Data Absensi</h3>
									<div class="portlet-addon">
										<select id="kelas" name="kelas" class="form-select">
											<option value="0">Pilih Rombel</option>
											<?php 
											// if($level == 11):

											// 	$sql4 = "select * from rombel order by id_rombel asc";

											// else:

											// 	$sql4 = "SELECT kurikulum_guru.*, ptk.nama, rombel.nama_rombel FROM `kurikulum_guru` 
											// 	LEFT JOIN ptk ON ptk.id = kurikulum_guru.id_guru
											// 	LEFT JOIN rombel ON rombel.id_rombel = kurikulum_guru.id_rombel
											// 	WHERE kurikulum_guru.id_guru = '$idku'										
											// 		GROUP BY rombel.id_rombel
											// 		ORDER BY rombel.id_rombel ASC";

											// endif;
											$sql4 = "select * from rombel order by id_rombel asc";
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

									<div class="row mt-4" id="formimport" style="display:none;">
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
												<th>No</th>
												<th>NISN</th>
												<th>Nama</th>
												<th>Sakit</th>
												<th>Ijin</th>
												<th>Alfa</th>
											</tr>
										</thead>
									</table>
									<!-- END Datatable -->
								</div>
							</div>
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
				<form id="ekskulForm" method="POST" action="modul/rapor/simpan-data-absensi.php" class="form">
				<div class="fetched-data"></div>
				</form>
			</div>
		</div>
	</div>
	<!-- END Modal -->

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
					<div class="alert alert-success">Import data absensi siswa berhasil</div>
				</center>
				</div>
				<div class="modal-footer">
					<a href="<?=base_url();?>data-absensi" class="btn btn-success">OK</a>
				</div>
			</div>
			
		</div>
	</div>
	<?php include "layout/offcanvas-todo.php"; ?>
	<?php include "layout/script.php"; ?>
	<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	<script>
	var TabelRombel;

	function download_template(type, fn, dl){			

		// var elt = document.getElementById('datatable-1');
		// var kelas=$('#kelas').val();
		// var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
		// return dl ?
		// 	XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
		// 	XLSX.writeFile(wb, fn || ('TemplateSumatifTengahSemester.'+ (type || 'xlsx')));
		
		
		var kelas=$('#kelas').val();
		var mp=$('#mp').val();
		var tapel=$('#tapel').val();
		var smt=$('#smt').val();

		
		window.location.href="<?=base_url();?>modul/rapor/template_data_absensi.php?kelas="+kelas+'&tapel='+tapel+'&smt='+smt;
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
					url: '<?=base_url();?>pages/import_data_absensi.php', 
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
		toastr.options = {
			"closeButton": false,
			"debug": true,
			"newestOnTop": true,
			"progressBar": false,
			"positionClass": "toast-top-full-width",
			"preventDuplicates": true,
			"onclick": null,
			"showDuration": 300,
			"hideDuration": 1000,
			"timeOut": 2000,
			"extendedTimeOut": 500,
			"showEasing": "swing",
			"hideEasing": "swing",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		};
		var kelas = $('#kelas').val();
		var tapel = $('#tapel').val();
		var smt = $('#smt').val();
		TabelRombel = $("#datatable-1").DataTable({ 
			"destroy":true,
			"searching": true,
			"paging":true,
			"responsive":true,
			"ajax": "modul/rapor/data-absensi.php?kelas="+kelas+"&tapel="+tapel+"&smt="+smt
		});
		$('#caridata').on( 'keyup', function () {
			TabelRombel.search( this.value ).draw();
		} );


		$('#kelas').change(function(){
				//Mengambil value dari option select provinsi kemudian parameternya dikirim menggunakan ajax
			var kelas = $('#kelas').val();
			var tapel = $('#tapel').val();
			var smt = $('#smt').val();
			TabelRombel = $("#datatable-1").DataTable({ 
				"destroy":true,
				"searching": true,
				"paging":true,
				"responsive":true,
				"ajax": "modul/rapor/data-absensi.php?kelas="+kelas+"&tapel="+tapel+"&smt="+smt
			});

			if(kelas != "0"){
				$('#formimport').show();
			} else {
				$('#formimport').hide();
			}
		});


		$('#info').on('show.bs.modal', function (e) {
            var rowid = $(e.relatedTarget).data('pdid');
			var rowsmt = $(e.relatedTarget).data('smt');
			var rowtapel = $(e.relatedTarget).data('tapel');
			var rowkelas = $(e.relatedTarget).data('kelas');
			//menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'post',
                url : 'modul/rapor/m_absensi.php',
				data :  'rowid='+ rowid +'&smt='+rowsmt+'&tapel='+rowtapel+'&kelas='+rowkelas,
				beforeSend: function()
						{	
							$('#status').block({ message: '\n<div class="spinner-grow text-success"></div>\n<h1 class="blockui blockui-title">Tunggu sebentar...</h1>\n'});
						},
                success : function(data){
                $('.fetched-data').html(data);//menampilkan data ke dalam modal
				$('#status').unblock();
                }
            });
         });
		 $("#ekskulForm").unbind('submit').bind('submit', function() {
			var form = $(this);

			$.ajax({
				url: form.attr('action'),
				type: form.attr('method'),
				data: form.serialize(),
				dataType: 'json',
				beforeSend: function()
				{	
					$('#status').block({ message: '\n<div class="spinner-grow text-success"></div>\n<h1 class="blockui blockui-title">Tunggu sebentar...</h1>\n'});
				},
				success:function(response) {
					$('#status').unblock();
					if(response.success == true) {
						toastr.success(response.messages);
						TabelRombel.ajax.reload(null, false);
						$("#info").modal('hide');
					} else {
						toastr.error(response.messages);
					}
				} // /success
			}); // /ajax
			return false;
		});
	});	
	function removeDataAbsensi(id = null) {
		if(id) {
			// click on remove button
			
			Swal.fire({
			  title: 'Yakin dihapus?',
			  text: "Apakah anda yakin menghapus Data Absensi ini?",
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Ya, Hapus!'
			}).then((result) => {
			  if (result.isConfirmed) {
				$.ajax({
						url: 'modul/rapor/hapus-data-absensi.php',
						type: 'post',
						data: {member_id : id},
						dataType: 'json',
						success:function(response) {
							if(response.success == true) {						
								// refresh the table
								var kelas = $('#kelas').val();
								var tapel = $('#tapel').val();
								var smt = $('#smt').val();
								TabelRombel.ajax.reload(null, false);
								toastr.success(response.messages);
							} else {
								Swal.fire("Kesalahan",response.messages,"error");
							}
						}
					});
			  }
			})
			
		} else {
			Swal.fire("Kesalahan","Error Sistem","error");
		}
	}
	</script>
</body>
</html>
