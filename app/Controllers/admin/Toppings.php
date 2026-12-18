<?php

namespace App\Controllers\Admin;

use App\Models\ToppingModel;

class Toppings extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/toppings/index', [
            'title' => 'Toppings',
            'toppings' => (new ToppingModel())->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/toppings/form', ['title' => 'Add Topping', 'topping' => null]);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        $topping = (new ToppingModel())->find($id);
        if (! $topping) return redirect()->to(base_url('admin/toppings'))->with('error', 'Topping not found.');
        return $this->adminView('admin/toppings/form', ['title' => 'Edit Topping', 'topping' => $topping]);
    }

    public function save()
    {
        if ($redirect = $this->guard()) return $redirect;
        $id = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') return redirect()->back()->withInput()->with('error', 'Topping name is required.');

        $model = new ToppingModel();
        $existing = $id ? $model->find($id) : null;
        $imageUrl = trim((string) $this->request->getPost('image_url'));
        $image = $imageUrl !== '' ? $imageUrl : ($existing['image'] ?? null);
        $image = $this->storeUpload('image_file', 'toppings', $image);

        $data = [
            'name' => $name,
            'type' => (string) ($this->request->getPost('type') ?: 'veg'),
            'price' => (float) $this->request->getPost('price'),
            'image' => $image,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $id ? $model->update($id, $data) : $model->insert($data);
        return redirect()->to(base_url('admin/toppings'))->with('success', 'Topping saved.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        (new ToppingModel())->delete($id);
        return redirect()->to(base_url('admin/toppings'))->with('success', 'Topping deleted.');
    }
}
