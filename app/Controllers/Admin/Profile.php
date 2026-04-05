<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfileModel;

class Profile extends BaseController
{
    protected $model;

    public function __construct()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $this->model = model(ProfileModel::class);
    }

    public function index()
    {
        $profile = $this->model->orderBy('id', 'DESC')->first();
        if (!$profile) {
            $this->model->insert(['id' => 1, 'company_name' => 'US Creative']);
            $profile = $this->model->orderBy('id', 'DESC')->first();
        }

        $data = [
            'title' => 'Company Profile',
            'profile' => $profile
        ];

        return view('admin/profile/index', $data);
    }

    public function update()
    {
        $post = $this->request->getPost();

        $current = $this->model->orderBy('id', 'DESC')->first();

        // Handle logo upload
        if ($logoFile = $this->request->getFile('logo')) {
            if ($logoFile->isValid() && !$logoFile->hasMoved()) {
                $newLogoName = $logoFile->getRandomName();
                $logoFile->move(FCPATH . 'uploads/profile/', $newLogoName);
                $post['logo'] = $newLogoName;

                // Delete old logo
                if (isset($current['logo']) && $current['logo'] && file_exists(FCPATH . 'uploads/profile/' . $current['logo'])) {
                    unlink(FCPATH . 'uploads/profile/' . $current['logo']);
                }
            }
        }

        if ($current) {
            $this->model->update($current['id'], $post);
        } else {
            $this->model->insert($post);
        }

        session()->setFlashdata('success', 'Profile updated successfully! Latest record synced across all pages.');
        return redirect()->to('/admin/profile');
    }
}
