<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Tambah Makanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>➕ Tambah Makanan</h1>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <?php foreach(session()->getFlashdata('errors') as $e): ?>
            <p><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="/food/save" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Judul Makanan *</label>
        <input type="text" name="judul" class="form-control" value="<?= old('judul') ?>" required>
    </div>
    
    <div class="form-group">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nama_kategori'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Level Pedas</label>
        <select name="level_pedas" class="form-control">
            <option value="">Tidak Pedas</option>
            <?php for($i=1; $i<=5; $i++): ?>
                <option value="<?= $i ?>"><?= str_repeat('🌶️', $i) ?> Level <?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="5"><?= old('deskripsi') ?></textarea>
    </div>
    
    <div class="form-group">
        <label>Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
    </div>
    
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/food" class="btn">Batal</a>
</form>
<?= $this->endSection() ?>