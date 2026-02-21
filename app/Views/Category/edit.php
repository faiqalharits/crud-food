<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Edit Kategori<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>✏️ Edit Kategori</h1>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <?php foreach(session()->getFlashdata('errors') as $e): ?>
            <p><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="/category/update/<?= $category['id'] ?>" method="post">
    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="<?= old('nama_kategori', $category['nama_kategori']) ?>" required>
    </div>
    
    <button type="submit" class="btn btn-warning">Update</button>
    <a href="/category" class="btn">Batal</a>
</form>
<?= $this->endSection() ?>