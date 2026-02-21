<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?><?= $food['judul'] ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1><?= $food['judul'] ?></h1>

<?php if($food['gambar']): ?>
    <img src="/uploads/foods/<?= $food['gambar'] ?>" style="max-width: 400px; margin: 20px 0;">
<?php endif; ?>

<table style="width: auto;">
    <tr>
        <th>Kategori</th>
        <td>: <?= $food['kategori_nama'] ?? '-' ?></td>
    </tr>
    <tr>
        <th>Level Pedas</th>
        <td>: <?= $food['level_pedas'] ? str_repeat('🌶️', $food['level_pedas']) : 'Tidak Pedas' ?></td>
    </tr>
</table>

<h3>Deskripsi:</h3>
<p><?= nl2br($food['deskripsi'] ?? 'Tidak ada deskripsi') ?></p>

<div style="margin-top: 20px;">
    <a href="/food" class="btn">← Kembali</a>
    <a href="/food/edit/<?= $food['id'] ?>" class="btn btn-warning">Edit</a>
</div>
<?= $this->endSection() ?>