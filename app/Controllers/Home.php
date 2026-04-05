<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProfileModel;
use App\Models\ServiceModel;
use App\Models\GalleryModel;

class Home extends BaseController
{
    protected $profileModel;
    protected $serviceModel;
    protected $galleryModel;

    public function __construct()
    {
        $this->profileModel = model(ProfileModel::class);
        $this->serviceModel = model(ServiceModel::class);
        $this->galleryModel = model(GalleryModel::class);
    }

    public function index()
    {
        $data['profile'] = $this->profileModel->orderBy('id', 'DESC')->first();

        $data['title']  = 'Home';
        $data['services'] = $this->serviceModel->findAll();
        $data['gallery']  = $this->galleryModel->findAll();

        return view('frontend/index', $data);
    }

    public function about()
    {
        $data['profile'] = $this->profileModel->orderBy('id', 'DESC')->first();
        $data['title'] = 'About';
        return view('frontend/about', $data);
    }

    public function services()
    {
        $data = [
            'title' => 'Services',
            'services' => $this->serviceModel->findAll()
        ];

        return view('frontend/services', $data);
    }

    public function portfolio()
    {
        return redirect()->to('https://firdaus-myportofolio.netlify.app/');
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact'
        ];

        return view('frontend/contact', $data);
    }
}
