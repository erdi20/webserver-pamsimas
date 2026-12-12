<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Pembayaran</h2>
				<h5 class="text-white op-7 mb-2">Pembayaran Tagihan DiTempat</h5>
			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button class="btn btn-white btn-border btn-round mr-1">Kode Form: <?= $idf; ?></button>
				<!-- <button class="btn btn-danger btn-round" onclick="refreshdata()">Refresh Data</button> -->
			</div>
		</div>
	</div>
</div>
<div class="page-inner mt--5">
	<div class="row mt--2">
		<div class="col-md-6">
            <div class="card">
				<div class="card-body">
                    <div class="form-group col-12 jedaobyek">
                        <label>Nama Pelanggan</label>
                        <select class="form-control formt select2" id="txtnama" onchange="filterdata()">
                            <option value="" disabled selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtpelanggan)){
                                    if(count($dtpelanggan) > 0){
                                        foreach($dtpelanggan as $k){
                                            $kode = $k->id;
                                            $sambungan = $k->no_sambungan;
                                            $nama = $k->nama;
                                            echo "<option value='$kode'>$nama | $sambungan</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
                    </div>
				</div>
			</div>
		</div>
        <div class="col-md-6">
            <div class="card" id="cardHasil" style="display: none;">
                <div class="card-body">
                    <h5 class="text-center mb-4">Detail Tagihan</h5>
                    <table class="table table-borderless">
                        <input type="hidden" id="txtid">
                        <tr>
                            <th class="text-start" width="40%">No. Sambungan</th>
                            <td id="txtsambungan">-</td>
                        </tr>
                        <tr>
                            <th class="text-start">Periode</th>
                            <td id="txtperiode">-</td>
                        </tr>
                        <tr>
                            <th class="text-start">Jenis Tagihan</th>
                            <td id="txttagihan">-</td>
                        </tr>
                        <tr>
                            <th class="text-start">Total Tagihan</th>
                            <td id="txtnominal">-</td>
                        </tr>
                    </table>
                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-success" onclick="bayar()">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
	</div>
</div>


<script>
function reset(){
    $(".formt").val("").trigger('change');
    $("#txtnama").val("").trigger('change');
    $('#cardHasil').hide();
    $("#txtnama").val("").change();
}

function filterdata(){
    var nama = $("#txtnama").val();
    if(nama == ""){
        swal({title: 'Gagal', text: 'Nama belum dipilih', icon: 'error'});
        return;
    }
    $.ajax({
        url: "<?= BASEURLKU.ucfirst($idf); ?>/filterData",
        method: "POST",
        data: { namax: nama },
        cache: false,
        timeout: ajaxtimeout,
        success: function(respon){
            let data = JSON.parse(atob(respon));
            if(data.kode == "01"){
                $('#txtid').text(data.id);
                $('#txtsambungan').text(data.sambungan);
                $('#txtperiode').text(data.periode);
                $('#txttagihan').text(data.jenis_tagihan);
                $('#txtnominal').text(data.total_nominal);
                $('#cardHasil').show();
            } else {
                $('#cardHasil').hide();
                swal({title: "Gagal", text: data.pesan, icon: "error"});
            }
        },
        error: function(){
            swal({title: 'Gagal', text: 'Respon Gagal dari Server', icon: 'error'});
        }
    });
}

function bayar(){
    let id = $('#txtid').text();
    if(id == ""){
        swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
        return;
    }
    swal({
        title: 'Konfirmasi',
        text: 'Yakin ingin melakukan pembayaran?',
        icon: 'warning',
        buttons: true,
        dangerMode: true,
    }).then((Hapuss)=>{
        if(Hapuss){
            swal({text:"Merubah Status ...", icon: iconpreloader, button: false});
            $.ajax({
                url: "<?= BASEURLKU.ucfirst($idf); ?>/bayar",
                method: "POST",
                data: {id: id},
                cache: "false",
                timeout: ajaxtimeout,
                success: function(respon){
                    console.log(respon);
                    let data = JSON.parse(atob(respon));
                    if(data.kode == "01"){
                        swal({title: "Berhasil", text: data.pesan, icon: "success"}).then((Ok) => {
                            if(Ok){
                                if (data.url_cetak) {
                                    window.open(data.url_cetak, "_blank");
                                }
                                reset();
                            }
                        })
                    }else if(data.kode == "02"){
                        swal({title: "Gagal", text: data.pesan, icon: "error"});
                    } else if(data.kode == "03"){
                        swal({title: "Gagal", text: data.pesan, icon: "error"}).then((Ok) => {
                            if(Ok){
                                reset();
                            }
                        })
                    }
                },
                error: function(){
                    swal({title: 'Gagal', text: 'Respon Gagal dari Server', icon: 'error'});
                }
            });
        }
    });
}
</script>