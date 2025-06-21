<h2>Laporan Pengajuan</h2>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
	<tr>
		<th>No</th>
		<th>No Pengajuan</th>
		<th>Nama Pemohon</th>
		<th>Jenis Surat</th>
		<th>Tanggal</th>
		<th>Status</th>
	</tr>
	<?php foreach ($pengajuan as $i => $row): ?>
	<tr>
		<td><?= $i + 1 ?></td>
		<td><?= $row['no_pengajuan'] ?></td>
		<td><?= $row['nama_pemohon'] ?></td>
		<td><?= $row['nama_surat'] ?></td>
		<td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
		<td><?= ucfirst($row['status']) ?></td>
	</tr>
	<?php endforeach; ?>
</table>
