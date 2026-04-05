<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = model(ServiceModel::class);
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Services',
            'services' => $this->model->findAll(),
            'success' => session()->getFlashdata('success'),
            'error' => session()->getFlashdata('error')
        ];

        return view('admin/services/index', $data);
    }

    public function create()
    {
        return view('admin/services/create');
    }

    public function store()
    {
        $post = $this->request->getPost();

        if (!$this->validate([
            'service_name' => 'required|min_length[3]',
            'description' => 'required|min_length[10]',
            'icon' => 'required|min_length[3]'
        ])) {
            session()->setFlashdata('error', validation_list_errors());
            return redirect()->back()->withInput();
        }

        $this->model->insert($post);
        return redirect()->to(base_url('admin/services'))->with('success', 'Data Berhasil Ditambah');
    }

    public function edit($id)
    {
        $service = $this->model->find($id);
        if (!$service) {
            session()->setFlashdata('error', 'Service not found');
            return redirect()->to('/admin/services');
        }

        $data = [
            'service' => $service
        ];

        return view('admin/services/edit', $data);
    }

    public function update($id)
    {
        $post = $this->request->getPost();

        if (!$this->validate([
            'service_name' => 'required|min_length[3]',
            'description' => 'required|min_length[10]',
            'icon' => 'required|min_length[3]'
        ])) {
            session()->setFlashdata('error', validation_list_errors());
            return redirect()->back()->withInput();
        }

        $this->model->update($id, $post);
        return redirect()->to(base_url('admin/services'))->with('success', 'Data Berhasil Diubah');
    }

    public function delete($id)
    {
        $service = $this->model->find($id);
        if ($service) {
            $this->model->delete($id);
        }
        session()->setFlashdata('success', 'Service deleted successfully');
        return redirect()->to('/admin/services');
    }
}
