<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Edit Rekap Penduduk Bulanan</h1>
        <a href="<?= base_url('data_keluarga') ?>"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
            Kembali
        </a>
    </div>

    <?php if (validation_errors()): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <?= validation_errors() ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="post" action="<?= base_url('admin/edit_data_keluarga/' . $rekap->id) ?>">
            <div class="mb-4">
                <label for="periode" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                <input type="month" name="periode" id="periode" required
                    value="<?= date('Y-m', strtotime($rekap->periode)) ?>"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="jumlah_laki_laki" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Laki-laki</label>
                    <input type="number" name="jumlah_laki_laki" id="jumlah_laki_laki" required
                        value="<?= $rekap->jumlah_laki_laki ?>"
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
                <div>
                    <label for="jumlah_perempuan" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Perempuan</label>
                    <input type="number" name="jumlah_perempuan" id="jumlah_perempuan" required
                        value="<?= $rekap->jumlah_perempuan ?>"
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>