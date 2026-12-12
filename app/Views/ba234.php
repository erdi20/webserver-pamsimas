<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Baca Meter</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Baca Meter</h5>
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
						<table id="tbl-bacameter" class="display table table-striped table-hover">
							<thead>
								<tr>
									<th style="width: 8%;">Kelola</th>
									<th style="width: 8%;">ID</th>
                                    <th style="width: 8%;">Sambungan</th>
									<th style="width: 8%;">Angka Meter</th>
									<th style="width: 8%;">Periode</th>
									<th style="width: 8%;">Status</th>
                                    <th style="width: 8%;">Keterangan</th>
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
						<label>ID Sambungan*</label>
						<select class="form-control formt" id="txtsambungan">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtsambungan)){
                                    if(count($dtsambungan)> 0){
                                        foreach($dtsambungan as $k){
                                            $kode = $k->id;
                                            $no_sambungan = $k->no_sambungan;
											$nama = $k->nama;
                                            echo "<option value = '$kode'>$no_sambungan - $nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Angka Meter*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtmeterkubik" placeholder="Masukkan Meter Kubik dari Alat" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtketerangan" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Input Foto (*.jpg)</label>
						<input type="file" class="form-control" id="txtfoto" accept="image/jpeg">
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
						<label>ID Sambungan*</label>
						<select class="form-control forme" id="txtsambungane">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtsambungan)){
                                    if(count($dtsambungan)> 0){
                                        foreach($dtsambungan as $k){
                                            $kode = $k->id;
                                            $no_sambungan = $k->no_sambungan;
											$nama = $k->nama;
                                            echo "<option value = '$kode'>$no_sambungan - $nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
                    <div class="form-group col-6 jedaobyek">
						<label>Angka Meter*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtmeterkubike" placeholder="Masukkan Meter Kubik dari Alat" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Periode*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtperiodee" placeholder="Masukkan Periode" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Status*</label>
						<select class="form-control forme" id="cbostatuse">
							<option value='Y'>Terverifikasi</option>
							<option value='N'>Belum Terverifiksasi</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtketerangane" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Foto</label>
						<img id="previewFoto" alt="Preview Foto" style="display:block; margin-top:10px; max-width:100px; cursor:pointer;" onclick="perbesarFoto(this)">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
				<button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
				<?php
					if(strpos($akses, "002") !== false) {
						echo '<button type="button" id="btntambah" class="btn btn-primary waves-effect waves-light" onclick="update()">Update</button>';
					}
				?>
			</div>
		</div>
	</div>
</div>


<script>
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-bacameter').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/databacameter",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	reset();
	function reset(){
		$(".formt").val("");
        $("#txtsambungan").val("");
		$("#cbostatus").val("Y").change();
	}
	function tambah(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
		let	id_sambungan = $("#txtsambungan").val();
        let	meter_kubik = $("#txtmeterkubik").val();
        let	keterangan	= $("#txtketerangan").val();
		let files = document.getElementById("txtfoto").files;

        if(id_sambungan == "" || meter_kubik == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }

		if(files.length != 0){
			let namafile = files.item(0).name;
			let x = namafile.split(".");
			var jmlx = x.length;
			if(x[jmlx-1] != "jpg" && x[jmlx-1] != "JPG"){
				swal({title: 'Tambah Gagal', text: 'File Harus Ber-ekstensi jpg !', icon: 'error'});
				$("#btnbatal").attr("disabled", false);
                $("#btnreset").attr("disabled", false);
                $("#btnupdate").attr("disabled", false);
				return;
			}
            swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
			var formData = new FormData();
			formData.append("ekstensi", "jpg");
            formData.append("file", files[0]);
			formData.append("id_sambungan", id_sambungan);
			formData.append("meter_kubik", meter_kubik);
			formData.append("keterangan", keterangan);
            var xhttp = new XMLHttpRequest();
            xhttp.open("POST", "<?= BASEURLKU.ucfirst($idf); ?>/tambahbacameter", true);
			xhttp.onreadystatechange = function(){
				swal.close();
                if(this.readyState == 4 && this.status == 200){
                    let respon = this.responseText;
                    let data = JSON.parse(atob(respon));
                    if(data.kode == "01"){
                        swal({title: "Berhasil", text: data.pesan, icon: "success"}).then((Ok) => {
                            if(Ok){
                                $("#modaltambah").modal("hide");
								tabel.ajax.reload(null, false);
								reset();
                                window.location = "";
                            }
                        })
                    }else{swal({title: "Gagal", text: data.pesan, icon: "error"});}
				}else{swal({title: 'Gagal', text: 'Respon Server Gagal', icon: 'error'});}
			}
			xhttp.send(formData);
        }else{
            swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
			$.ajax({
				url: "<?= BASEURLKU.ucfirst($idf); ?>/tambahbacameter2",
				method: "POST",
				data: {id_sambunganx: id_sambungan, meter_kubikx: meter_kubik, keteranganx: keterangan},
				cache: "false",
				timeout: ajaxtimeout,
				success: function(respon){
					swal.close();
					let data = JSON.parse(atob(respon));
					console.log(data);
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
        }
        $("#btnbatal").attr("disabled", false);
		$("#btnreset").attr("disabled", false);
		$("#btntambah").attr("disabled", false);
	}
	function filter(el) {
		let id = $(el).data("id");
		if (id == "") {
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}

		swal({text: "Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		
		$.ajax({
			url: "<?= BASEURLKU . ucfirst($idf); ?>/filterbacameter",
			method: "POST",
			data: {idx: id},
			cache: "false",
			timeout: ajaxtimeout,
			success: function(respon) {
				swal.close();
				let data = JSON.parse(atob(respon));

				if (data.kode == "01") {
					$('#txtide').val(id);
					$('#txtsambungane').val(data.sambungan).change();
					$('#txtmeterkubike').val(data.meter_kubik);
					$('#txtperiodee').val(data.periode);
					$('#cbostatuse').val(data.status).change();
					$('#txtketerangane').val(data.keterangan);

					let gambarSrc = "<?= BASEURLKU . 'writable/uploads/bacameter/'; ?>" + id + ".jpg";
                	$("#previewFoto").attr("src", gambarSrc);

					$("#modalupdate").modal({backdrop: "static", keyboard: false});
				} else {
					swal({title: "Gagal", text: data.pesan, icon: "error"});
				}
			},
			error: function() {
				swal.close();
				swal({title: 'Gagal', text: 'Respon Gagal dari Server', icon: 'error'});
			}
		});
	}
	function update(){
		$("#btnbatale").attr("disabled", true);
        $("#btnupdate").attr("disabled", true);
		let	id = $("#txtide").val();
        let	sambungan = $("#txtsambungane").val();
        let	meter_kubik = $("#txtmeterkubike").val();
        let	periode = $("#txtperiodee").val();
        let	status = $("#cbostatuse").val();
        let	keterangan	= $("#txtketerangane").val();
        if(id == "" || sambungan == "" || meter_kubik == "" || periode == "" || status == "" || keterangan == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/updatebacameter",
            method: "POST",
            data: {idx: id, sambunganx: sambungan, meter_kubikx: meter_kubik, periodex: periode, statusx: status, keteranganx: keterangan},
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
					url: "<?= BASEURLKU.ucfirst($idf); ?>/hapusbacameter",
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
	function perbesarFoto(el) {
    let swalContent = document.createElement("div");
    swalContent.innerHTML = `
        <div style="position: relative; display: inline-block;">
            <button id="closeSwal" 
                style="width: fit-content; background-color: red; text-color: white; border-radius: 10px; border-color: transparent; position: absolute; top: 0; right: 0; z-index: 3;">X</button>
            <img src="${el.src}" style="width: 100%; max-width: 500px; border-radius: 5px;">
        </div>
    `;

    swal({
        content: swalContent,
        buttons: false,
        closeOnClickOutside: false
    });

	document.getElementById("closeSwal").addEventListener("click", function() {
        swal.close();
    });
}

</script>
