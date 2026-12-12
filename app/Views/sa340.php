<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Sambungan</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Sambungan</h5>
			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button class="btn btn-white btn-border btn-round mr-1">Kode Form: <?= $idf; ?></button>
				<?php
					if(strpos($akses, "001") !== false) {
						echo "<button class='btn btn-success btn-round mr-1' data-toggle='modal' data-target='#modaltambah' data-backdrop='static' data-keyboard='false'>Tambah</button>";
					}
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
						<table id="tbl-sambungan" class="display table table-striped table-hover">
							<thead>
								<tr>
									<th style="width: 8%;">Aksi</th>
									<th style="width: 10%;">Pelanggan</th>
									<th style="width: 8%;">Jenis Tagihan</th>
									<th style="width: 8%;">No Sambungan</th>
									<th style="width: 8%;">Status</th>
									<th style="width: 10%;">Keterangan</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modaltambah">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Tambah Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
			<div class="modal-body">
				<div class="row">
                    <div class="form-group col-6 jedaobyek">
						<label>Pelanggan*</label>
						<select class="form-control formt" id="cbopelanggan">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtpelanggan)){
                                    if(count($dtpelanggan)> 0){
                                        foreach($dtpelanggan as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Jenis Tagihan*</label>
						<select class="form-control formt" id="cbojtagihan">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtjtagihan)){
                                    if(count($dtjtagihan)> 0){
                                        foreach($dtjtagihan as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_jenis_tagihan;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No Sambungan*</label>
						<input type="text" class="form-control formt khusus_abjad" id="txtno" placeholder="Masukkan No Sambungan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Status*</label>
						<select class="form-control formt" id="cbostatus">
							<option value='Y'>Aktif</option>
							<option value='N'>Tidak Aktif</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtketerangan" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
					
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
				<button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
				<?php
					if(strpos($akses, "001") !== false) {
						echo '<button type="button" id="btntambah" class="btn btn-primary waves-effect waves-light" onclick="tambah()">Tambah</button>';
					}
				?>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modalupdate">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Update Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
			<div class="modal-body">
				<div class="row">
					<input type="hidden" id="txtide">
                    <div class="form-group col-6 jedaobyek">
						<label>Pelanggan*</label>
						<select class="form-control forme" id="cbopelanggane">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtpelanggan)){
                                    if(count($dtpelanggan)> 0){
                                        foreach($dtpelanggan as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Jenis Tagihan*</label>
						<select class="form-control forme" id="cbojtagihane">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtjtagihan)){
                                    if(count($dtjtagihan)> 0){
                                        foreach($dtjtagihan as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_jenis_tagihan;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No Sambungan*</label>
						<input type="text" class="form-control forme khusus_abjad" id="txtnoe" placeholder="Masukkan No Sambungan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Status*</label>
						<select class="form-control forme" id="cbostatuse">
							<option value='Y'>Aktif</option>
							<option value='N'>Tidak Aktif</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtketerangane" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
				</div>
			</div>
			<div class="modal-footer">
            <button type="button" id="btnbatale" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
			<?php
				if(strpos($akses, "002") !== false) {
					echo '<button type="button" id="btnupdate" class="btn btn-primary waves-effect waves-light" onclick="update()">Update</button>';
				}
			?>
        </div>
		</div>
	</div>
</div>

<script>
	// $("#mnsambungan").addClass("active");
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-sambungan').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/datasambungan",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	reset();
	function reset(){
		$(".formt").val("");
        $("#cbopelanggan").val("");
        $("#cbojtagihan").val("");
		$("#cbostatus").val("Y").change();
	}
	function tambah(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
		let	id = $("#txtid").val();
        let	pelanggan = $("#cbopelanggan").val();
        let	jtagihan = $("#cbojtagihan").val();
        let	no_sambungan = $("#txtno").val();
        let	status = $("#cbostatus").val();
        let	keterangan	= $("#txtketerangan").val();

        if(id == "" || pelanggan == "" || jtagihan == "" || no_sambungan == "" || status == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }
        swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/tambahSambungan",
            method: "POST",
            data: {idx: id, pelangganx: pelanggan, jtagihanx: jtagihan, no_sambunganx: no_sambungan, statusx: status, keteranganx: keterangan},
            cache: "false",
            timeout: ajaxtimeout,
            success: function(respon){
                swal.close();
                let data = JSON.parse(atob(respon));
                if(data.kode == "01"){
                    swal({title: "Berhasil", text: data.pesan, icon: "success"}).then((Ok) => {
                        if(Ok){
                            tabel.ajax.reload(null, false);
							reset();
							$("#modaltambah").modal("hide");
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
        $("#btnbatal").attr("disabled", false);
		$("#btnreset").attr("disabled", false);
		$("#btntambah").attr("disabled", false);
	}
	function update(){
		$("#btnbatale").attr("disabled", true);
        $("#btnupdate").attr("disabled", true);
		let	id = $("#txtide").val();
        let	pelanggan = $("#cbopelanggane").val();
        let	jtagihan = $("#cbojtagihane").val();
        let	no_sambungan = $("#txtnoe").val();
        let	status = $("#cbostatuse").val();
        let	keterangan	= $("#txtketerangane").val();
        if(id == "" || pelanggan == "" || jtagihan == "" || no_sambungan == "" || status == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/updateSambungan",
            method: "POST",
            data: {idx: id, pelangganx: pelanggan, jtagihanx: jtagihan, no_sambunganx: no_sambungan, statusx: status, keteranganx: keterangan},
            cache: "false",
            timeout: ajaxtimeout,
            success: function(respon){
                swal.close();
                let data = JSON.parse(atob(respon));
                if(data.kode == "01"){
                    swal({title: "Berhasil", text: data.pesan, icon: "success"}).then((Ok) => {
                        if(Ok){
                            tabel.ajax.reload(null, false);
							$("#modalupdate").modal("hide");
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
        $("#btnbatale").attr("disabled", false);
		$("#btnupdate").attr("disabled", false);
	}
	function hapus(el){
		let id = $(el).data("id");
		if(id == ""){
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}
		swal({
			title: 'Hapus Data',
			text: "Anda Yakin Ingin Menghapus Data Ini ?",
			icon: 'warning',
			buttons:{
				confirm: {text : 'Yakin', className : 'btn btn-success'},
				cancel: {visible: true, text: 'Tidak', className: 'btn btn-danger'}
			}
		}).then((Hapuss)=>{
			if(Hapuss){
				swal({text:"Menghapus Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
				$.ajax({
					url: "<?= BASEURLKU.ucfirst($idf); ?>/hapusSambungan",
					method: "POST",
					data: {idx: id},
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
	function filter(el){
		let id = $(el).data("id");
		if(id == ""){
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		$.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filterSambungan",
            method: "POST",
            data: {idx: id},
            cache: "false",
            timeout: ajaxtimeout,
            success: function(respon){
                swal.close();
                let data = JSON.parse(atob(respon));
				console.log(data);
                if(data.kode == "01"){
                    $('#txtide').val(id);
                    $('#cbopelanggane').val(data.pelanggan).change();
                    $('#cbojtagihane').val(data.jtagihan).change();
                    $('#txtnoe').val(data.no_sambungan);
                    $('#cbostatuse').val(data.status).change();
                    $('#txtketerangane').val(data.keterangan);
					$("#modalupdate").modal({backdrop: "static", keyboard: false});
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

</script>
