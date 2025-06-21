<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2><?= $title ?></h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Status</th>
                <th>Prioritas</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($pengaduan as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p->kode_pengaduan ?></td>
                <td><?= $p->judul ?></td>
                <td><?= ucfirst($p->status) ?></td>
                <td><?= ucfirst($p->prioritas) ?></td>
                <td><?= date('d M Y', strtotime($p->tanggal_pengaduan)) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
