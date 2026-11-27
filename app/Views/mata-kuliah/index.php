
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Data Matakuliah</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<p>
    <a href="<?= site_url('mata-kuliah/create') ?>">
        + Tambah Matkul
    </a>
</p>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode</th>
            <th>Nama Matakuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($matakuliah)): ?>

            <tr>
                <td colspan="5">Data matakuliah belum tersedia.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($matakuliah as $i => $matkul): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($matkul['kode']) ?></td>
                    <td><?= esc($matkul['nama_matkul']) ?></td>
                    <td><?= esc($matkul['SKS']) ?></td>

                    <td>
                        <a href="<?= site_url('mata-kuliah/edit/' . $matkul['kode']) ?>">
                            Edit
                        </a>

                        <form
                            action="<?= site_url('mata-kuliah/delete/' . $matkul['kode']) ?>"
                            method="post"
                            style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                        >
                            <?= csrf_field() ?>
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>
</table>

<?= $this->endSection() ?>
