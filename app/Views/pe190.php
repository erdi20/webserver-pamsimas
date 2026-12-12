<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Pelanggan</h2>
				<h5 class="text-white op-7 mb-2">Pengelolaan Data Pelanggan</h5>
			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button class="btn btn-white btn-border btn-round mr-1">Kode Form: <?= $idf; ?></button>
				<?php
					if(strpos($akses, "001") !== false) {
						echo "<button class='btn btn-success btn-round mr-1' data-toggle='modal' data-target='#modaltambah' data-backdrop='static' data-keyboard='false'>Tambah Asli Penduduk</button>";
						echo "<button class='btn btn-warning btn-round mr-1' data-toggle='modal' data-target='#modaltambah2' data-backdrop='static' data-keyboard='false'>Tambah Non Penduduk</button>";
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
                <h5 class="modal-title" style="font-size: 20px;">Tambah Data Penduduk Asli</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group col-6 jedaobyek">
						<label>NIK*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtnik" placeholder="Masukkan Nomor NIK" onkeyup="carinik('tambah')" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nama Pelanggan*</label>
						<input type="text" class="form-control formt khusus_abjad" id="txtnama" placeholder="Masukkan Nama Sistem" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tempat Lahir*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txttlahir" placeholder="Masukkan Tempat Lahir" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Lahir*</label>
						<input type="date" class="form-control formt khusus_abjad2" id="txttgllahir" placeholder="Masukkan Tanggal Lahir" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Jenis Kelamin*</label>
						<select class="form-control formt" id="cbojk" readonly>
							<option value='Laki-Laki'>Laki-Laki</option>
							<option value='Perempuan'>Perempuan</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Alamat*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtalamat" placeholder="Masukkan Alamat" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RT*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtrt" placeholder="Masukkan RT" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RW*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtrw" placeholder="Masukkan RW" autocomplete="off" readonly>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Dusun*</label>
						<select class="form-control formt" id="cbodusun" readonly>
							<option value="" disable selected>Pilih Salah Satu</option>
							<?php
                                if (is_array($dtdusun)){
                                    if(count($dtdusun)> 0){
                                        foreach($dtdusun as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_dusun;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No HP*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtnohp" placeholder="Masukkan Nomor HP" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Email*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtemail" placeholder="Masukkan Email" autocomplete="off">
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
						echo '<button type="button" id="btntambah" class="btn btn-primary waves-effect waves-light" onclick="tambah1()">Tambah</button>';
					}
				?>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modaltambah2">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Tambah Data Non Penduduk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group col-6 jedaobyek">
						<label>NIK*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtnik2" placeholder="Masukkan Nomor NIK" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nama Pelanggan*</label>
						<input type="text" class="form-control formt khusus_abjad" id="txtnama2" placeholder="Masukkan Nama Sistem" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tempat Lahir*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txttlahir2" placeholder="Masukkan Tempat Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Lahir*</label>
						<input type="date" class="form-control formt khusus_abjad2" id="txttgllahir2" placeholder="Masukkan Tanggal Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Jenis Kelamin*</label>
						<select class="form-control formt" id="cbojk2">
							<option value='Laki-Laki'>Laki-Laki</option>
							<option value='Perempuan'>Perempuan</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Alamat*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtalamat2" placeholder="Masukkan Alamat" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RT*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtrt2" placeholder="Masukkan RT" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RW*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtrw2" placeholder="Masukkan RW" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Provinsi*</label>
						<select class="form-control formt" id="cboprovinsi2" onchange="getkab('tambah')">
                        <option value="" disable selected>Pilih Salah Satu</option>
							<?php
                                if (is_array($dtprov)){
                                    if(count($dtprov)> 0){
                                        foreach($dtprov as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_provinsi;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Kabupaten*</label>
						<select class="form-control formt" id="cbokabupaten2" onchange="getkec('tambah')">
							<option value="" disable selected>Pilih Salah Satu</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Kecamatan*</label>
						<select class="form-control formt" id="cbokecamatan2" onchange="getdesa('tambah')">
							<option value="" disable selected>Pilih Salah Satu</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Desa*</label>
						<select class="form-control formt" id="cbodesa2" onchange="getdusun('tambah')">
							<option value="" disable selected>Pilih Salah Satu</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Dusun*</label>
						<select class="form-control formt" id="cbodusun2">
							<option value="" disable selected>Pilih Salah Satu</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No HP*</label>
						<input type="text" class="form-control formt khusus_angka" id="txtnohp2" placeholder="Masukkan Nomor HP" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Email*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtemail2" placeholder="Masukkan Email" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Status*</label>
						<select class="form-control formt" id="cbostatus2">
							<option value='Y'>Aktif</option>
							<option value='N'>Tidak Aktif</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control formt khusus_abjad2" id="txtketerangan2" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="btnbatal" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
				<button type="button" id="btnreset" class="btn btn-danger waves-effect waves-light" onclick="reset()">Reset</button>
				<?php
					if(strpos($akses, "001") !== false) {
						echo '<button type="button" id="btntambah" class="btn btn-primary waves-effect waves-light" onclick="tambah2()">Tambah</button>';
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
						<label>NIK*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtnike" placeholder="Masukkan Nomor NIK" onkeyup="carinik('update')" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nama Pelanggan*</label>
						<input type="text" class="form-control forme khusus_abjad" id="txtnamae" placeholder="Masukkan Nama Sistem" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tempat Lahir*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txttlahire" placeholder="Masukkan Tempat Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Lahir*</label>
						<input type="date" class="form-control forme khusus_abjad2" id="txttgllahire" placeholder="Masukkan Tanggal Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Jenis Kelamin*</label>
						<select class="form-control forme" id="cbojke">
							<option value='Laki-Laki'>Laki-Laki</option>
							<option value='Perempuan'>Perempuan</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No HP*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtnohpe" placeholder="Masukkan Nomor HP" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Email*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtemaile" placeholder="Masukkan Email" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Alamat*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtalamate" placeholder="Masukkan Alamat" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RT*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtrte" placeholder="Masukkan RT" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RW*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtrwe" placeholder="Masukkan RW" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Dusun*</label>
						<select class="form-control forme" id="cbodusune">
                        <option value="" disable selected>Pilih Salah Satu</option>
							<?php
                                if (is_array($dtdusun)){
                                    if(count($dtdusun)> 0){
                                        foreach($dtdusun as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_dusun;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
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

<div class="modal fade" role="dialog" id="modalupdate2">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size: 20px;">Update Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
			<div class="modal-body">
				<div class="row">
					<input type="hidden" id="txtide2">
					<div class="form-group col-6 jedaobyek">
						<label>NIK*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtnike2" placeholder="Masukkan Nomor NIK" onkeyup="carinik('update')" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Nama Pelanggan*</label>
						<input type="text" class="form-control forme khusus_abjad" id="txtnamae2" placeholder="Masukkan Nama Sistem" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tempat Lahir*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txttlahire2" placeholder="Masukkan Tempat Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Tanggal Lahir*</label>
						<input type="date" class="form-control forme khusus_abjad2" id="txttgllahire2" placeholder="Masukkan Tanggal Lahir" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Jenis Kelamin*</label>
						<select class="form-control forme" id="cbojke2">
							<option value='Laki-Laki'>Laki-Laki</option>
							<option value='Perempuan'>Perempuan</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>No HP*</label>
						<input type="text" class="form-control forme khusus_angka" id="txtnohpe2" placeholder="Masukkan Nomor HP" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Email*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtemaile2" placeholder="Masukkan Email" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Alamat*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtalamate2" placeholder="Masukkan Alamat" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RT*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtrte2" placeholder="Masukkan RT" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>RW*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtrwe2" placeholder="Masukkan RW" autocomplete="off">
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Provinsi*</label>
						<select class="form-control forme" id="cboprovinsie2" onchange="getkab('update')">
                        <option value="" disable selected>Pilih Salah Satu</option>
                            <?php
                                if (is_array($dtprov)){
                                    if(count($dtprov)> 0){
                                        foreach($dtprov as $k){
                                            $kode = $k->id;
                                            $nama = $k->nama_provinsi;
                                            echo "<option value = '$kode'>$nama</option>";
                                        }
                                    }
                                }
                            ?>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Kabupaten*</label>
						<select class="form-control forme" id="cbokabupatene2" onchange="getkec('update')">
                        	<option value="" disable selected>Pilih Salah Satu</option>                           
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Kecamatan*</label>
						<select class="form-control forme" id="cbokecamatane2" onchange="getdesa('update')">
                        	<option value="" disable selected>Pilih Salah Satu</option>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Desa*</label>
						<select class="form-control forme" id="cbodesae2" onchange="getdusun('update')">
                        	<option value="" disable selected>Pilih Salah Satu</option>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Dusun*</label>
						<select class="form-control forme" id="cbodusune2">
                        	<option value="" disable selected>Pilih Salah Satu</option>
                        </select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Status*</label>
						<select class="form-control forme" id="cbostatuse2">
							<option value='Y'>Aktif</option>
							<option value='N'>Tidak Aktif</option>
						</select>
					</div>
					<div class="form-group col-6 jedaobyek">
						<label>Keterangan*</label>
						<input type="text" class="form-control forme khusus_abjad2" id="txtketerangane2" placeholder="Masukkan Keterangan" autocomplete="off">
					</div>
				</div>
			</div>
			<div class="modal-footer">
            <button type="button" id="btnbatale" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
			<?php
				if(strpos($akses, "002") !== false) {
					echo '<button type="button" id="btnupdate" class="btn btn-primary waves-effect waves-light" onclick="update2()">Update</button>';
				}
			?>
        </div>
		</div>
	</div>
</div>

<script>
	// $("#mnpelanggan").addClass("active");
	swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
	let tabel = $('#tbl-pelanggan').DataTable({
		"ajax": "<?= BASEURLKU.ucfirst($idf); ?>/data",
		"fnDrawCallback": function(oSettings){swal.close();}
	});
	function refreshdata(){
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		tabel.ajax.reload(null, false);
	}
	reset();
	function reset(){
		$(".formt").val("");
        $("#cbojk").val("Laki-Laki").change();
		$("#cbostatus").val("Y").change();
		$("#cbojk2").val("Laki-Laki").change();
		$("#cbostatus2").val("Y").change();
	}

	function getkab(jenis){
        var prop = jenis == "tambah" ? $("#cboprovinsi2").val() : $("#cboprovinsie2").val()
        if(prop == ""){
            if(jenis == "tambah"){
                $("#cbokabupaten2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbodesa2").html(`<option value="">Pilih Salah Satu</option>`);
				$("#cbodusun2").html(`<option value="">Pilih Salah Satu</option>`);
            }else{
                $("#cbokabupatene2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
				$("#cbodusune2").html(`<option value="">Pilih Salah Satu</option>`);
            }
            return;
        }else{
            $.getJSON(`<?= BASEURLKU.ucfirst($idf); ?>/getkab/${prop}`, function(result){
                if(result.length != 0){
                    var dt = "";
                    $.each(result, function(i, kolom){
                        var idp = kolom.id;
                        var nmp = kolom.nama_kabupaten;
                        dt += `<option value="${idp}">${nmp}</option>`;
                    });
                    if(jenis == "tambah"){
                        $("#cbokabupaten2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }else{
                        $("#cbokabupatene2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }
                }else{
                    if(jenis == "tambah"){
                        $("#cbokabupaten2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbodesa2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbodusun2").html(`<option value="">Pilih Salah Satu</option>`);
                    }else{
                        $("#cbokabupatene2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
						$("#cbodusune2").html(`<option value="">Pilih Salah Satu</option>`);
                    }
                }
            })
        }
    }

    function getkec(jenis){
        var kab = jenis == "tambah" ? $("#cbokabupaten2").val() : $("#cbokabupatene2").val();
        if(kab == ""){
            if(jenis == "tambah"){
                $("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>`);
            }else{
                $("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>`);
                $("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>`);
            }
            return;
        }else{
            $.getJSON(`<?= BASEURLKU.ucfirst($idf); ?>/getkec/${kab}`, function(result){
                if(result.length != 0){
                    var dt = "";
                    $.each(result, function(i, kolom){
                        var idp = kolom.id;
                        var nmp = kolom.nama_kecamatan;
                        dt += `<option value="${idp}">${nmp}</option>`;
                    });
                    if(jenis == "tambah"){
                        $("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }else{
                        $("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }
                }else{
                    if(jenis == "tambah"){
                        $("#cbokecamatan2").html(`<option value="">Pilih Salah Satu</option>`);
                        $("#cbodesa2").html(`<option value="">Pilih Salah Satu</option>`);
                    }else{
                        $("#cbokecamatane2").html(`<option value="">Pilih Salah Satu</option>`);
                        $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
                    }
                }
            })
        }
    }

    function getdesa(jenis){
        var kec = jenis == "tambah" ? $("#cbokecamatan2").val() : $("#cbokecamatane2").val();
        if(kec == ""){
            if(jenis == "tambah"){
                $("#cbodesa2").html(`<option value="">Pilih Salah Satu</option>`);
            }else{
                $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
            }
            return;
        }else{
            $.getJSON(`<?= BASEURLKU.ucfirst($idf); ?>/getdesa/${kec}`, function(result){
                if(result.length != 0){
                    var dt = "";
                    $.each(result, function(i, kolom){
                        var idp = kolom.id;
                        var nmp = kolom.nama_desa;
                        dt += `<option value="${idp}">${nmp}</option>`;
                    });
                    if(jenis == "tambah"){
                        $("#cbodesa2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }else{
                        $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    } 
                }else{
                    if(jenis == "tambah"){
                        $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
                    }else{
                        $("#cbodesae2").html(`<option value="">Pilih Salah Satu</option>`);
                    }
                }
            })
        }
    }

	function getdusun(jenis){
        var desa = jenis == "tambah" ? $("#cbodesa2").val() : $("#cbodesae2").val();
        if(desa == ""){
            if(jenis == "tambah"){
                $("#cbodusun2").html(`<option value="">Pilih Salah Satu</option>`);
            }else{
                $("#cbodusune2").html(`<option value="">Pilih Salah Satu</option>`);
            }
            return;
        }else{
            $.getJSON(`<?= BASEURLKU.ucfirst($idf); ?>/getdusun/${desa}`, function(result){
                if(result.length != 0){
                    var dt = "";
                    $.each(result, function(i, kolom){
                        var idp = kolom.id;
                        var nmp = kolom.nama_dusun;
                        dt += `<option value="${idp}">${nmp}</option>`;
                    });
                    if(jenis == "tambah"){
                        $("#cbodusun2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    }else{
                        $("#cbodusune2").html(`<option value="">Pilih Salah Satu</option>${dt}`);
                    } 
                }else{
                    if(jenis == "tambah"){
                        $("#cbodusun2").html(`<option value="">Pilih Salah Satu</option>`);
                    }else{
                        $("#cbodusune2").html(`<option value="">Pilih Salah Satu</option>`);
                    }
                }
            })
        }
    }

	function carinik(a) {
		let nik = (a == "tambah") ? $("#txtnik").val() : $("#txtnike").val();
		if (nik.length == 16) {
			$.ajax({
				url: "<?= BASEURLKU.ucfirst($idf); ?>/carinik",
				method: "POST",
				data: {nikx: nik},
				cache: "false",
				timeout: ajaxtimeout,
				success: function(response){
					console.log(response);
					let data = JSON.parse(atob(response));
					console.log(data);
					if (data.kode == 01) {

						$("#txtnama").val(data.nama);
						$("#txttlahir").val(data.tempat_lahir);
						$("#txttgllahir").val(data.tgl_lahir);
						$("#cbojk").val(data.jk);
						$("#txtrt").val(data.rt);
						$("#txtrw").val(data.rw);
						$("#txtalamat").val(data.alamat)
						$("#cbodusun").val(data.dusun);
						$("#modaltambah").modal({backdrop: "static", keyboard: false});

					}else if(data.kode == 00){
						swal({
							title: 'Gagal',
							text: data.pesan,
							icon: 'error'
						});
						kosong(a);
					}else {
						swal({
							title: 'Gagal',
							text: 'Data Tidak Ditemukan, Periksa Kembali NIK yang Anda Masukkan',
							icon: 'error'
						});
						kosong(a);
					}
				},
				error: function(xhr, status, error) {
					console.log("AJAX Error:", error); // Tambahan debugging
					swal({
						title: 'Error',
						text: 'Terjadi kesalahan dalam pengambilan data',
						icon: 'error'
					});
				}
			});
		} else {
			swal({
				title: 'Peringatan',
				text: 'NIK harus 16 digit',
				icon: 'warning'
			});
			kosong(a);
		}
	}

	function kosong(a) {
		if (a == "tambah") {
			$("#txtnama").val("");
			$("#txttlahir").val("");
			$("#txttgllahir").val("");
			$("#cbojk").val("");
			$("#txtrw").val("");
			$("#txtdusun").val("");
		} else {
			$("#txtnamae").val("");
			$("#txttlahire").val("");
			$("#txttgllahire").val("");
			$("#cbojke").val("");
			$("#txtrwe").val("");
			$("#txtdusune").val("");
		}
	}

	function tambah1(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
		let	id = $("#txtid").val();
        let	nama = $("#txtnama").val();
        let	tempat_lahir = $("#txttlahir").val();
        let	tgl_lahir = $("#txttgllahir").val();
        let	jk = $("#cbojk").val();
        let	nik = $("#txtnik").val();
        let	no_hp =$("#txtnohp").val();
        let	email =$("#txtemail").val();
        let	alamat = $("#txtalamat").val();
        let	rt = $("#txtrt").val();
        let	rw = $("#txtrw").val();
        let	dusun = $("#cbodusun").val();
        let	status = $("#cbostatus").val();
        let	keterangan	= $("#txtketerangan").val();

        if(id == "" || nama == "" || tempat_lahir == "" || tgl_lahir == "" || jk == "" || nik == "" || no_hp == "" || rt == "" || rw == "" || status == "" || dusun == "" ){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }
        swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/tambah1",
            method: "POST",
            data: {idx: id, namax: nama, tempat_lahirx: tempat_lahir, tgl_lahirx: tgl_lahir, jkx: jk, nikx: nik, no_hpx: no_hp, emailx: email, alamatx: alamat, rtx: rt, rwx: rw, dusunx: dusun, statusx: status, keteranganx: keterangan},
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
	function tambah2(){
		$("#btnbatal").attr("disabled", true);
        $("#btnreset").attr("disabled", true);
        $("#btntambah").attr("disabled", true);
		let	id = $("#txtid2").val();
        let	nama = $("#txtnama2").val();
        let	tempat_lahir = $("#txttlahir2").val();
        let	tgl_lahir = $("#txttgllahir2").val();
        let	jk = $("#cbojk2").val();
        let	nik = $("#txtnik2").val();
        let	no_hp =$("#txtnohp2").val();
        let	email =$("#txtemail2").val();
        let	alamat = $("#txtalamat2").val();
        let	rt = $("#txtrt2").val();
        let	rw = $("#txtrw2").val();
        let	status = $("#cbostatus2").val();
        let	keterangan	= $("#txtketerangan2").val();
		let	provinsi = $("#cboprovinsi2").val();
		let	kabupaten = $("#cbokabupaten2").val();
		let	kecamatan = $("#cbokecamatan2").val();
        let	desa = $("#cbodesa2").val();
        let	dusun = $("#cbodusun2").val();

        if(id == "" || nama == "" || tempat_lahir == "" || tgl_lahir == "" || jk == "" || nik == "" || no_hp == "" || rt == "" || rw == "" || status == "" || dusun == "" ){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatal").attr("disabled", false);
            $("#btnreset").attr("disabled", false);
            $("#btntambah").attr("disabled", false);
            return;
        }
        swal({text:"Proses Tambah ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/tambah2",
            method: "POST",
            data: {idx: id, namax: nama, tempat_lahirx: tempat_lahir, tgl_lahirx: tgl_lahir, jkx: jk, nikx: nik, no_hpx: no_hp, emailx: email, alamatx: alamat, rtx: rt, rwx: rw, statusx: status, keteranganx: keterangan, provinsix: provinsi, kabupatenx: kabupaten, kecamatanx: kecamatan, desax: desa, dusunx: dusun},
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
							$("#modaltambah2").modal("hide");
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
        let	nama = $("#txtnamae").val();
        let	tempat_lahir = $("#txttlahire").val();
        let	tgl_lahir = $("#txttgllahire").val();
        let	jk = $("#cbojke").val();
        let	nik = $("#txtnike").val();
        let	no_hp =$("#txtnohpe").val();
        let	email =$("#txtemaile").val();
        let	alamat = $("#txtalamate").val();
        let	rt = $("#txtrte").val();
        let	rw = $("#txtrwe").val();
        let	dusun = $("#cbodusune").val();
        let	status = $("#cbostatuse").val();
        let	keterangan	= $("#txtketerangane").val();
        if(id == "" || nama == "" || tempat_lahir == "" || tgl_lahir == "" || jk == "" || nik == "" || rt == "" || rw == "" || dusun == ""){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/update2",
            method: "POST",
            data: {idx: id, namax: nama, tempat_lahirx: tempat_lahir, tgl_lahirx: tgl_lahir, jkx: jk, nikx: nik, no_hpx: no_hp, emailx: email, alamatx: alamat, rtx: rt, rwx: rw, dusunx: dusun, statusx: status, keteranganx: keterangan},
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
	function update2(){
		$("#btnbatale").attr("disabled", true);
        $("#btnupdate").attr("disabled", true);
		let	id = $("#txtide2").val();
        let	nama = $("#txtnamae2").val();
        let	tempat_lahir = $("#txttlahire2").val();
        let	tgl_lahir = $("#txttgllahire2").val();
        let	jk = $("#cbojke2").val();
        let	nik = $("#txtnike2").val();
        let	no_hp =$("#txtnohpe2").val();
        let	email =$("#txtemaile2").val();
        let	alamat = $("#txtalamate2").val();
        let	rt = $("#txtrte2").val();
        let	rw = $("#txtrwe2").val();
        let	status = $("#cbostatuse2").val();
        let	keterangan	= $("#txtketerangane2").val();
		let	provinsi = $("#cboprovinsie2").val();
		let	kabupaten = $("#cbokabupatene2").val();
		let	kecamatan = $("#cbokecamatane2").val();
        let	desa = $("#cbodesae2").val();
        let	dusun = $("#cbodusune2").val();
        if(id == "" || nama == "" || tempat_lahir == "" || tgl_lahir == "" || jk == "" || nik == "" || rt == "" || rw == "" || status == "" || provinsi == "" || kabupaten == "" || kecamatan == "" || desa == "" || dusun == "" ){
            swal({title: 'Gagal', text: 'Ada Isian yang Masih Kosong !', icon: 'error',});
            $("#btnbatale").attr("disabled", false);
            $("#btnupdate").attr("disabled", false);
            return;
        }
        swal({text:"Proses Update ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
        $.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/update",
            method: "POST",
            data: {idx: id, namax: nama, tempat_lahirx: tempat_lahir, tgl_lahirx: tgl_lahir, jkx: jk, nikx: nik, no_hpx: no_hp, emailx: email, alamatx: alamat, rtx: rt, rwx: rw, statusx: status, keteranganx: keterangan, provinsix: provinsi, kabupatenx: kabupaten, kecamatanx: kecamatan, desax: desa, dusunx: dusun},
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
							$("#modalupdate2").modal("hide");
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
					url: "<?= BASEURLKU.ucfirst($idf); ?>/hapus",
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
	function filter(el){
		let id = $(el).data("id");
		if(id == ""){
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		$.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filter",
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
                    $('#txtnamae').val(data.nama);
                    $('#txttlahire').val(data.tempat_lahir);
                    $('#txttgllahire').val(data.tgl_lahir);
                    $('#cbojke').val(data.jk).change();
                    $('#txtnike').val(data.nik);
                    $('#txtnohpe').val(data.no_hp);
                    $('#txtemaile').val(data.email);
                    $('#txtalamate').val(data.alamat);
                    $('#txtrte').val(data.rt);
                    $('#txtrwe').val(data.rw);
                    $('#cbostatuse').val(data.status).change();
                    $('#txtketerangane').val(data.keterangan);
                    $('#cbodusune').val(data.dusun).change();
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
	function filter2(el){
		let id = $(el).data("id");
		if(id == ""){
			swal({title: "Gagal", text: "ID Sistem Tidak Terdeteksi", icon: "error"});
			return;
		}
		swal({text:"Menampilkan Data ...", icon: iconpreloader, button: false, closeOnClickOutside: false, closeOnEsc: false});
		$.ajax({
            url: "<?= BASEURLKU.ucfirst($idf); ?>/filter2",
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
                    $('#txtide2').val(id);
                    $('#txtnamae2').val(data.nama);
                    $('#txttlahire2').val(data.tempat_lahir);
                    $('#txttgllahire2').val(data.tgl_lahir);
                    $('#cbojke2').val(data.jk).change();
                    $('#txtnike2').val(data.nik);
                    $('#txtnohpe2').val(data.no_hp);
                    $('#txtemaile2').val(data.email);
                    $('#txtalamate2').val(data.alamat);
                    $('#txtrte2').val(data.rt);
                    $('#txtrwe2').val(data.rw);
                    $('#cbostatuse2').val(data.status).change();
                    $('#txtketerangane2').val(data.keterangan);
					$('#cboprovinsie2').val(data.provinsi).change();
                    $('#cbokabupatene2').val(data.kabupaten).change();
					$('#cbokecamatane2').val(data.kecamatan).change();
                    $('#cbodesae2').val(data.desa).change();
                    $('#cbodusune2').val(data.dusun).change();
					$("#modalupdate2").modal({backdrop: "static", keyboard: false});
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
