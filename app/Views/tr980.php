<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Tagihan</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Tagihan</h5>
			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button class="btn btn-white btn-border btn-round mr-1">Kode Form: <?= $idf; ?></button>
				<?php
					if(strpos($akses, "007") !== false) {
						echo "<button class='btn btn-success btn-round mr-1' data-toggle='modal' data-target='#modalgenerate' data-backdrop='static' data-keyboard='false'>Generate Tagihan</button>";
					}
                    if(strpos($akses, "009") !== false) {
						echo "<button class='btn btn-warning btn-round mr-1' data-toggle='modal' data-target='#modaldenda' data-backdrop='static' data-keyboard='false'>Periksa Denda</button>";
					}
                    if(strpos($akses, "010") !== false) {
						echo "<button class='btn btn-primary btn-round mr-1' data-toggle='modal' data-target='#modalfilter' data-backdrop='static' data-keyboard='false'>Filter Tagihan</button>";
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
						<table id="tbl-tagihan" class="display table table-striped table-hover">
							<thead>
								<tr>
                                    <th style="width: 5%">Periode</th>
									<th style="width: 17%">Data</th>
                                    <th style="width: 17%">Meter</th>
                                    <th style="width: 15%">Tarif</th>
                                    <th style="width: 16%">Nominal</th>
                                    <th style="width: 15%">Fee Admin</th>
                                    <th style="width: 15%">Denda</th>
                                    <th style="width: 15%">Total Tagihan</th>
                                    <th style="width: 20%">Status</th>
                                    <th style="width: 10%">Loket</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modalgenerate">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Generate Tagihan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                <div class="form-group col-md-6">
                        <label>Periode</label>
                        <input type="text" class="form-control formt khusus_angka" id="txtperiode" maxlength="6" placeholder="misal: 202501">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
                <button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
                <?php
					if(strpos($akses, "007") !== false) {
						echo '<button type="button" id="btngenerate" class="btn btn-primary waves-effect waves-light" onclick="generate()">Generate</button>';
					}
				?>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" role="dialog" id="modaldenda">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Periksa Denda</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                <div class="form-group col-md-6">
                        <label>Periode</label>
                        <input type="text" class="form-control formt khusus_angka" id="periode" maxlength="6" placeholder="misal: 202501">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
                <button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
                <?php
					if(strpos($akses, "009") !== false) {
						echo '<button type="button" id="btndenda" class="btn btn-primary waves-effect waves-light" onclick="denda()">Periksa Denda</button>';
					}
				?>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" role="dialog" id="modalfilter">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Filter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Periode</label>
                        <input type="text" class="form-control formt khusus_angka" id="tperiode" maxlength="6" placeholder="misal: 202501">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Pelanggan</label>
                        <input type="text" class="form-control formt khusus_abjad" id="txtnama" maxlength="6" placeholder="isikan nama">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
                <button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
                <?php
					if(strpos($akses, "010") !== false) {
						echo '<button type="button" id="btnfilter" class="btn btn-primary waves-effect waves-light" onclick="filterdata()">Filter</button>';
					}
				?>
            </div>
        </div>
    </div>
</div>
<script>
    swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-tagihan').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/datatagihan",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
    reset();
	function reset(){
		$(".formt").val("");
	}
    function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
    function modal_hide(){
        $("#modalgenerate").modal("hide");
        $("#modaldenda").modal("hide");
        $("#modalfilter").modal("hide");
        tabel.ajax.reload(null, false);
    }
    function filterdata(){
		var periode = $("#tperiode").val();
        var nama = $("#txtnama").val();
		$.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filterData",
            method: "POST",
            data: { periodex: periode, namax: nama },
            cache: false,
            timeout: ajaxtimeout,
            success: function(respon){
                swal.close();
                refreshdata();
                modal_hide();
            },
            error: function(){
                swal.close();
                swal({title: 'Gagal', text: 'Respon Gagal dari Server', icon: 'error'});
            }
        });
	}
    function generate() {
        var periode = $("#txtperiode").val();

        if (periode.trim() === "") {
            swal({title: "Peringatan", text: "Periode tidak boleh kosong!", icon: "warning"});
            return;
        }
        swal({
            text: "Proses generate ...",
            icon: iconpreloader,
            button: false,
            closeOnClickOutside: false,
            closeOnEsc: false
        });
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/generate",
            method: "POST",
            data: { periodex: periode },
            cache: false,
            timeout: ajaxtimeout
        })
        .done(function (respon) {
            console.log(respon);
            swal.close();
            try {
                let data = JSON.parse(atob(respon));
                console.log(data);
                if (data.kode === "01") {
                    swal({ title: "Berhasil", text: data.pesan, icon: "success" }).then((Ok) => {
                        if (Ok) {
                            reset();
                            modal_hide();
                        }
                    });
                } else {
                    swal({ title: "Gagal", text: data.pesan, icon: "error" });
                }
            } catch (e) {
                console.error("Error parsing response:", e);
                swal({ title: "Kesalahan", text: "Respon server tidak valid", icon: "error" });
            }
        })
        .fail(function (jqXHR, textStatus) {
            swal.close();
            let errorMsg = "Respon gagal dari server";
            if (textStatus === "timeout") {
                errorMsg = "Waktu koneksi habis, coba lagi!";
            }
            swal({ title: "Gagal", text: errorMsg, icon: "error" });
        });
    }
    function denda() {
        var periode = $("#periode").val();
        if (periode.trim() === "") {
            swal({title: "Peringatan", text: "Periode tidak boleh kosong!", icon: "warning"});
            return;
        }
        swal({
            text: "Proses generate ...",
            icon: iconpreloader,
            button: false,
            closeOnClickOutside: false,
            closeOnEsc: false
        });
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/denda",
            method: "POST",
            data: { periodex: periode },
            cache: false,
            timeout: ajaxtimeout
        })
        .done(function (respon) {
            console.log(respon);
            swal.close();
            try {
                let data = JSON.parse(atob(respon));
                console.log(data);
                if (data.kode === "01") {
                    swal({ title: "Berhasil", text: data.pesan, icon: "success" }).then((Ok) => {
                        if (Ok) {
                            reset();
                            modal_hide();
                        }
                    });
                } else {
                    swal({ title: "Gagal", text: data.pesan, icon: "error" });
                }
            } catch (e) {
                console.error("Error parsing response:", e);
                swal({ title: "Kesalahan", text: "Respon server tidak valid", icon: "error" });
            }
        })
        .fail(function (jqXHR, textStatus) {
            console.log(jqXHR);
            swal.close();
            let errorMsg = "Respon gagal dari server";
            if (textStatus === "timeout") {
                errorMsg = "Waktu koneksi habis, coba lagi!";
            }
            swal({ title: "Gagal", text: errorMsg, icon: "error" });
        });
    }
</script>