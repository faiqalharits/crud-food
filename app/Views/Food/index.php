<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Daftar Makanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>🍽️ Daftar Makanan</h1>
    <a href="/food/create" class="btn btn-success">+ Tambah Makanan</a>
</div>

<?php if(session()->getFlashdata('message')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Level Pedas</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($foods)): ?>
            <tr><td colspan="6" style="text-align:center;">Belum ada data makanan</td></tr>
        <?php else: ?>
            <?php $no=1; foreach($foods as $f): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><a href="/food/detail/<?= $f['id'] ?>"><?= $f['judul'] ?></a></td>
                <td><?= $f['kategori_nama'] ?? '-' ?></td>
                <td>
                    <?php if($f['level_pedas']): ?>
                        <?= str_repeat('🌶️', $f['level_pedas']) ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($f['gambar']): ?>
                        <img src="/uploads/foods/<?= $f['gambar'] ?>" class="thumbnail">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/food/edit/<?= $f['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="/food/delete/<?= $f['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?= $this->endSection() ?>