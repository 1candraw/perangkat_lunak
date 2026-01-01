<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Asset Baru</h2>
        <a href="<?= base_url('assets') ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition shadow">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <?php if (session()->has('errors')) : ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold mb-1">Terjadi Kesalahan:</p>
            <ul class="list-disc ml-5 text-sm">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="<?= base_url('assets/store') ?>" method="post" enctype="multipart/form-data" class="bg-white shadow-xl rounded-xl p-8 border border-gray-100">

        <div class="mb-8">
            <h3 class="text-lg font-semibold text-blue-600 border-b-2 border-blue-100 pb-2 mb-4 flex items-center">
                <i class="fas fa-info-circle mr-2"></i> A. Informasi Umum
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Item <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_item" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Contoh: Laptop Dell Latitude" required value="<?= old('nama_item') ?>">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No Assets (Kode) <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_asset" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="INK-00XXX" required value="<?= old('kode_asset') ?>">
                    <p class="text-xs text-gray-400 mt-1">Harus unik (tidak boleh sama dengan aset lain)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No GA</label>
                    <input type="text" name="kode_ga" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="GA-XXX" value="<?= old('kode_ga') ?>">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= old('kategori_id') == $k['id'] ? 'selected' : '' ?>><?= $k['jenis'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                    <select name="kondisi_id" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <?php foreach ($kondisi as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= old('kondisi_id') == $k['id'] ? 'selected' : '' ?>><?= $k['kondisi'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Entitas (Pemilik) <span class="text-red-500">*</span></label>
                    <select name="entitas_id" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" required>
                        <option value="">-- Pilih Entitas --</option>
                        <?php foreach ($entitas as $e): ?>
                            <option value="<?= $e['id'] ?>" <?= old('entitas_id') == $e['id'] ? 'selected' : '' ?>><?= $e['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                    <select name="lokasi_id" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach ($lokasi as $l): ?>
                            <option value="<?= $l['id'] ?>" <?= old('lokasi_id') == $l['id'] ? 'selected' : '' ?>><?= $l['lokasi'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi Lengkap</label>
                    <textarea name="spesifikasi" rows="2" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="RAM, Processor, Warna, Serial Number, dll..."><?= old('spesifikasi') ?></textarea>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-lg font-semibold text-green-600 border-b-2 border-green-100 pb-2 mb-4 flex items-center">
                <i class="fas fa-money-bill-wave mr-2"></i> B. Data Keuangan (Depresiasi)
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                        <input type="number" name="harga_beli" class="w-full border-gray-300 border rounded-lg pl-10 pr-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" placeholder="0" required value="<?= old('harga_beli') ?>">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Masukan angka saja</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pembelian <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_beli" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" required value="<?= old('tanggal_beli') ?>">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Umur Ekonomis (Tahun)</label>
                    <input type="number" name="umur_ekonomis" value="<?= old('umur_ekonomis', 4) ?>" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    <p class="text-xs text-gray-400 mt-1">Default: 4 Tahun (Elektronik)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Sisa (Residu)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                        <input type="number" name="nilai_sisa" value="<?= old('nilai_sisa', 0) ?>" class="w-full border-gray-300 border rounded-lg pl-10 pr-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Nilai jual saat rusak</p>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-600 border-b-2 border-gray-100 pb-2 mb-4 flex items-center">
                <i class="fas fa-camera mr-2"></i> C. Foto Asset
            </h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Foto</label>
                <input type="file" name="foto" accept="image/*" class="w-full border-gray-300 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maks 2MB.</p>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-gray-100">
            <a href="<?= base_url('assets') ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-6 rounded-lg transition duration-200">
                Batal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-0.5 flex items-center">
                <i class="fas fa-save mr-2"></i> Simpan Asset
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>