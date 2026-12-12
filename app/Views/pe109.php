<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Pendaftar</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Pelanggan Baru</h5>
			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button class="btn btn-white btn-border btn-round mr-1">Kode Form: <?= $idf; ?></button>
				<?php
					// if(strpos($akses, "001") !== false) {
					// 	echo "<button class='btn btn-success btn-round mr-1' data-toggle='modal' data-target='#modaltambah' data-backdrop='static' data-keyboard='false'>Tambah</button>";
					// }
				?>
				<button class="btn btn-danger btn-round" onclick="refreshdata()">Refresh Data</button>
			</div>
		</div>
	</div>
</div>
<div class="page-inner mt--5">
	<div class="row mt--2">
		<div class="col-md-12">
            <div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table id="tbl-pelanggan" class="display table table-striped table-hover">
							<thead>
								<tr>
									<th style="width: 8%;">Aksi</th>
									<th style="width: 10%;">Nama</th>
									<th style="width: 8%;">Jenis Kelamin</th>
									<th style="width: 8%;">NIK</th>
									<th style="width: 8%;">No HP</th>
									<th style="width: 8%;">Alamat</th>
									<th style="width: 8%;">RT</th>
									<th style="width: 8%;">RW</th>
									<th style="width: 8%;">Dusun</th>
									<th style="width: 8%;">Status</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-pelanggan').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/data",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	function verifikasi(el){
		let id = $(el).data("id");
		if(id == ""){
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}
		swal({
			title: 'Hapus Data',
			text: "Anda Akan Memverifikasi Data dan Data Akan di Pindahkan Ke Data Pelanggan ?",
			icon: 'warning',
			buttons:{
				confirm: {text : 'Lanjutkan', className : 'btn btn-success'},
				cancel: {visible: true, text: 'Batalkan', className: 'btn btn-danger'}
			}
		}).then((Hapuss)=>{
			if(Hapuss){
				swal({text:"Menghapus Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
				$.ajax({
					url: "<?= BASEURLKU.ucfirst($idf); ?>/verifikasi",
					method: "POST",
					data: {id: id},
					cache: "false",
					timeout: ajaxtimeout,
					success: function(respon){
						swal.close();
						let data = JSON.parse(atob(respon));
						if(data.kode == "01"){
							swal({title: "Berhasil", text: data.pesan, icon: "success"}).then((Ok) => {
								if(Ok){
									tabel.ajax.reload(null, false);
								}
							})
						}else{
							swal({title: "Gagal", text: data.pesan, icon: "error"});
						}
					},
					error: function(){
						swal.close();
						swal({title: 'Gagal', text: 'Respon Gagal dari Server', icon: 'error'});
					}
				});
			}
		});
		
	}

</script>
