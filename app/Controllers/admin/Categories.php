<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Categories extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/categories/index', [
            'title' => 'Categories',
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/categories/form', ['title' => 'Add Category', 'category' => null]);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        $category = (new CategoryModel())->find($id);
        if (! $category) return redirect()->to(base_url('admin/categories'))->with('error', 'Category not found.');
        return $this->adminView('admin/categories/form', ['title' => 'Edit Category', 'category' => $category]);
    }

    public function save()
    {
        if ($redirect = $this->guard()) return $redirect;
        $id = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') return redirect()->back()->withInput()->with('error', 'Category name is required.');

        $model = new CategoryModel();
        $slug = trim((string) $this->request->getPost('slug')) ?: $this->slugify($name);
        $imageUrl = trim((string) $this->request->getPost('image_url'));
        $existing = $id ? $model->find($id) : null;
        $image = $imageUrl !== '' ? $imageUrl : ($existing['image'] ?? null);
        $image = $this->storeUpload('image_file', 'categories', $image);

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) $this->request->getPost('description')),
            'image' => $image,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        try {
            $id ? $model->update($id, $data) : $model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Could not save category. The slug may already exist.');
        }

        return redirect()->to(base_url('admin/categories'))->with('success', 'Category saved.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('admin/categories'))->with('error', 'Move or delete products in this category first.');
        }
        (new CategoryModel())->delete($id);
        return redirect()->to(base_url('admin/categories'))->with('success', 'Category deleted.');
    }
}
