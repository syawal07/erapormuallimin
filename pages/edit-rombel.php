<?php 
error_reporting(E_ALL);
$data="Edit Rombel";?>
<?php include "layout/head.php"; ?>

<script src="
https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js
"></script>
<link href="
https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css
" rel="stylesheet">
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
					<?php if(empty($tipe)){ 
                        echo 'ID Kosong silahkan kembali.';
                        ?>
					<?php 
					}else{ 
						$ida=$tipe;
						$ceka=$connect->query("select * from rombel where id_rombel='$ida'")->num_rows;
                        
						if($ceka>0){
							$romb=$connect->query("select * from rombel where id_rombel='$ida'")->fetch_assoc();

                            $tapel=$romb['tapel'];
                            $kurikulum=$romb['kurikulum'];
                            $nrombel=$romb['nama_rombel'];
					?>
					<div class="row">
						<div class="col-12">
							<!-- BEGIN Portlet -->
							<div class="portlet">
								<div class="portlet-header portlet-header-bordered">
									<h3 class="portlet-title">Edit Rombel</h3>
									<div class="portlet-addon">
										<a href="../" class="btn btn-danger modal-confirm">Kembali</a>
									</div>
									<input type="hidden" name="tapel" id="tapel" class="form-control" value="<?=$tapel;?>" placeholder="Username">
									<input type="hidden" name="smt" id="smt" class="form-control" value="<?=$smt;?>" placeholder="Username">
								</div>
								<div class="portlet-body">
									
									<form class="row g-3" action="../modul/setting/update-rombel.php" autocomplete="off" method="POST" id="simpanartikel" autocomplete="off">
									<input type="hidden" name="idrombel" id="idrombel" class="form-control" value="<?=$ida;?>" placeholder="Username">	
                                    <div class="col-md-6">
											<label class="form-label" for="example-text-input">Tahun Ajaran</label>
                                            <select class="form-select" id="ptapel" name="ptapel">
                                                <?php 
                                                $sql4 = "select * from tapel order by nama_tapel asc";
                                                $query4 = $connect->query($sql4);
                                                while($nk=$query4->fetch_assoc()){
                                                    if($tapel==$nk['nama_tapel']){
                                                        $stt="selected";
                                                    }else{
                                                        $stt='';
                                                    };
                                                    echo '<option value="'.$nk['nama_tapel'].'" '.$stt.'>'.$nk['nama_tapel'].'</option>';
                                                }	
                                                ?>
                                            </select>
										</div>
										<div class="col-md-6">
											<label class="form-label" for="example-text-input">Semester</label>
                                            <select class="form-select" id="psmt" name="psmt">
                                                <option value="1" <?php if($romb['smt']=='1') echo "selected"; ?>>Semester 1</option>
                                                <option value="2" <?php if($romb['smt']=='2') echo "selected"; ?>>Semester 2</option>
                                            </select>
										</div>
										<div class="col-md-6">
											<label class="form-label" for="example-text-input">Nama Rombel</label>
							                <input type="text" name="rombel" autocomplete=off class="form-control" placeholder="Nama Rombel" value="<?=$nrombel;?>">
										</div>

                                        <div class="col-md-6">
                                            <label class="form-label" for="example-text-input">Kurikulum</label>
                                            <select class="form-select" name="kurikulum">
                                                <?php 
                                                $sql_tapel=$connect->query("select * from kurikulum");
                                                while($tma=$sql_tapel->fetch_assoc()){
                                                    if($kurikulum==$tma['nama_kurikulum']){
                                                        $stt="selected";
                                                    }else{
                                                        $stt='';
                                                    };
                                                ?>
                                                <option value="<?=$tma['nama_kurikulum'];?>" <?=$stt;?>><?=$tma['nama_kurikulum'];?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                         <div class="col-md-6">
                                            <div class="mb-2">
                                                <label class="form-label" for="example-text-input">Wali Kelas</label>
                                                <select class="form-select js-example-basic-multiple js-states" name="walikelas" id="walikelas">
                                                        <option value=" ">Pilih Wali Kelas</option>
                                                        <?php 
                                                        $sql_wk=$connect->query("select * from ptk where status_keaktifan_id=1");
                                                        while($twk=$sql_wk->fetch_assoc()){
                                                        ?>
                                                        <option value="<?=$twk['ptk_id'];?>" <?php if($twk['ptk_id']==$romb['wali_kelas']){echo "selected";} ?>><?=$twk['nama'];?></option>
                                                        <?php } ?>
                                                </select>
                                                </div>
                                        </div>
										<div class="row">
											<div class="col-md-12 text-end mt-3">
												<button type="submit" class="btn btn-primary modal-confirm">Simpan</button>
												<a href="../" class="btn btn-danger modal-confirm">Kembali</a>
											</div>
										</div>
									</form>
								</div>
							</div>
							<!-- END Portlet -->
						</div>
					</div>
					<?php }} ?>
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
					$(document).ready(function(){
						$('#walikelas').select2();
					});
				</script>
	<script>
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
	var isRtl = $("html").attr("dir") === "rtl";
	var direction = isRtl ? "right" : "left";
	$("#tanggal").datepicker({ 
		format: "yyyy-mm-dd",
		autoclose: true,
		orientation: direction, 
		todayHighlight: true 
	});
	
	$("#simpanartikel").unbind('submit').bind('submit', function() {
			var form = $(this);
			var quillHtml = quill.root.innerHTML.trim();
			var tanggal = $('#tanggal').val();
			var judul = $('#judul').val();
			var penulis = $('#penulis').val();
			var slug = $('#slug').val();
			var idartikel = $('#idartikel').val();
			//submi the form to server
			$.ajax({
				url : form.attr('action'),
				type : form.attr('method'),
				data : {content:quillHtml,tanggal:tanggal,judul:judul,penulis:penulis,slug:slug,idartikel:idartikel},
				dataType : 'json',
				beforeSend: function(){	
					$('#simpanartikel').block({ message: '\n<div class="spinner-grow text-success"></div>\n<h1 class="blockui blockui-title">Tunggu sebentar...</h1>\n'});
				},
				success:function(response) {
					$('#simpanartikel').unblock();
					if(response.success == true) {
						toastr.success(response.messages);
						setTimeout(function () {window.open("../","_self");},1000)
						// reset the form
					} else {
						toastr.error(response.messages);
					}  // /else
				} // success  
			}); // ajax subit 				
			return false;
		}); // /submit form for create member
	
	</script>
</body>
</html>
