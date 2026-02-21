<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class Category extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('category/index', $data);
    }

    public function create()
    {
        return view('category/create');
    }

    public function save()
    {
        $nama = $this->request->getVar('nama_kategori');
        
        if(empty($nama)) {
            session()->setFlashdata('errors', ['nama_kategori' => 'Nama kategori wajib diisi']);
            return redirect()->back()->withInput();
        }

        $slug = strtolower(str_replace(' ', '-', $nama));

        $this->categoryModel->save([
            'nama_kategori' => $nama,
            'slug' => $slug
        ]);

        session()->setFlashdata('message', 'Kategori berhasil ditambahkan!');
        return redirect()->to('/category');
    }

    public function edit($id)
    {
        $data['category'] = $this->categoryModel->find($id);
        return view('category/edit', $data);
    }

    public function update($id)
    {
        $nama = $this->request->getVar('nama_kategori');
        
        if(empty($nama)) {
            session()->setFlashdata('errors', ['nama_kategori' => 'Nama kategori wajib diisi']);
            return redirect()->back()->withInput();
        }

        $slug = strtolower(str_replace(' ', '-', $nama));

        $this->categoryModel->update($id, [
            'nama_kategori' => $nama,
            'slug' => $slug
        ]);

        session()->setFlashdata('message', 'Kategori berhasil diupdate!');
        return redirect()->to('/category');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        session()->setFlashdata('message', 'Kategori berhasil dihapus!');
        return redirect()->to('/category');
    }
}