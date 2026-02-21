<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Edit Makanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>✏️ Edit Makanan</h1>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <?php foreach(session()->getFlashdata('errors') as $e): ?>
            <p><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="/food/update/<?= $food['id'] ?>" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Judul Makanan *</label>
        <input type="text" name="judul" class="form-control" value="<?= old('judul', $food['judul']) ?>" required>
    </div>
    
    <div class="form-group">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $food['category_id'] == $c['id'] ? 'selected' : '' ?>>
                    <?= $c['nama_kategori'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Level Pedas</label>
        <select name="level_pedas" class="form-control">
            <option value="">Tidak Pedas</option>
            <?php for($i=1; $i<=5; $i++): ?>
                <option value="<?= $i ?>" <?= $food['level_pedas'] == $i ? 'selected' : '' ?>>
                    <?= str_repeat('🌶️', $i) ?> Level <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="5"><?= old('deskripsi', $food['deskripsi']) ?></textarea>
    </div>
    
    <div class="form-group">
        <label>Gambar</label>
        <?php if($food['gambar']): ?>
            <div style="margin-bottom: 10px;">
                <img src="/uploads/foods/<?= $food['gambar'] ?>" style="max-width: 200px;">
            </div>
        <?php endif; ?>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small>Kosongkan jika tidak ingin mengganti gambar</small>
    </div>
    
    <button type="submit" class="btn btn-warning">Update</button>
    <a href="/food" class="btn">Batal</a>
</form>
<?= $this->endSection() ?>