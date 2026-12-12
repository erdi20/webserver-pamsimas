<div class="panel-header bg-primary">
    <div class="page-inner py-5">
        <div class="d-flex align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Data Master Denda</h2>
                <h5 class="text-white op-7 mb-2">Halaman Pengelolaan Master</h5>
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
                        <table id="tbl-master" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Aksi</th>
                                    <th>Jenis Tagihan</th>
                                    <th>Mulai Bulan</th>
                                    <th>Akhir Bulan</th>
                                    <th>Nominal</th>
                                    <th>Tgl Mulai</th>
                                    <th>Tgl Akhir</th>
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
						<select class="form-control" id="cbojtagihan">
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
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Awal Bulan</label>
                        <input type="text" class="form-control formt khusus_angka" id="txtmulaibln">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Akhir Bulan</label>
                        <input type="text" class="form-control formt khusus_angka" id="txtakhirbln">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Nominal</label>
                        <input type="text" class="form-control formt khusus_angka" id="txtnominal">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Tgl Mulai</label>
                        <input type="date" class="form-control formt" id="txttglmulai">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Tgl Akhir</label>
                        <input type="date" class="form-control formt" id="txttglakhir">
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
                <h5 class="modal-title" style="font-size: 20px;">Kelola Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" id="txtide">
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
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Awal Bulan</label>
                        <input type="text" class="form-control forme khusus_angka" id="txtmulaiblne">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Akhir Bulan</label>
                        <input type="text" class="form-control forme khusus_angka" id="txtakhirblne">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Nominal</label>
                        <input type="text" class="form-control forme khusus_angka" id="txtnominale">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Tgl Mulai</label>
                        <input type="date" class="form-control forme" id="txttglmulaie">
                    </div>
                    <div class="form-group col-md-6 jedaobyek">
                        <label>Tgl Akhir</label>
                        <input type="date" class="form-control forme" id="txttglakhire">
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

<script>
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-master').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/dataDenda",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	reset();
	function reset(){
		$(".formt").val("");
	}
	function tambah(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
        let	jtagihan = $("#cbojtagihan").val();
        let	mulai_bulan = $("#txtmulaibln").val();
        let	akhir_bulan = $("#txtakhirbln").val();
        let	nominal = $("#txtnominal").val();
        let	tgl_mulai = $("#txttglmulai").val();
        let	tgl_akhir = $("#txttglakhir").val();
        if(jtagihan == "" || mulai_bulan == "" || akhir_bulan == "" || nominal == "" || tgl_mulai == "" || tgl_akhir == "" ){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }
        swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/addDenda",
            method: "POST",
            data: {jtagihanx: jtagihan, mulai_bulanx: mulai_bulan, sampai_bulanx: akhir_bulan, nominalx: nominal, tgl_mulaix: tgl_mulai, tgl_akhirx: tgl_akhir},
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
        $("#btnbatal").attr("disabled", false);
		$("#btnreset").attr("disabled", false);
		$("#btntambah").attr("disabled", false);
	}

    function update(){
		$("#btnbatale").attr("disabled", true);
        $("#btnupdate").attr("disabled", true);
		let	id = $("#txtide").val();
        let	jtagihan = $("#cbojtagihane").val();
        let	mulai_bulan = $("#txtmulaiblne").val();
        let	sampai_bulan = $("#txtakhirblne").val();
        let	nominal = $("#txtnominale").val();
        let	tgl_mulai = $("#txttglmulaie").val();
        let	tgl_akhir = $("#txttglakhire").val();
        if(id == "" || jtagihan == "" || mulai_bulan == "" || sampai_bulan == "" || nominal == "" || tgl_mulai == "" || tgl_akhir == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/updateDenda",
            method: "POST",
            data: {idx: id, jtagihanx: jtagihan, mulai_bulanx: mulai_bulan, sampai_bulanx: sampai_bulan, nominalx: nominal, tgl_mulaix: tgl_mulai, tgl_akhirx: tgl_akhir},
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
			swal({title: "Gagal", text: "ID Denda Tidak Terdeteksi", icon: "error"});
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
					url: "<?= BASEURLKU.ucfirst($idf); ?>/hapusDenda",
					method: "POST",
					data: {idx: id},
					cache: "false",
					timeout: ajaxtimeout,
					success: function(respon){
                        console.log(respon);
						swal.close();
						let data = JSON.parse(atob(respon));
                        console.log(data);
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
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filterDenda",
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
                    $('#txtmulaiblne').val(data.mulai_bulan);
                    $('#txtakhirblne').val(data.sampai_bulan);
                    $('#txtnominale').val(data.nominal);
                    $("#txttglmulaie").val(data.tgl_mulai);
                    $("#txttglakhire").val(data.tgl_akhir);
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