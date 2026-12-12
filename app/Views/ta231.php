<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Tarif</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Tarif</h5>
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
						<table id="tbl-tarif" class="display table table-striped table-hover">
							<thead>
								<tr>
									<th style="width: 8%;">Aksi</th>
                                    <th style="width: 8%;">Jenis Tagihan</th>
									<th style="width: 8%;">Awal Kubik</th>
                                    <th style="width: 8%;">Akhir Kubik</th>
                                    <th style="width: 8%;">Nominal</th>
                                    <th style="width: 8%;">Tanggal Mulai</th>
                                    <th style="width: 8%;">Tanggal Akhir</th>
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
						<label>Awal Kubik*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtawalkubik" placeholder="Masukkan Awal Kubik" autocomplete="off">
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Akhir Kubik*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtakhirkubik" placeholder="Masukkan Akhir Kubik" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nominal*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtnominal" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Mulai*</label>
						<input type="date" class="form-control formt" id="txttglmulai" placeholder="Masukkan Tanggal Mulai" autocomplete="off">
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Tanggal Akhir*</label>
						<input type="date" class="form-control formt" id="txttglakhir" placeholder="Masukkan Akhir Kubik" autocomplete="off">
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
					<input type="hidden" id="txtide";>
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
						<label>Awal Kubik*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtawalkubike" placeholder="Masukkan Awal Kubik" autocomplete="off">
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Akhir Kubik*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtakhirkubike" placeholder="Masukkan Akhir Kubik" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nominal*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtnominale" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Mulai*</label>
						<input type="date" class="form-control forme" id="txttglmulaie" placeholder="Masukkan Tanggal Mulai" autocomplete="off">
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Tanggal Akhir*</label>
						<input type="date" class="form-control forme" id="txttglakhire" placeholder="Masukkan Akhir Kubik" autocomplete="off">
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
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-tarif').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/datatarif",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	reset();
	function reset(){
		$(".formt").val("");
        $("#cbojtagihan").val("");
	}
	function tambah(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
        let	jtagihan = $("#cbojtagihan").val();
        let awal_kubik = $("#txtawalkubik").val();
        let akhir_kubik = $("#txtakhirkubik").val();
        let	nominal = $("#txtnominal").val();
        let	tgl_mulai = $("#txttglmulai").val();
        let	tgl_akhir = $("#txttglakhir").val();

        if(jtagihan == "" || awal_kubik == "" || akhir_kubik == "" || nominal == "" || tgl_mulai == "" || tgl_akhir == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }
        swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/tambahTarif",
            method: "POST",
            data: {jtagihanx: jtagihan, awal_kubikx: awal_kubik, akhir_kubikx: akhir_kubik, nominalx: nominal, tgl_mulaix: tgl_mulai, tgl_akhirx: tgl_akhir},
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
        let	jtagihan = $("#cbojtagihane").val();
        let awal_kubik = $("#txtawalkubike").val();
        let akhir_kubik = $("#txtakhirkubike").val();
        let	nominal = $("#txtnominale").val();
        let	tgl_mulai = $("#txttglmulaie").val();
        let	tgl_akhir = $("#txttglakhire").val();
        if(id == "" || jtagihan == "" || awal_kubik == "" || akhir_kubik == "" || nominal == "" || tgl_mulai == "" || tgl_akhir == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/updateTarif",
            method: "POST",
            data: {idx: id, jtagihanx: jtagihan, awal_kubikx: awal_kubik, akhir_kubikx: akhir_kubik, nominalx: nominal, tgl_mulaix: tgl_mulai, tgl_akhirx: tgl_akhir},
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
					url: "<?= BASEURLKU.ucfirst($idf); ?>/hapusTarif",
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
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filterTarif",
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
                    $('#cbojtagihane').val(data.jtagihan).change();
                    $('#txtawalkubike').val(data.awal_kubik);
                    $('#txtakhirkubike').val(data.akhir_kubik);
                    $('#txtnominale').val(data.nominal);
                    $('#txttglmulaie').val(data.tgl_mulai);
                    $('#txttglakhire').val(data.tgl_akhir);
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
