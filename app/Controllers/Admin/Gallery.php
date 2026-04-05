<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = model(GalleryModel::class);
    }

    public function index()
    {
        $data = [
            'title' => 'Gallery',
            'gallery' => $this->model->findAll(),
            'success' => session()->getFlashdata('success'),
            'error' => session()->getFlashdata('error')
        ];

        return view('admin/gallery/index', $data);
    }

    public function create()
    {
        return view('admin/gallery/create');
    }

    public function store()
    {
        if (!$this->validate([
            'title' => 'required|min_length[3]',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,2048]'
        ])) {
            session()->setFlashdata('error', 'Validation failed: ' . validation_list_errors());
            return redirect()->back()->withInput();
        }

        $file = $this->request->getFile('image');
        $newName = $file->getRandomName();
        $file->move('uploads/gallery', $newName);

        $data = [
            'title' => $this->request->getPost('title'),
            'image' => $newName
        ];

        $this->model->insert($data);
        session()->setFlashdata('success', 'Gallery image added successfully');

        return redirect()->to('/admin/gallery');
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $gallery = $this->model->find($id);
        if (!$gallery) {
            return redirect()->to('/admin/gallery');
        }

        return view('admin/gallery/create', ['gallery' => $gallery, 'title' => 'Edit Gallery']);
    }

    public function update($id)
    {
        $post = $this->request->getPost();

        $validation = [
            'title' => 'required|min_length[3]'
        ];

        $data = ['title' => $post['title']];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid()) {
            // Delete old image
            $old = $this->model->find($id);
            if ($old && file_exists(FCPATH . 'uploads/gallery/' . $old['image'])) {
                unlink(FCPATH . 'uploads/gallery/' . $old['image']);
            }

            if (!$this->validate(['image' => 'is_image[image]|max_size[image,2048]'])) {
                session()->setFlashdata('error', 'Image validation failed');
                return redirect()->back()->withInput();
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/gallery', $newName);
            $data['image'] = $newName;
        }

        $this->model->update($id, $data);
        session()->setFlashdata('success', 'Gallery updated successfully');

        return redirect()->to('/admin/gallery');
    }

    public function delete($id)
    {
        $gallery = $this->model->find($id);
        if ($gallery && file_exists(FCPATH . 'uploads/gallery/' . $gallery['image'])) {
            unlink(FCPATH . 'uploads/gallery/' . $gallery['image']);
        }

        $this->model->delete($id);
        session()->setFlashdata('success', 'Gallery image deleted successfully');

        return redirect()->to('/admin/gallery');
    }
}
