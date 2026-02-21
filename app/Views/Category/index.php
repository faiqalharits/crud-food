<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Daftar Kategori<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>📂 Daftar Kategori</h1>

<a href="/category/create" class="btn btn-success" style="margin: 20px 0;">+ Tambah Kategori</a>

<?php if(session()->getFlashdata('message')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Slug</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($categories)): ?>
            <tr><td colspan="4" style="text-align:center;">Belum ada data kategori</td></tr>
        <?php else: ?>
            <?php $no=1; foreach($categories as $c): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $c['nama_kategori'] ?></td>
                <td><?= $c['slug'] ?></td>
                <td>
                    <a href="/category/edit/<?= $c['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="/category/delete/<?= $c['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?= $this->endSection() ?>