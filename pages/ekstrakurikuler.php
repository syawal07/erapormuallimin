<?php $data="Daftar Ekskul";?>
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
							<div class="portlet">
								<div class="portlet-header portlet-header-bordered">
									<h3 class="portlet-title">Daftar Ekskul</h3>
									<div class="portlet-addon">
										<form id="formImport" name="formImport" enctype="multipart/form-data" action="pages/ekstrakurikuler_template.php" method="post">
										<select id="kelas" name="kelas" class="form-select">
                                            
											<option value="0">All</option>
											<?php
											$sql3 = "select * from rombel order by id_rombel asc";
											$query3 = $connect->query($sql3);
											while($nk=$query3->fetch_assoc()){
											?>
															
											<option value="<?=$nk['id_rombel'];?>">Kelas <?=$nk['nama_rombel'];?></option>
											<?php 
											}
											?>
                                        </select>
									</div>
									<input type="hidden" name="tapel" id="tapel" class="form-control" value="<?=$tapel;?>" placeholder="Username">
									<input type="hidden" name="smt" id="smt" class="form-control" value="<?=$smt;?>" placeholder="Username">
								</div>
								<div class="portlet-body">
									
								
									<div class="row mt-4" style="display:none;" id="formimport">
										<div class="col-lg-4">
											<div class="form-group">
												<label>Pilih File Import</lable>
												<input type="file" name="file" id="file" class="form-control">
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<br>
												<a href="#" class="btn btn-success" id="showtemplate">
													<i class="fa fa-file"></i> Template
												</a>
												<!-- <a href="#" class="btn btn-success" onclick="download_template('xlsx')" >
													<i class="fa fa-file"></i> Template
												</a> -->
												<button type="button" class="btn btn-info" onclick="proses_import()">
													<i class="fa fa-download"></i> Proses Impor
												</button>
											</div>
										</div>
									</div>	
								
									<div class="row" id="pilihekstra" style="display:none;">
										<?php
										$sql_ekstra = "select * from ekskul";
											$query_ekstra = $connect->query($sql_ekstra);
											while($eks=$query_ekstra->fetch_assoc()){
												?>
												<div class="col-md-4 mt-2">
													<input type="checkbox" name="ekskul[]" value="<?=$eks['id_ekskul'];?>">&nbsp;&nbsp;<?=$eks['nama_ekskul']?>
												</div>
												<?php
											}
										?>

										<div class="col-md-12">
											<button type="submit" class="btn btn-success" >
												<i class="fa fa-download"></i> Download Template
											</button>&nbsp;

											<button type="button" class="btn btn-danger" id="tutuptemplate">
												<i class="fa fa-times"></i> Tutup
											</button>
										</div>
									</div>
									</form>
									<!-- BEGIN Datatable -->
									<table id="datatable-1" class="table table-bordered table-striped table-hover">
										<thead>
											<tr>
												<th>No</th>
												<th>NISN</th>
												<th>Nama</th>
												<th>Data Kegiatan Ekstrakurikuler</th>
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
				<form id="ekskulForm" method="POST" action="modul/rapor/simpan-ekskul.php" class="form">
				<div class="fetched-data"></div>
				</form>
			</div>
		</div>
	</div>
	<!-- END Modal -->
	<?php include "layout/offcanvas-todo.php"; ?>
	<?php include "layout/script.php"; ?>
	<script>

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
				url: '<?=base_url();?>pages/ekstrakurikuler_import.php', 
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
			"ajax": "modul/rapor/data-ekstrakurikuler.php?kelas="+kelas+"&tapel="+tapel+"&smt="+smt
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
				"ajax": "modul/rapor/data-ekstrakurikuler.php?kelas="+kelas+"&tapel="+tapel+"&smt="+smt
			});

			$('#formimport').show();
		});
		$('#info').on('show.bs.modal', function (e) {
            var rowid = $(e.relatedTarget).data('pdid');
			var rowsmt = $(e.relatedTarget).data('smt');
			var rowtapel = $(e.relatedTarget).data('tapel');
			var rowkelas = $(e.relatedTarget).data('kelas');
			//menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'post',
                url : 'modul/rapor/m_ekskul.php',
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

		$('#showtemplate').on('click', function(){
			$('#pilihekstra').show(300);
		});

		$('#tutuptemplate').on('click', function(){
			$('#pilihekstra').hide();
		});
	});	
	function removeEkskul(id = null) {
		if(id) {
			// click on remove button
			
			Swal.fire({
			  title: 'Yakin dihapus?',
			  text: "Apakah anda yakin menghapus Ekstrakurikuler ini?",
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Ya, Hapus!'
			}).then((result) => {
			  if (result.isConfirmed) {
				$.ajax({
						url: 'modul/rapor/hapus-ekskul.php',
						type: 'post',
						data: {member_id : id},
						dataType: 'json',
						success:function(response) {
							if(response.success == true) {						
								// refresh the table
								var kelas = $('#kelas').val();
								var tapel = $('#tapel').val();
								var smt = $('#smt').val();
								toastr.success(response.messages);
								TabelRombel.ajax.reload(null, false);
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
