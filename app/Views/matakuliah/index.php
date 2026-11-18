
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Data Matakuliah</h2>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode</th>
            <th>Nama Matakuliah</th>
            <th>SKS</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($matakuliah)): ?>

            <tr>
                <td colspan="4">Data matakuliah belum tersedia.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($matakuliah as $i => $mtkl): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($mtkl['kode']) ?></td>
                    <td><?= esc($mtkl['nama_matkul']) ?></td>
                    <td><?= esc($mtkl['SKS']) ?></td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>
</table>

<?= $this->endSection() ?>
