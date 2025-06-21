<div class="max-w-6xl mx-auto">
	<div class="flex justify-between items-center mb-8">
		<h1 class="text-2xl font-bold text-gray-800">Daftar Pengajuan</h1>
	</div>

	<div class="mb-6 bg-white rounded-lg shadow-md p-4">
		<form method="get" action="<?= site_url('pengajuan/admin') ?>"
			class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-4">
			<div class="flex-1">
				<label for="search" class="sr-only">Search</label>
				<div class="relative">
					<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
						<svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
							<path fill-rule="evenodd"
								d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
								clip-rule="evenodd"></path>
						</svg>
					</div>
					<input type="text" name="search" id="search"
						class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
						placeholder="Cari no. pengajuan atau nama pemohon">
				</div>
			</div>
			<div>
				<label for="status" class="sr-only">Status</label>
				<select id="status" name="status"
					class="block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
					<option value="">Semua Status</option>
					<option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
					<option value="proses" <?= $status == 'proses' ? 'selected' : '' ?>>Proses</option>
					<option value="disetujui" <?= $status == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
					<option value="ditolak" <?= $status == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
					<option value="selesai" <?= $status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
				</select>
			</div>
			<div>
				<label for="jenis_surat" class="sr-only">Jenis Surat</label>
				<select id="jenis_surat" name="jenis_surat"
					class="block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
					<option value="">Semua Jenis Surat</option>
					<?php foreach ($jenis_surat as $js): ?>
						<option value="<?= $js->id ?>" <?= $jenis_surat_id == $js->id ? 'selected' : '' ?>>
							<?= $js->nama_surat ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="tanggal" class="sr-only">Tanggal</label>
				<input type="text" name="tanggal" id="tanggal"
					class="block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
					placeholder="Pilih rentang tanggal" value="<?= $tanggal ?? '' ?>">
			</div>
			<div class="flex space-x-2">
				<button type="submit"
					class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
					Filter
				</button>
				<a href="<?= site_url('pengajuan/cetak_laporan?' . http_build_query($_GET)) ?>"
					target="_blank"
					class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
					</svg>
					Cetak
				</a>
			</div>
		</form>
	</div>

	<?php if (empty($pengajuan)): ?>
		<div class="bg-white rounded-lg shadow-md p-6 text-center">
			<p class="text-gray-600">Tidak ada data pengajuan</p>
		</div>
	<?php else: ?>
		<div class="bg-white rounded-lg shadow-md overflow-hidden">
			<div class="overflow-x-auto">
				<table class="min-w-full divide-y divide-gray-200">
					<thead class="bg-gray-50">
						<tr>
							<th scope="col"
								class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.
								Pengajuan</th>
							<th scope="col"
								class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis
								Surat</th>
							<th scope="col"
								class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
								Pemohon</th>
							<th scope="col"
								class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
								Tanggal</th>
							<th scope="col"
								class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
								Status</th>
							<th scope="col"
								class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi
							</th>
						</tr>
					</thead>
					<tbody class="bg-white divide-y divide-gray-200">
						<?php foreach ($pengajuan as $item): ?>
							<tr>
								<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
									<?= $item['no_pengajuan'] ?>
								</td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $item['nama_surat'] ?></td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $item['nama_pemohon'] ?></td>
								<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
									<?= date('d M Y', strtotime($item['created_at'])) ?>
								</td>
								<td class="px-6 py-4 whitespace-nowrap">
									<?php
									$status_class = [
										'pending' => 'bg-yellow-100 text-yellow-800',
										'proses' => 'bg-blue-100 text-blue-800',
										'disetujui' => 'bg-green-100 text-green-800',
										'ditolak' => 'bg-red-100 text-red-800',
										'selesai' => 'bg-purple-100 text-purple-800'
									];
									?>
									<span
										class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_class[$item['status']] ?>">
										<?= ucfirst($item['status']) ?>
									</span>
								</td>
								<td class="px-6 py-4 text-sm text-right">
									<div class="flex items-center justify-end space-x-3">
										<a href="<?= site_url('pengajuan/detail/' . $item['pengajuan_id']) ?>"
											class="text-blue-600 hover:text-blue-900">Detail</a>

										<?php
										$no_telp = preg_replace('/[^0-9]/', '', $item['no_telp']);
										$nama = urlencode($item['nama_pemohon']);
										$status = ucfirst($item['status']);
										$status_enc = urlencode($status);

										if (strtolower($item['status']) === 'ditolak' && !empty($item['catatan'])) {
											$catatan = urlencode("Mohon perhatikan catatan berikut dari admin: " . $item['catatan']);
											$pesan = "Halo Bapak/Ibu {$nama},\nPengajuan surat Anda saat ini berstatus: {$status_enc}.\n{$catatan}\nTerima kasih atas perhatian Anda.";
										} else {
											$pesan = "Halo Bapak/Ibu {$nama},\nPengajuan surat Anda saat ini berstatus: {$status_enc}.\nTerima kasih atas perhatian dan kerja sama Anda.";
										}
										?>

										<a href="https://wa.me/<?= $no_telp ?>?text=<?= $pesan ?>"
											target="_blank"
											class="text-green-600 hover:text-green-800"
											title="Kirim WA ke Pemohon">
											WA
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		flatpickr('#tanggal', {
			mode: 'range',
			dateFormat: 'Y-m-d',
			altInput: true,
			altFormat: 'F j, Y',
			allowInput: false
		});
	});
</script>