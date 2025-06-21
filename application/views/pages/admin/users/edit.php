<div class="max-w-6xl mx-auto p-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Edit Pengguna</h1>
        <a href="<?= base_url('user') ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
            Kembali
        </a>
    </div>

    <?php if (validation_errors()): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <?= validation_errors() ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="post" action="<?= base_url('user/edit/' . $user->id) ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username*</label>
                    <input type="text" name="username" id="username" value="<?= set_value('username', $user->username) ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap*</label>
                    <input type="text" name="nama" id="nama" value="<?= set_value('nama', $user->nama) ?>" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="<?= set_value('email', $user->email) ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp*</label>
                    <input type="text" name="no_telp" id="no_telp" value="<?= set_value('no_telp', $user->no_telp) ?>" required
                        placeholder="Contoh: 081234567890 atau +6281234567890"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" id="password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role*</label>
                    <select name="role" id="role" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="admin" <?= set_select('role', 'admin', $user->role == 'admin') ?>>Admin</option>
                        <option value="kepala" <?= set_select('role', 'kepala', $user->role == 'kepala') ?>>Kepala</option>
                        <option value="user" <?= set_select('role', 'user', $user->role == 'user') ?>>User</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <div class="flex items-center">
                        <span class="px-3 py-2 rounded-lg <?= $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $user->is_active ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                        <?php if ($user->is_active): ?>
                            <a href="<?= base_url('user/delete/' . $user->id) ?>" class="ml-2 text-sm text-red-600 hover:text-red-800">Nonaktifkan</a>
                        <?php else: ?>
                            <a href="<?= base_url('user/activate/' . $user->id) ?>" class="ml-2 text-sm text-green-600 hover:text-green-800">Aktifkan</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>