<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Simulasi Depresiasi</h2>
            <p class="text-sm text-gray-500">Perhitungan penyusutan nilai aset (Metode Garis Lurus).</p>
        </div>
        <a href="<?= base_url('assets') ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <?php if ($depresiasi === null) : ?>
        <div class="rounded-md bg-yellow-50 p-4 border-l-4 border-yellow-400 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400 fa-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Data Belum Lengkap!</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Aset <strong><?= esc($asset['nama_item']) ?></strong> belum memiliki data Harga Beli, Tanggal Beli, atau Umur Ekonomis.</p>
                        <p class="mt-2">
                            Silakan <a href="<?= base_url('assets/edit/' . $asset['id']) ?>" class="font-bold underline hover:text-yellow-900">Edit Aset</a> ini terlebih dahulu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                <div class="px-4 py-5 sm:px-6 bg-blue-50 border-b border-blue-100">
                    <h3 class="text-lg leading-6 font-medium text-blue-900 flex items-center">
                        <i class="fas fa-box mr-2"></i> Informasi Aset
                    </h3>
                </div>
                <div class="px-4 py-5 sm:p-6 space-y-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase">Nama Aset</label>
                        <div class="text-lg font-bold text-gray-900"><?= esc($depresiasi['info_asset']['nama_item']) ?></div>
                        <div class="text-sm text-blue-600 font-mono"><?= esc($depresiasi['info_asset']['kode_asset']) ?></div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500 block">Tanggal Beli</label>
                            <span class="text-sm font-medium"><?= date('d M Y', strtotime($depresiasi['info_asset']['tanggal_beli'])) ?></span>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 block">Umur Ekonomis</label>
                            <span class="text-sm font-medium"><?= $depresiasi['info_asset']['umur_ekonomis'] ?> Tahun</span>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 block">Nilai Sisa</label>
                            <span class="text-sm font-medium">Rp <?= number_format($depresiasi['info_asset']['nilai_sisa'], 0, ',', '.') ?></span>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 block">Status</label>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                <?= ucfirst($depresiasi['info_asset']['status']) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                <div class="px-4 py-5 sm:px-6 bg-green-50 border-b border-green-100">
                    <h3 class="text-lg leading-6 font-medium text-green-900 flex items-center">
                        <i class="fas fa-chart-line mr-2"></i> Ringkasan Nilai
                    </h3>
                </div>
                <div class="px-4 py-5 sm:p-6 flex flex-col justify-center h-full">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-center">
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                            <div class="text-sm text-gray-500 uppercase tracking-wide">Harga Perolehan (Awal)</div>
                            <div class="mt-1 text-2xl font-extrabold text-gray-900">
                                Rp <?= number_format($depresiasi['summary']['harga_awal'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="p-4 bg-red-50 rounded-lg border border-red-100">
                            <div class="text-sm text-red-500 uppercase tracking-wide">Penyusutan Per Tahun</div>
                            <div class="mt-1 text-2xl font-extrabold text-red-600">
                                - Rp <?= number_format($depresiasi['summary']['penyusutan_per_tahun'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-sm text-gray-500 bg-blue-50 p-3 rounded border border-blue-100 flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                        <span>
                            Aset ini akan mengalami penurunan nilai sebesar <strong>Rp <?= number_format($depresiasi['summary']['penyusutan_per_tahun'], 0, ',', '.') ?></strong> setiap tahunnya selama <strong><?= $depresiasi['info_asset']['umur_ekonomis'] ?> tahun</strong> hingga mencapai nilai sisa.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Tabel Jadwal Penyusutan
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun Ke</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun Kalender</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Penyusutan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Buku (Akhir)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-center text-sm text-gray-400">-</td>
                            <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">
                                <?= date('Y', strtotime($depresiasi['info_asset']['tanggal_beli'])) ?> (Pembelian)
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-gray-400">-</td>
                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                Rp <?= number_format($depresiasi['summary']['harga_awal'], 0, ',', '.') ?>
                            </td>
                        </tr>

                        <?php foreach ($depresiasi['detail_tahun'] as $row) : ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center text-sm font-bold text-gray-900">
                                    <?= $row['tahun_ke'] ?>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-500">
                                    <?= $row['tahun_kalender'] ?>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium text-red-600">
                                    (Rp <?= number_format($row['biaya_penyusutan'], 0, ',', '.') ?>)
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-green-700">
                                    Rp <?= number_format($row['nilai_buku_akhir'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>