
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Matakuliah</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form
    action="<?= site_url('mata-kuliah/update/' . $matkul['kode']) ?>"
    method="post"
>

    <?= csrf_field() ?>

    <p>
        <label>Kode</label><br>
        <input
            type="text"
            name="kode"
            value="<?= old('kode', $matkul['kode']) ?>"
            required
        >
    </p>

    <p>
        <label>Nama</label><br>
        <input
            type="text"
            name="nama_matkul"
            value="<?= old('nama_matkul', $matkul['nama_matkul']) ?>"
            required
        >
    </p>

    <p>
        <label>SKS</label><br>
        <input
            type="text"
            name="SKS"
            value="<?= old('SKS', $matkul['SKS']) ?>"
            required
        >
    </p>

    <button type="submit">Simpan Perubahan</button>

    <a href="<?= site_url('mata-kuliah') ?>">Batal</a>

</form>

<?= $this->endSection() ?>
