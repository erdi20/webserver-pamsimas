<div class="panel-header bg-primary-gradient">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Beranda</h2>
				<h5 class="text-white op-7 mb-2">Dashboard Informasi</h5>
			</div>
		</div>
	</div>
</div>
<div class="page-inner mt--5">
	<div class="row mt--2">
		<?php
			$terjemahlatar = ["skew-shadow","bubble-shadow","curves-shadow"];
			if(is_array($datax)){
				if(count($datax)>0){
					foreach($datax as $x){
						$jmlpelanggan = number_format($x->pelanggan, "0", ",", ".");
						$jmlsambungan = number_format($x->sambungan, "0", ",", ".");
						$jmltagihanlunas = number_format($x->tagihan_lunas, "0", ",", ".");
						$jmltagihanbelumlunas = number_format($x->tagihan_belum_lunas, "0", ",", ".");
						echo '
						<div class="col-md-2" style="cursor: pointer;">
							<div class="card card-dark bg-secondary-gradient">
								<div class="card-body '.$terjemahlatar[rand(0,2)].'">
									<h1>'.$jmlpelanggan.'</h1>
									<h5 class="op-8">Pelanggan</h5>
								</div>
							</div>
						</div>
						<div class="col-md-2" style="cursor: pointer;">
							<div class="card card-dark bg-secondary-gradient">
								<div class="card-body '.$terjemahlatar[rand(0,2)].'">
									<h1>'.$jmlsambungan.'</h1>
									<h5 class="op-8">Sambungan</h5>
								</div>
							</div>
						</div>
						<div class="col-md-2" style="cursor: pointer;">
							<div class="card card-dark bg-secondary-gradient">
								<div class="card-body '.$terjemahlatar[rand(0,2)].'">
									<h1>'.$jmltagihanlunas.'</h1>
									<h5 class="op-8">Tagihan Lunas</h5>
								</div>
							</div>
						</div>
						<div class="col-md-2" style="cursor: pointer;">
							<div class="card card-dark bg-secondary-gradient">
								<div class="card-body '.$terjemahlatar[rand(0,2)].'">
									<h1>'.$jmltagihanbelumlunas.'</h1>
									<h5 class="op-8">Tagihan Belum Lunas</h5>
								</div>
							</div>
						</div>';
					}
				}
			}
		?>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body" id="blokgrafik"></div>
			</div>
		</div>
	</div>
</div>
<script>
	$("#liberanda").addClass("active");
	grafik();

	function grafik() {
		Highcharts.chart('blokgrafik', {
			chart: { type: 'column' },
			title: { text: 'Grafik Tagihan Lunas dan Belum Lunas per Bulan - ' + new Date().getFullYear() },
			xAxis: { 
				categories: [
					'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
					'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
				]
			},
			yAxis: { 
				title: { text: 'Jumlah Tagihan' }
			},
			tooltip: {
				formatter: function () {
					let point = this.point;
					let seriesName = this.series.name;
					let totalLabel = seriesName === 'Lunas' ? 'Total Lunas' : 'Total Belum Lunas';
					return `<b>${seriesName}</b><br/>Jumlah: ${point.y}<br/>${totalLabel}: Rp ${point.totalLunas.toLocaleString()}<br/>Total Semuanya: Rp ${point.totalSeharusnya.toLocaleString()}`;
				}
			},
			series: [{
				name: 'Lunas',
				data: [
					<?php 
					$bulan_array = ['01','02','03','04','05','06','07','08','09','10','11','12'];
					foreach($bulan_array as $bln): 
						$lunas = 0;
						$total_lunas = 0;
						$total = 0;

						foreach($grafikx as $row) {
							if($row->bulan == date('Y').'-'.$bln) {
								$lunas = $row->lunas;
								$total_lunas = $row->total_lunas;
								$total = $row->total_seharusnya;
								break;
							}
						}

						echo "{ y: $lunas, totalLunas: $total_lunas, totalSeharusnya: $total },";
					endforeach; 
					?>
				],
				color: '#28a745'  // Hijau untuk lunas
			}, {
				name: 'Belum Lunas',
				data: [
					<?php 
					foreach($bulan_array as $bln): 
						$belum_lunas = 0;
						$total_belum_lunas = 0;
						$total = 0;
						foreach($grafikx as $row) {
							if($row->bulan == date('Y').'-'.$bln) {
								$belum_lunas = $row->belum_lunas;
								$total_belum_lunas = $row->total_belum_lunas;
								$total = $row->total_seharusnya;
								break;
							}
						}
						echo "{ y: $belum_lunas, totalLunas: $total_belum_lunas, totalSeharusnya: $total },";
					endforeach; 
					?>
				],
				color: '#dc3545'  // Merah untuk belum lunas
			}]
		});
	}
</script>
