<?php

namespace App\Controllers;

use App\Models\FoodModel;
use App\Models\CategoryModel;

class Food extends BaseController
{
    protected $foodModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->foodModel = new FoodModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $foods = $this->foodModel->findAll();
        foreach($foods as &$f) {
            $category = $this->categoryModel->find($f['category_id']);
            $f['kategori_nama'] = $category['nama_kategori'] ?? '-';
        }
        
        $data['foods'] = $foods;
        return view('food/index', $data);
    }

    public function detail($id)
    {
        $food = $this->foodModel->find($id);
        $category = $this->categoryModel->find($food['category_id']);
        $food['kategori_nama'] = $category['nama_kategori'] ?? '-';
        
        $data['food'] = $food;
        return view('food/detail', $data);
    }

    public function create()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('food/create', $data);
    }

    public function save()
    {
        $judul = $this->request->getVar('judul');
        
        if(empty($judul)) {
            session()->setFlashdata('errors', ['judul' => 'Judul makanan wajib diisi']);
            return redirect()->back()->withInput();
        }

        $file = $this->request->getFile('gambar');
        $namaGambar = null;
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaGambar = $file->getRandomName();
            $file->move('uploads/foods', $namaGambar);
        }

        $slug = strtolower(str_replace(' ', '-', $judul));

        $this->foodModel->save([
            'judul'       => $judul,
            'slug'        => $slug,
            'deskripsi'   => $this->request->getVar('deskripsi'),
            'level_pedas' => $this->request->getVar('level_pedas'),
            'category_id' => $this->request->getVar('category_id'),
            'gambar'      => $namaGambar
        ]);

        session()->setFlashdata('message', 'Makanan berhasil ditambahkan!');
        return redirect()->to('/food');
    }

    public function edit($id)
    {
        $data['food'] = $this->foodModel->find($id);
        $data['categories'] = $this->categoryModel->findAll();
        return view('food/edit', $data);
    }

    public function update($id)
    {
        $judul = $this->request->getVar('judul');
        
        if(empty($judul)) {
            session()->setFlashdata('errors', ['judul' => 'Judul makanan wajib diisi']);
            return redirect()->back()->withInput();
        }

        $foodLama = $this->foodModel->find($id);
        
        $file = $this->request->getFile('gambar');
        $namaGambar = $foodLama['gambar'];
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($foodLama['gambar'] && file_exists('uploads/foods/' . $foodLama['gambar'])) {
                unlink('uploads/foods/' . $foodLama['gambar']);
            }
            $namaGambar = $file->getRandomName();
            $file->move('uploads/foods', $namaGambar);
        }

        $slug = strtolower(str_replace(' ', '-', $judul));

        $this->foodModel->update($id, [
            'judul'       => $judul,
            'slug'        => $slug,
            'deskripsi'   => $this->request->getVar('deskripsi'),
            'level_pedas' => $this->request->getVar('level_pedas'),
            'category_id' => $this->request->getVar('category_id'),
            'gambar'      => $namaGambar
        ]);

        session()->setFlashdata('message', 'Makanan berhasil diupdate!');
        return redirect()->to('/food');
    }

    public function delete($id)
    {
        $food = $this->foodModel->find($id);
        
        if ($food['gambar'] && file_exists('uploads/foods/' . $food['gambar'])) {
            unlink('uploads/foods/' . $food['gambar']);
        }
        
        $this->foodModel->delete($id);
        session()->setFlashdata('message', 'Makanan berhasil dihapus!');
        return redirect()->to('/food');
    }
}