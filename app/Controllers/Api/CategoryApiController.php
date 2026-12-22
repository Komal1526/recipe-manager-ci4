<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\API\ResponseTrait;

class CategoryApiController extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();
        return $this->respond(['status' => 'success', 'data' => $categories]);
    }

    public function show($id = null)
    {
        $cat = (new CategoryModel())->find((int) $id);
        return $cat
            ? $this->respond(['status' => 'success', 'data' => $cat])
            : $this->failNotFound('Category not found');
    }

    public function create()
    {
        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new CategoryModel();

        if (! $model->validate($data)) {
            return $this->failValidationErrors($model->errors());
        }
        $id = $model->insert($data);
        return $this->respondCreated([
            'status' => 'success',
            'data'   => $model->find($id),
        ]);
    }

    public function update($id = null)
    {
        $model = new CategoryModel();
        if (! $model->find((int) $id)) {
            return $this->failNotFound('Category not found');
        }
        $data       = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data['id'] = (int) $id;

        if (! $model->validate($data)) {
            return $this->failValidationErrors($model->errors());
        }
        $model->update($id, $data);
        return $this->respond([
            'status' => 'success',
            'data'   => $model->find($id),
        ]);
    }

    public function delete($id = null)
    {
        $model = new CategoryModel();
        if (! $model->find((int) $id)) {
            return $this->failNotFound('Category not found');
        }
        $model->delete($id);
        return $this->respondDeleted(['status' => 'success']);
    }
}