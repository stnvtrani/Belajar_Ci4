
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Dosen</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form
    action="<?= site_url('dosen/update/' . $dsn['NIDN']) ?>"
    method="post"
>

    <?= csrf_field() ?>

    <p>
        <label>NIDN</label><br>
        <input
            type="text"
            name="NIDN"
            value="<?= old('NIDN', $dsn['NIDN']) ?>"
            required
        >
    </p>

    <p>
        <label>Nama</label><br>
        <input
            type="text"
            name="nama_dosen"
            value="<?= old('nama_dosen', $dsn['nama_dosen']) ?>"
            required
        >
    </p>

    <p>
        <label>Program Studi</label><br>
        <input
            type="text"
            name="program_studi"
            value="<?= old('program_studi', $dsn['program_studi']) ?>"
            required
        >
    </p>

    <button type="submit">Simpan Perubahan</button>

    <a href="<?= site_url('dosen') ?>">Batal</a>

</form>

<?= $this->endSection() ?>
