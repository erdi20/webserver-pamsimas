<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Pembayaran</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
            width: 58mm;
            margin: 0;
            padding: 5px;
        }

        h2, p {
            text-align: center;
            margin: 4px 0;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .item {
            display: flex;
            justify-content: space-between;
        }

        .label {
            width: 50%;
        }

        .value {
            width: 50%;
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">
    <h2>PAMSIMAS</h2>
    <p>Nota Pembayaran</p>
    <div class="line"></div>

    <div class="item">
        <div class="label">Nama</div>
        <div class="value"><?= $data['nama'] ?></div>
    </div>
    <div class="item">
        <div class="label">No Sambungan</div>
        <div class="value"><?= $data['no_sambungan'] ?></div>
    </div>
    <div class="item">
        <div class="label">Periode</div>
        <div class="value"><?= $data['periode'] ?></div>
    </div>
    <div class="item">
        <div class="label">Jenis Tagihan</div>
        <div class="value"><?= $data['nama_jenis_tagihan'] ?></div>
    </div>
    <div class="item">
        <div class="label">Total</div>
        <div class="value">Rp <?= number_format($data['totalTagihan'], 0, ",", ".") ?></div>
    </div>
    <div class="item">
        <div class="label">Tgl Bayar</div>
        <div class="value"><?= date("d-m-Y H:i") ?></div>
    </div>

    <div class="line"></div>
    <p>Terima kasih</p>
</body>
</html>