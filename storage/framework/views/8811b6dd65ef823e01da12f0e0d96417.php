<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota <?php echo e($order->invoice_code); ?></title>
    <style>
        @page {
            margin: 14pt;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            color: #18181B;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #EC4899;
            color: #FFFFFF;
            text-align: center;
            padding: 14pt 10pt;
            border-radius: 10pt;
            margin-bottom: 12pt;
        }

        .header h1 {
            font-size: 20pt;
            font-weight: bold;
            margin: 0 0 4pt 0;
            letter-spacing: 0.5pt;
        }

        .header .invoice {
            font-size: 10pt;
            margin: 0 0 3pt 0;
            letter-spacing: 0.4pt;
        }

        .header .date {
            font-size: 8pt;
            color: #F9C8E0;
            margin: 0;
        }

        .status-box {
            border-bottom: 1.5pt dashed #EC4899;
            border-top: 1.5pt dashed #EC4899;
            padding: 10pt 10pt 10pt 10pt;
            margin: 10pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .status-table td {
            padding: 0;
            vertical-align: middle;
        }

        .status-title {
            font-size: 9.5pt;
            color: #18181B;
        }

        .status-value {
            font-size: 9pt;
            font-weight: bold;
            text-align: right;
            color: #18181B;
        }

        .detail-table {
            margin-bottom: 14pt;
            border-bottom: 1.5pt dashed #EC4899;
        }

        .detail-table td {
            padding: 6pt 10pt;
            vertical-align: top;
            font-size: 9.5pt;
        }

        .label {
            font-weight: bold;
            color: #18181B;
            width: 44%;
        }

        .value {
            text-align: right;
            color: #18181B;
            width: 56%;
        }

        .cta-bar {
            background-color: #EC4899;
            color: #FFFFFF;
            text-align: center;
            padding: 8pt 10pt;
            border-radius: 5pt;
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.3pt;
        }

        .footer {
            text-align: center;
            font-size: 7.5pt;
            color: #52525B;
            margin-top: 8pt;
        }

        .footer p {
            margin: 2pt 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LIA LAUNDRY</h1>
        <p class="invoice">No. Nota: <strong><?php echo e($order->invoice_code); ?></strong></p>
        <p class="date">Tanggal Masuk: <?php echo e($order->created_at->format('d M Y, H:i')); ?> WIB</p>
    </div>

    <div class="status-box">
        <table class="status-table">
            <tr>
                <td class="status-title">Status Cucian</td>
                <td class="status-value">
                    <?php if($order->laundry_status === 'queued'): ?>
                        MENUNGGU DICUCI
                    <?php elseif($order->laundry_status === 'processing'): ?>
                        SEDANG DICUCI &amp; DISETRIKA
                    <?php elseif($order->laundry_status === 'completed'): ?>
                        SIAP DIAMBIL DI TOKO
                    <?php else: ?>
                        SUDAH DIAMBIL
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Nama Pelanggan</td>
            <td class="value"><?php echo e($order->customer->name); ?></td>
        </tr>
        <tr>
            <td class="label">No. Hp</td>
            <td class="value"><?php echo e($order->customer->phone); ?></td>
        </tr>
        <tr>
            <td class="label">Paket Layanan</td>
            <td class="value"><?php echo e($order->service->service_name); ?> (Estimasi <?php echo e($order->service->estimated_days); ?> Hari)
            </td>
        </tr>
        <tr>
            <td class="label">Estimasi Selesai</td>
            <td class="value">
                <?php echo e($order->created_at->copy()->addDays((int) $order->service->estimated_days)->format('d M Y')); ?></td>
        </tr>
        <tr>
            <td class="label">Berat Timbangan</td>
            <td class="value"><?php echo e(number_format((float) $order->weight_kg, 2)); ?> Kg</td>
        </tr>
        <tr>
            <td class="label">Total Biaya</td>
            <td class="value">Rp <?php echo e(number_format((float) $order->total_price, 0, ',', '.')); ?></td>
        </tr>
        <tr>
            <td class="label">Status Pembayaran</td>
            <td class="value">
                <?php echo e($order->payment_status === 'paid' ? 'LUNAS (' . strtoupper($order->payment_method) . ')' : 'BELUM LUNAS (Bayar Saat Ambil)'); ?>

            </td>
        </tr>
    </table>

    <div class="cta-bar">
        SIMPAN NOTA DIGITAL INI UNTUK PENGAMBILAN
    </div>

    <div class="footer">
        <p>ID Transaksi: <?php echo e($order->id); ?></p>
    </div>
</body>

</html>
<?php /**PATH C:\Users\User\Documents\CodersFile\Programming\lia-laundry\resources\views/pdf/receipt.blade.php ENDPATH**/ ?>