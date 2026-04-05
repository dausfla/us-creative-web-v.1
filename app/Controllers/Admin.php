<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\GalleryModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class Admin extends BaseController
{
    public function index()


    {
        $serviceModel = model(ServiceModel::class);
        $galleryModel = model(GalleryModel::class);
        $userModel = model(UserModel::class);

        $data = [
            'title' => 'Dashboard',
            'total_services' => $serviceModel->countAll(),
            'total_gallery' => $galleryModel->countAll(),
            'total_users' => $userModel->countAll(),
        ];


        return view('admin/dashboard', $data);
    }
}
