<?php

namespace App\Controllers\Admin;

use App\Models\BannerModel;

class Banners extends BaseAdminController
{
    public function index()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/banners/index', [
            'title' => 'Banners',
            'banners' => (new BannerModel())->orderBy('position', 'ASC')->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->guard()) return $redirect;
        return $this->adminView('admin/banners/form', ['title' => 'Add Banner', 'banner' => null]);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        $banner = (new BannerModel())->find($id);
        if (! $banner) return redirect()->to(base_url('admin/banners'))->with('error', 'Banner not found.');
        return $this->adminView('admin/banners/form', ['title' => 'Edit Banner', 'banner' => $banner]);
    }

    public function save()
    {
        if ($redirect = $this->guard()) return $redirect;
        $id = (int) $this->request->getPost('id');
        $model = new BannerModel();
        $existing = $id ? $model->find($id) : null;
        $imageUrl = trim((string) $this->request->getPost('image_url'));
        $image = $imageUrl !== '' ? $imageUrl : ($existing['image'] ?? null);
        $image = $this->storeUpload('image_file', 'banners', $image);
        if (! $image) return redirect()->back()->withInput()->with('error', 'Banner image is required.');

        $data = [
            'title' => trim((string) $this->request->getPost('title')),
            'subtitle' => trim((string) $this->request->getPost('subtitle')),
            'image' => $image,
            'button_text' => trim((string) $this->request->getPost('button_text')),
            'button_url' => trim((string) $this->request->getPost('button_url')),
            'position' => (string) ($this->request->getPost('position') ?: 'hero'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'start_at' => $this->nullableDate('start_at'),
            'end_at' => $this->nullableDate('end_at'),
        ];

        $id ? $model->update($id, $data) : $model->insert($data);
        return redirect()->to(base_url('admin/banners'))->with('success', 'Banner saved.');
    }

    private function nullableDate(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));
        if ($value === '') return null;
        return str_replace('T', ' ', $value) . (strlen($value) === 16 ? ':00' : '');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->guard()) return $redirect;
        (new BannerModel())->delete($id);
        return redirect()->to(base_url('admin/banners'))->with('success', 'Banner deleted.');
    }
}
