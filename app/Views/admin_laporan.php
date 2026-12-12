<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h4 class="page-title">Monitoring Laporan</h4>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                
                <!-- HEADER FILTER BULAN DAN TAHUN -->
                <div class="card-header bg-white pb-0">
                    <form method="GET" action="<?= base_url('Admin_laporan') ?>" class="form-inline d-flex align-items-center mb-3">
                        <label class="mr-2 font-weight-bold text-muted">Filter Data:</label>
                        <select name="filter_bulan" class="form-control form-control-sm mr-2" style="min-width: 120px;">
                            <?php
                            $nama_bulan = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                            foreach ($nama_bulan as $angka => $huruf):
                                $selected = ($angka == $filter_bulan) ? 'selected' : '';
                                ?>
                                <option value="<?= $angka ?>" <?= $selected ?>><?= $huruf ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="filter_tahun" class="form-control form-control-sm mr-2" style="min-width: 100px;">
                            <?php
                            $tahun_sekarang = date('Y');
                            for ($t = $tahun_sekarang - 2; $t <= $tahun_sekarang; $t++):
                                $selected = ($t == $filter_tahun) ? 'selected' : '';
                                ?>
                                <option value="<?= $t ?>" <?= $selected ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Terapkan</button>
                    </form>
                </div>
                <!-- END HEADER FILTER -->

                <div class="card-body">
                    
                    <?php if (session()->getFlashdata('pesan')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('pesan') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('pesan_error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('pesan_error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        </div>
                    <?php endif; ?>

                    <!-- PETUNJUK SINGKAT PROGRES -->
                    <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between py-2 px-3 mb-3">
                        <span class="font-weight-bold text-dark small"><i class="fas fa-info-circle text-primary mr-1"></i> Petunjuk Tahapan Progres:</span>
                        <div class="small text-muted">
                            <span class="badge badge-info mr-1">0%</span> Kondisi Awal &nbsp;&rarr;&nbsp;
                            <span class="badge badge-warning mx-1">50%</span> Proses Perbaikan &nbsp;&rarr;&nbsp;
                            <span class="badge badge-success ml-1">100%</span> Selesai Dikerjakan
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-laporan" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Kategori</th>
                                    <th>Foto Awal</th>
                                    <th style="min-width: 175px;">Status & Progres</th>
                                    <th>Petugas</th>
                                    <th style="min-width: 145px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dtlaporan)): ?>
                                    <tr><td colspan="7" class="text-center font-italic text-muted">Tidak ada data laporan pada periode ini.</td></tr>
                                <?php endif; ?>
                                
                                <?php foreach ($dtlaporan as $row): ?>
                                <?php
                                    $nama_pelanggan = $row->nama_member ?: ($row->nama_guest ?: 'Tanpa Nama');

                                    // Hitung tahap progres berdasarkan foto_perbaikan (0%, 50%, 100%)
                                    $foto_arr = json_decode($row->foto_perbaikan ?? '[]', true);
                                    if (!is_array($foto_arr)) $foto_arr = [];

                                    $ada_0 = false;
                                    $ada_50 = false;
                                    $ada_100 = false;

                                    foreach ($foto_arr as $idx => $f) {
                                        if (strpos($f, '_0.') !== false || $idx === 0) $ada_0 = true;
                                        if (strpos($f, '_50.') !== false || $idx === 1) $ada_50 = true;
                                        if (strpos($f, '_100.') !== false || $idx === 2) $ada_100 = true;
                                    }

                                    $persen_tampil = 0;
                                    $ket_progres = 'Belum dikerjakan';
                                    $bar_class = 'bg-secondary';

                                    if ($row->status == 'Menunggu') {
                                        $persen_tampil = 0;
                                        $ket_progres = 'Menunggu penugasan';
                                    } elseif ($row->status == 'Selesai' || $ada_100) {
                                        $persen_tampil = 100;
                                        $ket_progres = ($row->status == 'Selesai') ? '100% Selesai' : '100% (Siap verifikasi)';
                                        $bar_class = ($row->status == 'Selesai') ? 'bg-success' : 'bg-warning';
                                    } elseif ($ada_50) {
                                        $persen_tampil = 50;
                                        $ket_progres = '50% (Sedang proses)';
                                        $bar_class = 'bg-warning';
                                    } elseif ($ada_0) {
                                        $persen_tampil = 15; // Visual bar tipis menandakan tahap 0% sudah masuk
                                        $ket_progres = '0% (Foto awal masuk)';
                                        $bar_class = 'bg-info';
                                    } elseif ($row->status == 'Ditugaskan') {
                                        $persen_tampil = 0;
                                        $ket_progres = 'Menunggu petugas (0%)';
                                    }

                                    $warna = 'badge-secondary';
                                    if ($row->status == 'Ditugaskan') $warna = 'badge-primary';
                                    if ($row->status == 'Menunggu Verifikasi' || $row->status == 'Diproses') $warna = 'badge-warning';
                                    if ($row->status == 'Selesai') $warna = 'badge-success';
                                    if ($row->status == 'Ditolak') $warna = 'badge-danger';
                                ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($row->tgl_lapor)) ?></td>
                                    <td><?= htmlspecialchars($nama_pelanggan, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row->kategori ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?php if ($row->foto_laporan): ?>
                                            <a href="<?= base_url('img_laporan/' . $row->foto_laporan) ?>" target="_blank">
                                                <img src="<?= base_url('img_laporan/' . $row->foto_laporan) ?>" alt="Foto" width="50" height="50" class="img-thumbnail" style="object-fit:cover;">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $warna ?> mb-1"><?= $row->status ?></span>
                                        
                                        <!-- Indikator Progress Bar & Tahap 0% - 50% - 100% -->
                                        <div class="progress mb-1" style="height: 6px; border-radius: 4px; background-color: #e9ecef;">
                                            <div class="progress-bar <?= $bar_class ?>" role="progressbar" style="width: <?= $persen_tampil ?>%;" aria-valuenow="<?= $persen_tampil ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center" style="font-size: 11px;">
                                            <span class="badge <?= $ada_0 ? 'badge-info' : 'badge-light text-muted border' ?> px-1">0%</span>
                                            <span class="badge <?= $ada_50 ? 'badge-warning' : 'badge-light text-muted border' ?> px-1">50%</span>
                                            <span class="badge <?= ($row->status == 'Selesai' || $ada_100) ? 'badge-success' : 'badge-light text-muted border' ?> px-1">100%</span>
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 11px;"><?= $ket_progres ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row->nama_petugas ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($row->status == 'Menunggu'): ?>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="bukaModalTugas('<?= $row->id ?>')">Beri Tugas</button>
                                            
                                            <?php elseif ($row->status == 'Menunggu Verifikasi'): ?>
                                                <button type="button" class="btn btn-sm btn-warning" onclick="bukaModalVerifikasi('<?= $row->id ?>', '<?= $row->id_penanganan ?>', '<?= htmlspecialchars($row->foto_perbaikan ?? '', ENT_QUOTES, 'UTF-8') ?>', '<?= $row->foto_laporan ?>')">Cek Hasil</button>
                                            
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-info" onclick="bukaModalDetail('<?= $row->id ?>', '<?= htmlspecialchars($row->foto_perbaikan ?? '', ENT_QUOTES, 'UTF-8') ?>', '<?= $row->foto_laporan ?>', '<?= htmlspecialchars($row->catatan_penanganan ?? '', ENT_QUOTES, 'UTF-8') ?>', '<?= $row->status ?>')">Detail</button>
                                            <?php endif; ?>

                                            <button type="button" class="btn btn-sm btn-danger ml-1" title="Hapus Laporan" onclick="bukaModalHapus('<?= $row->id ?>', '<?= htmlspecialchars($nama_pelanggan, ENT_QUOTES, 'UTF-8') ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Beri Tugas -->
<div class="modal fade" id="modalTugas" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
       <form action="<?= base_url('Admin_laporan/assign') ?>" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tugaskan Petugas</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="input_id_laporan_tugas" name="id_laporan">
                <div class="form-group">
                    <label>Pilih Petugas Penanganan</label>
                    <select class="form-control" name="id_petugas" required>
                        <option value="">- Pilih Petugas -</option>
                        <?php foreach ($dtpetugas as $p): ?>
                            <option value="<?= $p->id ?>"><?= $p->nama ?> (<?= $p->username ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Tugas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="modalVerifikasi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
       <form action="<?= base_url('Admin_laporan/verifikasi') ?>" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi Pekerjaan Petugas</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="input_id_laporan_verif" name="id_laporan">
                <input type="hidden" id="input_id_penanganan_verif" name="id_penanganan">
                
                <!-- Petunjuk Tahapan Pengerjaan -->
                <div id="stepper-verif" class="mb-3"></div>

                <div class="card bg-light mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <label class="font-weight-bold text-danger text-uppercase mb-2"><i class="fas fa-exclamation-triangle"></i> Foto Kerusakan (Pelapor)</label>
                        <div id="blok-foto-awal" class="mb-4 text-center"></div>
                        
                        <hr class="border-secondary">
                        
                        <label class="font-weight-bold text-success text-uppercase mb-2"><i class="fas fa-check-circle"></i> Bukti Perbaikan Bertahap (0% - 50% - 100%)</label>
                        <div class="row" id="blok-foto-verif"></div>
                    </div>
                </div>

                <div class="form-group bg-white p-3 rounded border">
                    <label class="font-weight-bold">Keputusan Verifikasi <span class="text-danger">*</span></label>
                    <select class="form-control mb-3" name="keputusan" required>
                        <option value="">- Pilih Tindakan -</option>
                        <option value="Disetujui">Setujui (Selesaikan Laporan)</option>
                        <option value="Ditolak">Tolak (Kembalikan ke Petugas)</option>
                    </select>
                    
                    <label class="font-weight-bold">Catatan Verifikator (Wajib jika ditolak)</label>
                    <textarea class="form-control" name="catatan_admin" rows="2" placeholder="Contoh: Foto 100% kurang jelas, harap difoto ulang dari sudut lain."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Konfirmasi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Laporan -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Laporan <span id="badge-status-detail" class="badge"></span></h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <!-- Petunjuk Tahapan Pengerjaan -->
                <div id="stepper-detail" class="mb-3"></div>

                <div class="card bg-light mb-3">
                    <div class="card-body">
                        <label class="font-weight-bold text-danger">FOTO KERUSAKAN AWAL:</label>
                        <div id="detail-foto-awal" class="mb-3 text-center"></div>
                        <hr>
                        <label class="font-weight-bold text-success">PROGRES HASIL PERBAIKAN (0% - 50% - 100%):</label>
                        <div class="row" id="detail-foto-perbaikan"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Catatan Penanganan Petugas:</label>
                    <div id="detail-catatan" class="p-3 bg-white border rounded text-muted font-italic"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Laporan -->
<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('Admin_laporan/hapus') ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-1"></i> Konfirmasi Hapus Laporan</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="input_id_laporan_hapus" name="id_laporan">
                <p class="mb-2">Apakah Anda yakin ingin menghapus laporan ini secara permanen?</p>
                <div class="p-2 bg-light border rounded">
                    <small class="text-muted d-block">ID Laporan: <strong id="teks_id_hapus" class="text-dark"></strong></small>
                    <small class="text-muted d-block">Pelapor: <strong id="teks_nama_hapus" class="text-dark"></strong></small>
                </div>
                <small class="text-danger d-block mt-2">* Data penanganan dan seluruh foto bukti terkait juga akan ikut terhapus.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabel-laporan').DataTable({
            "order": [[ 0, "desc" ]],
            "language": {
                "emptyTable": "Tidak ada data laporan ditemukan pada bulan dan tahun ini."
            }
        });
    });

    function bukaModalTugas(id_laporan) {
        $('#input_id_laporan_tugas').val(id_laporan);
        $('#modalTugas').modal('show');
    }

    function bukaModalHapus(id_laporan, nama_pelanggan) {
        $('#input_id_laporan_hapus').val(id_laporan);
        $('#teks_id_hapus').text('#' + id_laporan);
        $('#teks_nama_hapus').text(nama_pelanggan);
        $('#modalHapus').modal('show');
    }

    // Helper memetakan array foto menjadi slot tahap 0%, 50%, 100%
    function parseTahapFoto(foto_json) {
        let hasil = { foto0: null, foto50: null, foto100: null };
        if (!foto_json) return hasil;

        try {
            let arrayFoto = JSON.parse(foto_json);
            if (Array.isArray(arrayFoto)) {
                arrayFoto.forEach(function(namaFile, idx) {
                    if (namaFile.includes('_0.')) hasil.foto0 = namaFile;
                    else if (namaFile.includes('_50.')) hasil.foto50 = namaFile;
                    else if (namaFile.includes('_100.')) hasil.foto100 = namaFile;
                    else if (idx === 0 && !hasil.foto0) hasil.foto0 = namaFile;
                    else if (idx === 1 && !hasil.foto50) hasil.foto50 = namaFile;
                    else if (idx === 2 && !hasil.foto100) hasil.foto100 = namaFile;
                });
            }
        } catch (e) {}
        return hasil;
    }

    // Render petunjuk tahapan 0% -> 50% -> 100% di dalam Modal
    function renderStepperProgres(tahap) {
        let step0 = tahap.foto0 ? 'alert-info border-info font-weight-bold' : 'bg-white text-muted border';
        let step50 = tahap.foto50 ? 'alert-warning border-warning font-weight-bold' : 'bg-white text-muted border';
        let step100 = tahap.foto100 ? 'alert-success border-success font-weight-bold' : 'bg-white text-muted border';

        return `
            <div class="row text-center no-gutters">
                <div class="col-4 pr-1">
                    <div class="p-2 rounded ${step0}" style="font-size: 12px;">
                        ${tahap.foto0 ? '<i class="fas fa-check-circle mr-1"></i>' : '<i class="far fa-circle mr-1"></i>'}
                        Tahap 0%<br><small>Kondisi Awal</small>
                    </div>
                </div>
                <div class="col-4 px-1">
                    <div class="p-2 rounded ${step50}" style="font-size: 12px;">
                        ${tahap.foto50 ? '<i class="fas fa-check-circle mr-1"></i>' : '<i class="far fa-circle mr-1"></i>'}
                        Tahap 50%<br><small>Sedang Proses</small>
                    </div>
                </div>
                <div class="col-4 pl-1">
                    <div class="p-2 rounded ${step100}" style="font-size: 12px;">
                        ${tahap.foto100 ? '<i class="fas fa-check-circle mr-1"></i>' : '<i class="far fa-circle mr-1"></i>'}
                        Tahap 100%<br><small>Selesai</small>
                    </div>
                </div>
            </div>
        `;
    }

    // Render 3 kotak foto 0%, 50%, 100% (beserta placeholder jika belum lengkap)
    function renderGaleriTahap(tahap, tinggiImg) {
        let daftarSlot = [
            { key: 'foto0', judul: '0% (Sebelum)', badge: 'badge-info' },
            { key: 'foto50', judul: '50% (Proses)', badge: 'badge-warning' },
            { key: 'foto100', judul: '100% (Selesai)', badge: 'badge-success' }
        ];

        return daftarSlot.map(function(slot) {
            let namaFile = tahap[slot.key];
            if (namaFile) {
                let urlFoto = '<?= base_url('img_penanganan') ?>/' + namaFile;
                return `
                    <div class="col-md-4 text-center mb-3">
                        <span class="badge ${slot.badge} mb-2 px-3 py-1">${slot.judul}</span>
                        <a href="${urlFoto}" target="_blank">
                            <img src="${urlFoto}" class="img-fluid rounded border border-success shadow-sm" style="height:${tinggiImg}px; object-fit:cover; width:100%;">
                        </a>
                    </div>`;
            } else {
                return `
                    <div class="col-md-4 text-center mb-3">
                        <span class="badge badge-light border text-muted mb-2 px-3 py-1">${slot.judul}</span>
                        <div class="rounded border bg-white d-flex flex-column align-items-center justify-content-center text-muted" style="height:${tinggiImg}px; border-style: dashed !important;">
                            <i class="fas fa-camera mb-1"></i>
                            <small>Belum diunggah</small>
                        </div>
                    </div>`;
            }
        }).join('');
    }

    function bukaModalVerifikasi(id_laporan, id_penanganan, foto_json, foto_awal) {
        $('#input_id_laporan_verif').val(id_laporan);
        $('#input_id_penanganan_verif').val(id_penanganan);
        
        let blokFotoAwal = $('#blok-foto-awal');
        if(foto_awal && foto_awal !== '') {
            let urlFotoAwal = '<?= base_url('img_laporan') ?>/' + foto_awal;
            blokFotoAwal.html(`
                <a href="${urlFotoAwal}" target="_blank">
                    <img src="${urlFotoAwal}" class="img-fluid rounded border border-danger shadow-sm" style="max-height: 220px; object-fit: cover;">
                </a>
            `);
        } else {
            blokFotoAwal.html('<p class="text-muted font-italic">Tidak ada foto laporan.</p>');
        }

        let tahap = parseTahapFoto(foto_json);
        $('#stepper-verif').html(renderStepperProgres(tahap));
        $('#blok-foto-verif').html(renderGaleriTahap(tahap, 180));

        $('#modalVerifikasi').modal('show');
    }

    function bukaModalDetail(id_laporan, foto_json, foto_awal, catatan_petugas, status) {
        let badge = $('#badge-status-detail');
        badge.text(status);
        badge.removeClass('badge-primary badge-success badge-warning badge-secondary badge-danger');
        if(status === 'Selesai') badge.addClass('badge-success');
        else if(status === 'Ditugaskan') badge.addClass('badge-primary');
        else if(status === 'Diproses' || status === 'Menunggu Verifikasi') badge.addClass('badge-warning');
        else if(status === 'Ditolak') badge.addClass('badge-danger');
        else badge.addClass('badge-secondary');

        if(catatan_petugas && catatan_petugas !== '') {
            $('#detail-catatan').html(`"${catatan_petugas}"`);
        } else {
            $('#detail-catatan').html("Belum ada catatan dari petugas.");
        }

        let blokFotoAwal = $('#detail-foto-awal');
        if(foto_awal && foto_awal !== '') {
            let urlFotoAwal = '<?= base_url('img_laporan') ?>/' + foto_awal;
            blokFotoAwal.html(`
                <a href="${urlFotoAwal}" target="_blank">
                    <img src="${urlFotoAwal}" class="img-fluid rounded border border-danger shadow-sm" style="max-height: 200px; object-fit: cover;">
                </a>
            `);
        } else {
            blokFotoAwal.html('<p class="text-muted font-italic">Tidak ada foto laporan.</p>');
        }

        let tahap = parseTahapFoto(foto_json);
        $('#stepper-detail').html(renderStepperProgres(tahap));
        $('#detail-foto-perbaikan').html(renderGaleriTahap(tahap, 150));

        $('#modalDetail').modal('show');
    }
</script>