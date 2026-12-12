<?php
$dtberita = $dtberita ?? [];
$katBadge = [
    'Informasi'    => 'badge-primary',
    'Pengumuman'   => 'badge-info',
    'Gangguan Air' => 'badge-danger',
    'Tips'         => 'badge-success',
    'Promo'        => 'badge-warning',
];

$totalBerita = count($dtberita);
$totalTerbit = 0;
$totalDraft  = 0;
$totalDibaca = 0;
foreach ($dtberita as $b) {
    if ($b->status === 'Terbit') { $totalTerbit++; } else { $totalDraft++; }
    $totalDibaca += (int)$b->dibaca;
}
?>
<style>
    .brt-stat { border-radius: 12px; border: 0; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
    .brt-stat .card-body { padding: 16px 18px; }
    .brt-stat-angka { font-size: 26px; font-weight: 700; line-height: 1.1; }
    .brt-stat-label { font-size: 13px; color: #777; margin-top: 2px; }
    .brt-foto { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
    .brt-judul { font-weight: 600; }
    .brt-ring { font-size: 12px; color: #888; max-width: 380px; }
</style>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Berita PAMSIMAS</h4>
        <div class="ml-md-auto py-2 py-md-0">
            <button type="button" class="btn btn-primary btn-round" onclick="bukaModalBerita()">
                <i class="fa fa-plus"></i> Tulis Berita
            </button>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="row">
        <div class="col-6 col-md-3">
            <div class="card brt-stat"><div class="card-body">
                <div class="brt-stat-angka"><?= $totalBerita ?></div>
                <div class="brt-stat-label">Seluruh berita</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card brt-stat"><div class="card-body">
                <div class="brt-stat-angka text-success"><?= $totalTerbit ?></div>
                <div class="brt-stat-label">Tayang di aplikasi</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card brt-stat"><div class="card-body">
                <div class="brt-stat-angka text-secondary"><?= $totalDraft ?></div>
                <div class="brt-stat-label">Draft</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card brt-stat"><div class="card-body">
                <div class="brt-stat-angka text-primary"><?= number_format($totalDibaca, 0, ',', '.') ?></div>
                <div class="brt-stat-label">Total dibaca</div>
            </div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    <?php if(session()->getFlashdata('pesan')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('pesan_error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('pesan_error')) ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table id="tabel-berita" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Foto</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Dibaca</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($dtberita as $row): ?>
                                <?php
                                    $tgl      = $row->tgl_terbit ?: $row->tgl_buat;
                                    $fotoUrl  = !empty($row->foto) ? base_url('uploads/berita/' . $row->foto) : '';
                                    $badgeKat = $katBadge[$row->kategori] ?? 'badge-secondary';
                                    $item = [
                                        'id'        => $row->id,
                                        'judul'     => $row->judul,
                                        'kategori'  => $row->kategori,
                                        'ringkasan' => $row->ringkasan,
                                        'isi'       => $row->isi,
                                        'status'    => $row->status,
                                        'penting'   => (int)$row->penting,
                                        'foto'      => $fotoUrl,
                                        'penulis'   => $row->penulis ?? '',
                                        'tanggal'   => $tgl ? date('d M Y H:i', strtotime($tgl)) : '-',
                                    ];
                                ?>
                                <tr>
                                    <td data-order="<?= $tgl ? strtotime($tgl) : 0 ?>">
                                        <?= $tgl ? date('d M Y', strtotime($tgl)) : '-' ?>
                                    </td>
                                    <td>
                                        <?php if($fotoUrl): ?>
                                            <a href="<?= esc($fotoUrl, 'attr') ?>" target="_blank">
                                                <img src="<?= esc($fotoUrl, 'attr') ?>" alt="Foto" class="brt-foto">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="brt-judul">
                                            <?php if($row->penting): ?>
                                                <i class="fas fa-thumbtack text-warning" title="Disematkan di atas"></i>
                                            <?php endif; ?>
                                            <?= esc($row->judul) ?>
                                        </div>
                                        <div class="brt-ring"><?= esc(mb_strimwidth((string)$row->ringkasan, 0, 90, '...')) ?></div>
                                    </td>
                                    <td><span class="badge <?= $badgeKat ?>"><?= esc($row->kategori) ?></span></td>
                                    <td>
                                        <span class="badge <?= $row->status === 'Terbit' ? 'badge-success' : 'badge-secondary' ?>">
                                            <?= esc($row->status) ?>
                                        </span>
                                    </td>
                                    <td><?= (int)$row->dibaca ?></td>
                                    <td style="white-space:nowrap;">
                                        <button type="button" class="btn btn-sm btn-info btn-detail" data-item="<?= esc(json_encode($item), 'attr') ?>">Detail</button>
                                        <button type="button" class="btn btn-sm btn-primary btn-edit" data-item="<?= esc(json_encode($item), 'attr') ?>">Edit</button>

                                        <form action="<?= base_url('Pe199/status') ?>" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= (int)$row->id ?>">
                                            <input type="hidden" name="status" value="<?= $row->status === 'Terbit' ? 'Draft' : 'Terbit' ?>">
                                            <?php if($row->status === 'Terbit'): ?>
                                                <button type="submit" class="btn btn-sm btn-warning">Tarik</button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-sm btn-success">Terbitkan</button>
                                            <?php endif; ?>
                                        </form>

                                        <form action="<?= base_url('Pe199/hapus') ?>" method="POST" class="d-inline form-hapus">
                                            <input type="hidden" name="id" value="<?= (int)$row->id ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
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

<!-- Modal Tulis / Edit Berita -->
<div class="modal fade" id="modalBerita" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('Pe199/simpan') ?>" method="POST" enctype="multipart/form-data" class="modal-content" id="form-berita">
            <div class="modal-header">
                <h5 class="modal-title" id="judul-modal-berita">Tulis Berita</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="input_id_berita">
                <input type="hidden" name="hapus_foto" id="input_hapus_foto" value="">

                <div class="form-group">
                    <label>Judul Berita</label>
                    <input type="text" class="form-control" name="judul" id="input_judul" maxlength="200" required placeholder="Contoh: Pemeliharaan jaringan di wilayah Utara">
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Kategori</label>
                        <select class="form-control" name="kategori" id="input_kategori">
                            <?php foreach(array_keys($katBadge) as $k): ?>
                                <option value="<?= esc($k, 'attr') ?>"><?= esc($k) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Status</label>
                        <select class="form-control" name="status" id="input_status">
                            <option value="Terbit">Terbitkan ke aplikasi</option>
                            <option value="Draft">Simpan sebagai draft</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ringkasan <small class="text-muted">(opsional, kosongkan untuk dibuat otomatis)</small></label>
                    <textarea class="form-control" name="ringkasan" id="input_ringkasan" rows="2" maxlength="300"></textarea>
                </div>

                <div class="form-group">
                    <label>Isi Berita <small class="text-muted">(tekan Enter untuk paragraf baru)</small></label>
                    <textarea class="form-control" name="isi" id="input_isi" rows="8" required placeholder="Tulis isi berita lengkap di sini."></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Sampul <small class="text-muted">(opsional, JPG/PNG/WEBP, maks 5 MB)</small></label>
                    <div id="blok-preview-foto" class="mb-2" style="display:none;">
                        <img id="preview-foto" src="" alt="" class="img-thumbnail" style="max-height:160px; object-fit:cover;">
                        <button type="button" class="btn btn-sm btn-outline-danger ml-2" id="btn-hapus-foto">Hapus foto</button>
                    </div>
                    <input type="file" class="form-control-file" name="foto" id="input_foto" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="input_penting" name="penting" value="1">
                    <label class="custom-control-label" for="input_penting">Sematkan di paling atas (berita penting)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btn-simpan-berita">Simpan Berita</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Berita -->
<div class="modal fade" id="modalDetailBerita" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Berita <span id="detail-badge-status" class="badge"></span></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div id="detail-foto" class="mb-3 text-center"></div>
                <h4 id="detail-judul" class="font-weight-bold"></h4>
                <p class="text-muted mb-3">
                    <span id="detail-kategori" class="badge badge-primary"></span>
                    <small id="detail-meta" class="ml-2"></small>
                </p>
                <label class="font-weight-bold">Ringkasan:</label>
                <div id="detail-ringkasan" class="p-3 bg-light border rounded mb-3 text-muted font-italic"></div>
                <label class="font-weight-bold">Isi Berita:</label>
                <div id="detail-isi" class="p-3 bg-white border rounded" style="white-space:pre-line;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabel-berita').DataTable({ order: [[0, 'desc']] });

        $(document).on('submit', '.form-hapus', function() {
            return confirm('Hapus berita ini? Berita akan hilang dari aplikasi pelanggan.');
        });

        $(document).on('click', '.btn-edit', function() {
            bukaModalBerita(JSON.parse($(this).attr('data-item')));
        });
        $(document).on('click', '.btn-detail', function() {
            bukaModalDetailBerita(JSON.parse($(this).attr('data-item')));
        });

        $('#input_foto').on('change', function() {
            var file = this.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                this.value = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').attr('src', e.target.result);
                $('#blok-preview-foto').show();
                $('#input_hapus_foto').val('');
            };
            reader.readAsDataURL(file);
        });

        $('#btn-hapus-foto').on('click', function() {
            $('#input_foto').val('');
            $('#preview-foto').attr('src', '');
            $('#blok-preview-foto').hide();
            $('#input_hapus_foto').val('1');
        });

        // AJAX Form Submit yang dilengkapi penampil error transparan
        $('#form-berita').on('submit', function(e) {
            e.preventDefault();

            var form = this;
            var formData = new FormData(form);
            var btn = $('#btn-simpan-berita');

            btn.prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#modalBerita').modal('hide');
                        location.reload();
                    } else {
                        btn.prop('disabled', false).text('Simpan Berita');
                        alert(response.message || 'Gagal menyimpan data.');
                    }
                },
                error: function(xhr, status, error) {
                    btn.prop('disabled', false).text('Simpan Berita');
                    
                    // Menampilkan isi respons server yang sebenarnya pada alert agar tidak menerka-nerka
                    var serverMsg = xhr.responseText ? xhr.responseText.trim() : '';
                    if (serverMsg.length > 300) {
                        serverMsg = serverMsg.substring(0, 300) + '...';
                    }
                    
                    alert('Error Server (' + xhr.status + '):\n' + (serverMsg || error || 'Terjadi kesalahan sistem.'));
                }
            });
        });
    });

    function bukaModalBerita(d) {
        d = d || {};
        $('#judul-modal-berita').text(d.id ? 'Edit Berita' : 'Tulis Berita');
        $('#input_id_berita').val(d.id || '');
        $('#input_judul').val(d.judul || '');
        $('#input_kategori').val(d.kategori || 'Informasi');
        $('#input_status').val(d.status || 'Terbit');
        $('#input_ringkasan').val(d.ringkasan || '');
        $('#input_isi').val(d.isi || '');
        $('#input_penting').prop('checked', !!d.penting);
        $('#input_foto').val('');
        $('#input_hapus_foto').val('');
        $('#btn-simpan-berita').prop('disabled', false).text('Simpan Berita');

        if (d.foto) {
            $('#preview-foto').attr('src', d.foto);
            $('#blok-preview-foto').show();
        } else {
            $('#preview-foto').attr('src', '');
            $('#blok-preview-foto').hide();
        }
        $('#modalBerita').modal('show');
    }

    function bukaModalDetailBerita(d) {
        var badge = $('#detail-badge-status');
        badge.text(d.status).removeClass('badge-success badge-secondary')
             .addClass(d.status === 'Terbit' ? 'badge-success' : 'badge-secondary');

        $('#detail-judul').text(d.judul);
        $('#detail-kategori').text(d.kategori);
        $('#detail-meta').text((d.penulis ? 'Oleh ' + d.penulis + ' · ' : '') + d.tanggal);
        $('#detail-ringkasan').text(d.ringkasan || '-');
        $('#detail-isi').text(d.isi);

        var blokFoto = $('#detail-foto');
        if (d.foto) {
            blokFoto.html('<a href="' + d.foto + '" target="_blank"><img src="' + d.foto +
                '" class="img-fluid rounded border" style="max-height:220px; object-fit:cover;"></a>');
        } else {
            blokFoto.html('<p class="text-muted font-italic">Berita ini tidak memiliki foto sampul.</p>');
        }
        $('#modalDetailBerita').modal('show');
    }
</script>