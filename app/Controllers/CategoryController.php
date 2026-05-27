<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $catModel;

    public function __construct()
    {
        $this->catModel = new CategoryModel();
    }

    public function index(): string
    {
        $categories = $this->catModel->getAllWithCount();
        return view('layouts/main', [
            'title'      => 'Kelola Kategori',
            'page'       => 'categories/index',
            'categories' => $categories,
        ]);
    }

    public function create(): string
    {
        return view('layouts/main', [
            'title' => 'Tambah Kategori',
            'page'  => 'categories/form',
            'cat'   => null,
        ]);
    }

    /**
     * Simpan kategori baru milik user.
     * Cegah duplikat nama dalam tipe yang sama.
     */
    public function store()
    {
        if (!$this->validate([
            'name' => 'required|min_length[2]',
            'type' => 'required|in_list[income,expense]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $type = $this->request->getPost('type');

        // Cegah duplikat nama untuk user ini
        if ($this->catModel->nameExistsForUser($name, $type)) {
            return redirect()->back()->withInput()
                ->with('errors', ['name' => 'Kategori dengan nama "' . $name . '" sudah ada pada tipe ' . $type . '.']);
        }

        $this->catModel->insert([
            'user_id'     => (int) session()->get('user_id'),
            'name'        => $name,
            'type'        => $type,
            'icon'        => $this->request->getPost('icon') ?? 'tag',
            'color'       => $this->request->getPost('color') ?? '#6366f1',
            'description' => $this->request->getPost('description') ?? '',
        ]);

        return redirect()->to('categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Form edit — berlaku untuk kategori milik user ATAU kategori global.
     * Jika global, nanti saat update akan dibuatkan salinan pribadi.
     */
    public function edit(int $id)
    {
        $cat = $this->catModel->find($id);
        if (!$cat) {
            return redirect()->to('categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Harus milik user ini ATAU kategori global
        if (!$this->catModel->isOwnedBy($id) && !$this->catModel->isGlobal($id)) {
            return redirect()->to('categories')->with('error', 'Anda tidak memiliki akses untuk mengedit kategori ini.');
        }

        return view('layouts/main', [
            'title'      => 'Edit Kategori',
            'page'       => 'categories/form',
            'cat'        => $cat,
            'is_global'  => $this->catModel->isGlobal($id),
        ]);
    }

    /**
     * Update kategori.
     * - Kategori milik user: update langsung.
     * - Kategori global: buat salinan pribadi, sembunyikan yang global.
     */
    public function update(int $id)
    {
        $cat = $this->catModel->find($id);
        if (!$cat) {
            return redirect()->to('categories')->with('error', 'Kategori tidak ditemukan.');
        }

        if (!$this->catModel->isOwnedBy($id) && !$this->catModel->isGlobal($id)) {
            return redirect()->to('categories')->with('error', 'Anda tidak memiliki akses untuk mengubah kategori ini.');
        }

        $name = trim($this->request->getPost('name'));
        $type = $this->request->getPost('type');

        // Cegah duplikat (kecualikan ID ini sendiri jika milik user)
        $excludeId = $this->catModel->isOwnedBy($id) ? $id : null;
        if ($this->catModel->nameExistsForUser($name, $type, $excludeId)) {
            return redirect()->back()->withInput()
                ->with('errors', ['name' => 'Kategori dengan nama "' . $name . '" sudah ada pada tipe ' . $type . '.']);
        }

        $data = [
            'name'        => $name,
            'type'        => $type,
            'icon'        => $this->request->getPost('icon') ?? 'tag',
            'color'       => $this->request->getPost('color') ?? '#6366f1',
            'description' => $this->request->getPost('description') ?? '',
        ];

        if ($this->catModel->isGlobal($id)) {
            // Buat salinan pribadi + sembunyikan global
            $this->catModel->cloneGlobalForUser($id, $data);
            return redirect()->to('categories')->with('success', 'Kategori global telah disalin dan diubah menjadi kategori pribadimu!');
        }

        $this->catModel->update($id, $data);
        return redirect()->to('categories')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori.
     * - Kategori milik user: hapus permanen (jika tidak ada transaksi).
     * - Kategori global: sembunyikan dari tampilan user ini saja.
     */
    public function delete(int $id)
    {
        $cat = $this->catModel->find($id);
        if (!$cat) {
            return redirect()->to('categories')->with('error', 'Kategori tidak ditemukan.');
        }

        if (!$this->catModel->isOwnedBy($id) && !$this->catModel->isGlobal($id)) {
            return redirect()->to('categories')->with('error', 'Anda tidak memiliki akses untuk menghapus kategori ini.');
        }

        if ($this->catModel->isGlobal($id)) {
            // Sembunyikan kategori global dari tampilan user ini
            $this->catModel->hideForUser($id);
            return redirect()->to('categories')->with('success', 'Kategori global telah dihapus dari daftarmu.');
        }

        // Kategori pribadi: cek apakah masih ada transaksi
        $transCount = $this->catModel->countByCategory($id, (int) session()->get('user_id'));

        if ($transCount > 0) {
            return redirect()->to('categories')
                ->with('error', 'Tidak bisa menghapus kategori yang masih memiliki transaksi.');
        }

        $this->catModel->delete($id);
        return redirect()->to('categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
