<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk dan Layanan</title>

    <style>
        @page {
            margin: 35px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 17px;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .report-title {
            text-align: center;
            margin: 20px 0;
        }

        .report-title h3 {
            margin-bottom: 5px;
            font-size: 14px;
        }

        .summary {
            margin-bottom: 18px;
            width: 100%;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            width: 33.33%;
        }

        .summary strong {
            display: block;
            font-size: 16px;
            margin-top: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #999;
            padding: 7px;
            vertical-align: top;
        }

        table.data th {
            background-color: #eeeeee;
            text-align: center;
            font-weight: bold;
        }

        table.data td.center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>PT Niki Kindaichi Three Indonesia</h2>
        <p>Laporan Administrasi Website Perusahaan</p>
    </div>

    <div class="report-title">
        <h3>LAPORAN DATA PRODUK DAN LAYANAN</h3>
        <p>
            Tanggal Cetak:
            <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y, H:i')); ?>

        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Produk / Layanan
                <strong><?php echo e($services->count()); ?></strong>
            </td>

            <td>
                Available
                <strong><?php echo e($services->where('status', 'Available')->count()); ?></strong>
            </td>

            <td>
                Status Lainnya
                <strong><?php echo e($services->where('status', '!=', 'Available')->count()); ?></strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="17%">Nama</th>
                <th width="13%">Kategori</th>
                <th width="13%">Target</th>
                <th width="11%">Status</th>
                <th width="30%">Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="center"><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($service->name); ?></td>
                    <td><?php echo e($service->category); ?></td>
                    <td><?php echo e($service->target); ?></td>
                    
                    <td class="center"><?php echo e($service->status); ?></td>
                    <td><?php echo e($service->description); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data produk atau layanan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\company_profile\resources\views/admin/reports/pdf.blade.php ENDPATH**/ ?>