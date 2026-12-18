<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

abstract class BaseAdminController extends BaseController
{
    protected function guard(): ?RedirectResponse
    {
        if (! session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }

        return null;
    }

    protected function adminView(string $view, array $data = []): string
    {
        $data['adminName'] = session()->get('admin_name') ?? 'Admin';
        $data['adminRole'] = session()->get('admin_role') ?? 'admin';
        return view($view, $data);
    }

    protected function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }

    protected function storeUpload(string $field, string $folder, ?string $existing = null): ?string
    {
        $file = $this->request->getFile($field);
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $existing;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (! in_array($file->getMimeType(), $allowed, true)) {
            return $existing;
        }

        $target = FCPATH . 'uploads/' . trim($folder, '/');
        if (! is_dir($target)) {
            mkdir($target, 0775, true);
        }

        $name = $file->getRandomName();
        $file->move($target, $name);
        return 'uploads/' . trim($folder, '/') . '/' . $name;
    }
}
