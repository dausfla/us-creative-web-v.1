<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfileModel;
use App\Models\ServiceModel;
use App\Models\GalleryModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Session auth check
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $profileModel = model(ProfileModel::class);
        $serviceModel = model(ServiceModel::class);
        $galleryModel = model(GalleryModel::class);
        $userModel = model(UserModel::class);

        $data = [
            'title' => 'Dashboard Admin',
            'username' => session()->get('username') ?? 'Admin',
            'total_profiles' => $profileModel->countAll(),
            'total_services' => $serviceModel->countAll(),
            'total_gallery' => $galleryModel->countAll(),
            'total_users' => $userModel->countAll(),
            'recent_services' => $serviceModel->orderBy('created_at', 'DESC')->findAll(5),
            'recent_gallery' => $galleryModel->orderBy('created_at', 'DESC')->findAll(5)
        ];

        return view('admin/dashboard', $data);
    }
}
